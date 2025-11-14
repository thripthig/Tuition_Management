<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle add/edit course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = sanitize($_POST['course_name']);
    $description = sanitize($_POST['description']);
    $course_id = $_POST['course_id'] ?? null;

    if (empty($course_name)) {
        $error = 'Course name is required';
    } else {
        try {
            if ($course_id) {
                // Update existing course
                $stmt = $pdo->prepare("UPDATE courses SET course_name = ?, description = ? WHERE id = ?");
                $stmt->execute([$course_name, $description, $course_id]);
                $success = 'Course updated successfully!';
            } else {
                // Insert new course
                $stmt = $pdo->prepare("INSERT INTO courses (course_name, description) VALUES (?, ?)");
                $stmt->execute([$course_name, $description]);
                $success = 'Course added successfully!';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Handle delete course
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$delete_id]);
        $success = 'Course deleted successfully!';
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Get course for editing
$edit_course = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    try {
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$edit_id]);
        $edit_course = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Get all courses
try {
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY course_name");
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
                <a class="nav-link active" href="course.php">Manage Courses</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Manage Courses</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5><?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if ($edit_course): ?>
                        <input type="hidden" name="course_id" value="<?php echo $edit_course['id']; ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Course Name</label>
                        <input type="text" class="form-control" name="course_name" 
                               value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_name']) : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?php echo $edit_course ? htmlspecialchars($edit_course['description']) : ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_course ? 'Update Course' : 'Add Course'; ?>
                    </button>
                    <?php if ($edit_course): ?>
                        <a href="courses.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>All Courses</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Course Name</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo $course['id']; ?></td>
                                <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($course['description']); ?></td>
                                <td>
                                    <a href="?edit_id=<?php echo $course['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="?delete_id=<?php echo $course['id']; ?>" class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($courses)): ?>
                            <tr>
                                <td colspan="4" class="text-center">No courses found</td>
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