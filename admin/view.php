<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Get filter parameters
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$class_filter = $_GET['class'] ?? '';

try {
    // Get unique classes
    $class_stmt = $pdo->query("SELECT DISTINCT class FROM students WHERE class IS NOT NULL AND class != ''");
    $classes = $class_stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Build query for attendance report
    $query = "
        SELECT 
            u.name,
            s.roll_no,
            s.class,
            COUNT(a.id) as total_days,
            SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_days,
            ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as attendance_percentage
        FROM students s
        JOIN users u ON s.user_id = u.id
        LEFT JOIN attendance a ON s.id = a.student_id AND a.date BETWEEN ? AND ?
    ";
    
    $params = [$start_date, $end_date];
    
    if (!empty($class_filter)) {
        $query .= " WHERE s.class = ?";
        $params[] = $class_filter;
    }
    
    $query .= " GROUP BY s.id, u.name, s.roll_no, s.class ORDER BY s.class, u.name";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $attendance_report = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $attendance_report = [];
    $classes = [];
    $error = "Database error: " . $e->getMessage();
}
?>

<?php include 'a_header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="nav flex-column">
                <a class="nav-link" href="dash.php">Dashboard</a>
                <a class="nav-link" href="manage.php">Manage Students</a>
                <a class="nav-link" href="atten.php">Mark Attendance</a>
                <a class="nav-link active" href="view.php">View Attendance</a>
                <a class="nav-link" href="a_ann.php">Announcements</a>
                <a class="nav-link" href="course.php">Manage Courses</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Attendance Report</h2>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Filter Report</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Class</label>
                            <select class="form-control" name="class">
                                <option value="">All Classes</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class; ?>" <?php echo $class_filter == $class ? 'selected' : ''; ?>>
                                        <?php echo $class; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Generate Report</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Attendance Summary (<?php echo $start_date . ' to ' . $end_date; ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Roll No</th>
                                <th>Class</th>
                                <th>Total Days</th>
                                <th>Present Days</th>
                                <th>Attendance %</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance_report as $record): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($record['name']); ?></td>
                                <td><?php echo htmlspecialchars($record['roll_no']); ?></td>
                                <td><?php echo htmlspecialchars($record['class']); ?></td>
                                <td><?php echo $record['total_days']; ?></td>
                                <td><?php echo $record['present_days']; ?></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar <?php echo $record['attendance_percentage'] >= 75 ? 'bg-success' : ($record['attendance_percentage'] >= 50 ? 'bg-warning' : 'bg-danger'); ?>" 
                                             role="progressbar" 
                                             style="width: <?php echo $record['attendance_percentage']; ?>%"
                                             aria-valuenow="<?php echo $record['attendance_percentage']; ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            <?php echo $record['attendance_percentage']; ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?php echo $record['attendance_percentage'] >= 75 ? 'bg-success' : ($record['attendance_percentage'] >= 50 ? 'bg-warning' : 'bg-danger'); ?>">
                                        <?php echo $record['attendance_percentage'] >= 75 ? 'Good' : ($record['attendance_percentage'] >= 50 ? 'Average' : 'Poor'); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($attendance_report)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No attendance records found for the selected period</td>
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