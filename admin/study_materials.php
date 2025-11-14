<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['material_file'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $course_id = intval($_POST['course_id']);
    
    $uploadDir = '../uploads/study_materials/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = time() . '_' . basename($_FILES['material_file']['name']);
    $targetFilePath = $uploadDir . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    
    // Check if file is selected
    if (empty($title) || empty($_FILES['material_file']['name'])) {
        $error = 'Please fill in title and select a file';
    } else {
        // Allow certain file formats
        $allowedTypes = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png'];
        if (in_array(strtolower($fileType), $allowedTypes)) {
            // Upload file to server
            if (move_uploaded_file($_FILES['material_file']['tmp_name'], $targetFilePath)) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO study_materials (title, description, file_path, file_type, course_id, uploaded_by) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $description, $fileName, $fileType, $course_id, $_SESSION['user_id']]);
                    $success = 'Study material uploaded successfully!';
                } catch (PDOException $e) {
                    $error = 'Database error: ' . $e->getMessage();
                    // Delete uploaded file if database insert fails
                    unlink($targetFilePath);
                }
            } else {
                $error = 'Sorry, there was an error uploading your file.';
            }
        } else {
            $error = 'Sorry, only PDF, DOC, DOCX, PPT, JPG, JPEG, PNG files are allowed.';
        }
    }
}

// Handle delete material
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    try {
        // Get file path before deleting
        $stmt = $pdo->prepare("SELECT file_path FROM study_materials WHERE id = ?");
        $stmt->execute([$delete_id]);
        $material = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM study_materials WHERE id = ?");
        $stmt->execute([$delete_id]);
        
        // Delete file
        if ($material && file_exists('../uploads/study_materials/' . $material['file_path'])) {
            unlink('../uploads/study_materials/' . $material['file_path']);
        }
        
        $success = 'Study material deleted successfully!';
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Get all study materials with course names
try {
    $stmt = $pdo->query("
        SELECT sm.*, c.course_name, u.name as uploaded_by_name 
        FROM study_materials sm 
        LEFT JOIN courses c ON sm.course_id = c.id 
        LEFT JOIN users u ON sm.uploaded_by = u.id 
        ORDER BY sm.created_at DESC
    ");
    $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $materials = [];
}

// Get courses for dropdown
try {
    $stmt = $pdo->query("SELECT id, course_name FROM courses WHERE is_active = 1");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $courses = [];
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
                <a class="nav-link" href="a_ann.php">Announcements</a>
                <a class="nav-link" href="course.php">Manage Courses</a>
                <a class="nav-link" href="manage.php">Manage Timetable</a>
                <a class="nav-link active" href="study_materials.php">Study Materials</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Manage Study Materials</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Upload New Study Material</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-control" name="course_id">
                            <option value="">Select Course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">File *</label>
                        <input type="file" class="form-control" name="material_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png" required>
                        <small class="form-text text-muted">Allowed files: PDF, DOC, DOCX, PPT, JPG, JPEG, PNG (Max: 10MB)</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Upload Material</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>All Study Materials</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Course</th>
                                <th>File Type</th>
                                <th>Uploaded By</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materials as $material): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($material['title']); ?></td>
                                <td><?php echo htmlspecialchars($material['description']); ?></td>
                                <td><?php echo htmlspecialchars($material['course_name']); ?></td>
                                <td>
                                    <span class="badge bg-info text-uppercase"><?php echo $material['file_type']; ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($material['uploaded_by_name']); ?></td>
                                <td><?php echo date('M j, Y', strtotime($material['created_at'])); ?></td>
                                <td>
                                    <a href="../uploads/study_materials/<?php echo $material['file_path']; ?>" 
                                       class="btn btn-sm btn-success" target="_blank">Download</a>
                                    <a href="?delete_id=<?php echo $material['id']; ?>" class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this study material?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($materials)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No study materials found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>