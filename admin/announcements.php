<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle new announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_announcement'])) {
    $title = sanitize($_POST['title']);
    $message = sanitize($_POST['message']);

    if (empty($title) || empty($message)) {
        $error = 'Please fill in both title and message';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO announcements (title, message) VALUES (?, ?)");
            $stmt->execute([$title, $message]);
            $success = 'Announcement posted successfully!';
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Handle delete announcement
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
        $stmt->execute([$delete_id]);
        $success = 'Announcement deleted successfully!';
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Get all announcements
try {
    $stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $announcements = [];
}
?>

<?php include 'a_header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="nav flex-column">
                <a class="nav-link" href="dash.php">Dashboard</a>
                <!-- <a class="nav-link" href="manage_students.php">Manage Students</a> -->
                <a class="nav-link" href="atten.php">Mark Attendance</a>
                <a class="nav-link" href="view.php">View Attendance</a>
                <a class="nav-link active" href="a_ann.php">Announcements</a>
                <a class="nav-link" href="course.php">Manage Courses</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Manage Announcements</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Post New Announcement</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="add_announcement" value="1">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Post Announcement</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>All Announcements</h5>
            </div>
            <div class="card-body">
                <?php if (empty($announcements)): ?>
                    <p class="text-center">No announcements found.</p>
                <?php else: ?>
                    <?php foreach ($announcements as $announcement): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title"><?php echo htmlspecialchars($announcement['title']); ?></h5>
                                <a href="?delete_id=<?php echo $announcement['id']; ?>" class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this announcement?')">Delete</a>
                            </div>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($announcement['message'])); ?></p>
                            <small class="text-muted">Posted on: <?php echo date('M j, Y g:i A', strtotime($announcement['created_at'])); ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>