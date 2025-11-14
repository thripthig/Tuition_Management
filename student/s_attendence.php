<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

// ensure_session_started();

if (!isLoggedIn() || !isStudent()) {
    redirect('../login.php');
}

// Get student details
try {
    $stmt = $pdo->prepare("SELECT s.id FROM students s WHERE s.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        die("Student record not found");
    }
    
    // Get filter parameters
    $month = $_GET['month'] ?? date('Y-m');
    $start_date = $month . '-01';
    $end_date = date('Y-m-t', strtotime($start_date));
    
    // Get attendance records
    $attendance_stmt = $pdo->prepare("
        SELECT date, status 
        FROM attendance 
        WHERE student_id = ? AND date BETWEEN ? AND ? 
        ORDER BY date DESC
    ");
    $attendance_stmt->execute([$student['id'], $start_date, $end_date]);
    $attendance_records = $attendance_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate monthly summary
    $present_days = 0;
    $absent_days = 0;
    foreach ($attendance_records as $record) {
        if ($record['status'] === 'Present') {
            $present_days++;
        } else {
            $absent_days++;
        }
    }
    $total_days = $present_days + $absent_days;
    $attendance_percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 2) : 0;
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<?php include 's_header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="nav flex-column">
                <a class="nav-link" href="dash.php">Dashboard</a>
                <a class="nav-link active" href="s_attendence.php">My Attendance</a>
                <a class="nav-link" href="timetable.php">Timetable</a>
                <a class="nav-link" href="notes.php">Study Materials</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>My Attendance</h2>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Filter by Month</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Select Month</label>
                            <input type="month" class="form-control" name="month" value="<?php echo $month; ?>">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">View Attendance</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Monthly Summary - <?php echo date('F Y', strtotime($month . '-01')); ?></h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5>Total Days</h5>
                                <h3><?php echo $total_days; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5>Present</h5>
                                <h3><?php echo $present_days; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h5>Absent</h5>
                                <h3><?php echo $absent_days; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5>Percentage</h5>
                                <h3><?php echo $attendance_percentage; ?>%</h3>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="progress" style="height: 30px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo $attendance_percentage; ?>%"
                             aria-valuenow="<?php echo $attendance_percentage; ?>" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            <?php echo $attendance_percentage; ?>%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Daily Attendance Records</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance_records as $record): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($record['date'])); ?></td>
                                <td><?php echo date('l', strtotime($record['date'])); ?></td>
                                <td>
                                    <span class="badge <?php echo $record['status'] === 'Present' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo $record['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($attendance_records)): ?>
                            <tr>
                                <td colspan="3" class="text-center">No attendance records found for the selected month</td>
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