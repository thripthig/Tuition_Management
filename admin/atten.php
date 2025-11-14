<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle attendance submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = sanitize($_POST['date']);
    $attendance = $_POST['attendance'] ?? [];

    if (empty($date)) {
        $error = 'Please select a date';
    } else {
        try {
            $pdo->beginTransaction();
            
            // Delete existing attendance for the date
            $stmt = $pdo->prepare("DELETE FROM attendance WHERE date = ?");
            $stmt->execute([$date]);
            
            // Insert new attendance records
            $stmt = $pdo->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
            
            foreach ($attendance as $student_id => $status) {
                $stmt->execute([$student_id, $date, $status]);
            }
            
            $pdo->commit();
            $success = 'Attendance marked successfully for ' . $date;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Get all students
try {
    $stmt = $pdo->query("
        SELECT s.id, u.name, s.roll_no, s.class 
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        ORDER BY s.class, u.name
    ");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $students = [];
}

// Get today's date for default value
$today = date('Y-m-d');
?>

<?php include 'a_header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="nav flex-column">
                <a class="nav-link" href="dash.php">Dashboard</a>
                <!-- <a class="nav-link" href="manage_students.php">Manage Students</a> -->
                <a class="nav-link active" href="atten.php">Mark Attendance</a>
                <a class="nav-link" href="view.php">View Attendance</a>
                <a class="nav-link" href="a_ann.php">Announcements</a>
                <a class="nav-link" href="course.php">Manage Courses</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Mark Attendance</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Attendance Form</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Select Date</label>
                            <input type="date" class="form-control" name="date" value="<?php echo $today; ?>" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">Save Attendance</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped attendance-table">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Roll No</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                                    <td><?php echo htmlspecialchars($student['class']); ?></td>
                                    <td>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" 
                                                   name="attendance[<?php echo $student['id']; ?>]" 
                                                   value="Present" id="present_<?php echo $student['id']; ?>" checked>
                                            <label class="form-check-label" for="present_<?php echo $student['id']; ?>">Present</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" 
                                                   name="attendance[<?php echo $student['id']; ?>]" 
                                                   value="Absent" id="absent_<?php echo $student['id']; ?>">
                                            <label class="form-check-label" for="absent_<?php echo $student['id']; ?>">Absent</label>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($students)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No students found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Save Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>