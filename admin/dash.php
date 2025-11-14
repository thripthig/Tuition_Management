<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$db = $pdo; // use the existing PDO connection

// Get statistics for dashboard
try {
    $students_count = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $courses_count = $db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $announcements_count = $db->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
    $today_attendance = $db->query("SELECT COUNT(*) FROM attendance WHERE date = CURDATE()")->fetchColumn();
    
    // Get recent students
    $recent_students_stmt = $db->query("SELECT s.*, u.name FROM students s JOIN users u ON s.user_id = u.id ORDER BY s.id DESC LIMIT 5");
    $recent_students = $recent_students_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get recent announcements
    $recent_announcements_stmt = $db->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
    $recent_announcements = $recent_announcements_stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $students_count = $courses_count = $announcements_count = $today_attendance = 0;
    $recent_students = $recent_announcements = [];
}
?>

<?php include 'a_header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="nav flex-column">
                <a class="nav-link active" href="dash.php">Dashboard</a>
                <!-- <a class="nav-link" href="manage_students.php">Manage Students</a> -->
                <a class="nav-link" href="atten.php">Mark Attendance</a>
                <a class="nav-link" href="view.php">View Attendance</a>
                <a class="nav-link" href="a_ann.php">Announcements</a>
                <a class="nav-link" href="course.php">Manage Courses</a>
                <a class="nav-link" href="manage.php">Manage Timetable</a>
                <a class="nav-link" href="study_materials.php">Study Materials</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Admin Dashboard</h2>
            <span class="text-muted">Welcome, <?php echo $_SESSION['name']; ?></span>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mt-4">
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Total Students</h5>
                                <h2 class="card-text"><?php echo $students_count; ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Courses</h5>
                                <h2 class="card-text"><?php echo $courses_count; ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Announcements</h5>
                                <h2 class="card-text"><?php echo $announcements_count; ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-bullhorn fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Today's Attendance</h5>
                                <h2 class="card-text"><?php echo $today_attendance; ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clipboard-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="manage.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user-plus"></i> Add Student
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="atten.php" class="btn btn-outline-success w-100">
                                    <i class="fas fa-clipboard-list"></i> Mark Attendance
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="a_ann.php" class="btn btn-outline-info w-100">
                                    <i class="fas fa-bullhorn"></i> Post Announcement
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="course.php" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-book"></i> Add Course
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <!-- Recent Students -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Students</h5>
                        <a href="manage.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recent_students)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_students as $student): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($student['name']); ?></h6>
                                            <small class="text-muted">Roll No: <?php echo htmlspecialchars($student['roll_no']); ?> | Class: <?php echo htmlspecialchars($student['class']); ?></small>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">New</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-center text-muted">No students found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Recent Announcements -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Announcements</h5>
                        <a href="a_ann.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recent_announcements)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_announcements as $announcement): ?>
                                    <div class="list-group-item">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($announcement['title']); ?></h6>
                                        <p class="mb-1 small"><?php echo nl2br(htmlspecialchars(substr($announcement['message'], 0, 100) . '...')); ?></p>
                                        <small class="text-muted"><?php echo date('M j, Y g:i A', strtotime($announcement['created_at'])); ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-center text-muted">No announcements yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>