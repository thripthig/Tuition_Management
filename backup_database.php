<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$success = '';
$error = '';

if (isset($_POST['backup'])) {
    try {
        $backup_file = 'backups/backup_' . date('Y-m-d_H-i-s') . '.sql';
        
        // Create backups directory if it doesn't exist
        if (!is_dir('backups')) {
            mkdir('backups', 0755, true);
        }
        
        // Get all tables
        $tables = [];
        $stmt = $pdo->query("SHOW TABLES");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
        
        $output = '';
        
        foreach ($tables as $table) {
            // Drop table
            $output .= "DROP TABLE IF EXISTS `$table`;\n";
            
            // Create table
            $stmt = $pdo->query("SHOW CREATE TABLE `$table`");
            $row = $stmt->fetch(PDO::FETCH_NUM);
            $output .= $row[1] . ";\n\n";
            
            // Table data
            $stmt = $pdo->query("SELECT * FROM `$table`");
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                $output .= "INSERT INTO `$table` VALUES(";
                foreach ($row as $value) {
                    $value = addslashes($value);
                    $value = str_replace("\n", "\\n", $value);
                    $output .= "'$value',";
                }
                $output = rtrim($output, ',');
                $output .= ");\n";
            }
            $output .= "\n";
        }
        
        // Save file
        if (file_put_contents($backup_file, $output)) {
            $success = "Database backup created successfully: " . basename($backup_file);
        } else {
            $error = "Failed to create backup file";
        }
        
    } catch (PDOException $e) {
        $error = "Backup failed: " . $e->getMessage();
    }
}

// Get existing backups
$backups = [];
if (is_dir('backups')) {
    $files = scandir('backups', SCANDIR_SORT_DESCENDING);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
            $backups[] = [
                'name' => $file,
                'size' => filesize('backups/' . $file),
                'date' => date('Y-m-d H:i:s', filemtime('backups/' . $file))
            ];
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <h2>Database Backup</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Create New Backup</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <p>This will create a complete backup of the database including all tables and data.</p>
                    <button type="submit" name="backup" class="btn btn-primary" onclick="return confirm('Are you sure you want to create a database backup?')">
                        Create Backup Now
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Existing Backups</h5>
            </div>
            <div class="card-body">
                <?php if (empty($backups)): ?>
                    <p class="text-center">No backups found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>File Name</th>
                                    <th>Size</th>
                                    <th>Date Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($backups as $backup): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($backup['name']); ?></td>
                                    <td><?php echo round($backup['size'] / 1024, 2); ?> KB</td>
                                    <td><?php echo $backup['date']; ?></td>
                                    <td>
                                        <a href="backups/<?php echo $backup['name']; ?>" class="btn btn-sm btn-success" download>Download</a>
                                        <a href="?delete=<?php echo $backup['name']; ?>" class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this backup?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>