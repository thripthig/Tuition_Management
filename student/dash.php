<?php

ob_start();

// session_start(); // ✅ Ensure session is started before using $_SESSION

require_once '../includes/db.php';
require_once '../includes/functions.php';

// ✅ Check if PDO connection exists
if (!isset($pdo)) {
    die("Database connection not established. Please check db.php");
    echo("Database connection not established. Please check db.php");
}

if (!function_exists('isLoggedIn') || !function_exists('isStudent')) {
    die("Required functions not loaded. Please check includes/functions.php");
}

// ✅ Prevent undefined session use
if (!isset($_SESSION['user_id'])) {
    redirect('../login.php');
}

if (!isLoggedIn() || !isStudent()) {
    redirect('../login.php');
}

try {
    // ✅ Get student details safely
    $stmt = $pdo->prepare("SELECT * FROM students WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    $attendance_summary = ['total_days' => 0, 'present_days' => 0, 'percentage' => 0];
    $announcements = [];

    if ($student && isset($student['id'])) {
        $attendance_stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_days,
                SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
                ROUND((SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as percentage
            FROM attendance 
            WHERE student_id = ?
        ");
        $attendance_stmt->execute([$student['id']]);
        $attendance_summary = $attendance_stmt->fetch(PDO::FETCH_ASSOC) ?: ['total_days' => 0, 'present_days' => 0, 'percentage' => 0];
    }

    // ✅ Handle announcements safely
    $announcement_stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
    $announcements = $announcement_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $student = [];
    $attendance_summary = ['total_days' => 0, 'present_days' => 0, 'percentage' => 0];
    $announcements = [];
}
?>
<?php include 's_header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="nav flex-column">
                <a class="nav-link active" href="dash.php">Dashboard</a>
                <a class="nav-link" href="s_attendence.php">My Attendance</a>
                <a class="nav-link" href="profile.php">My Profile</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Student Dashboard</h2>
        
        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Total Classes</h5>
                        <h2 class="card-text"><?php echo $attendance_summary['total_days']; ?></h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Present Days</h5>
                        <h2 class="card-text"><?php echo $attendance_summary['present_days']; ?></h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Attendance %</h5>
                        <h2 class="card-text"><?php echo $attendance_summary['percentage']; ?>%</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>My Information</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($student): ?>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?></p>
                            <p><strong>Roll No:</strong> <?php echo htmlspecialchars($student['roll_no'] ?? ''); ?></p>
                            <p><strong>Class:</strong> <?php echo htmlspecialchars($student['class'] ?? ''); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($student['phone'] ?? 'Not provided'); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></p>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                Student profile not complete. Please contact administrator.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Recent Announcements</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($announcements)): ?>
                            <?php foreach ($announcements as $announcement): ?>
                                <div class="mb-3 pb-3 border-bottom">
                                    <h6><?php echo htmlspecialchars($announcement['title']); ?></h6>
                                    <p class="small"><?php echo nl2br(htmlspecialchars($announcement['message'])); ?></p>
                                    <small class="text-muted"><?php echo date('M j, Y', strtotime($announcement['created_at'])); ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-center text-muted">No announcements yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Quick Links</h5>
                <div class="row mt-3">
                    <div class="col-md-3 mb-2">
                        <a href="view_attendance.php" class="btn btn-outline-primary w-100">View Attendance</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="profile.php" class="btn btn-outline-success w-100">My Profile</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="../courses.php" class="btn btn-outline-info w-100">Courses</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="../logout.php" class="btn btn-outline-warning w-100">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; 
ob_end_flush();

?>