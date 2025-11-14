<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle add/edit timetable
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day_of_week = sanitize($_POST['day_of_week']);
    $start_time = sanitize($_POST['start_time']);
    $end_time = sanitize($_POST['end_time']);
    $subject = sanitize($_POST['subject']);
    $class = sanitize($_POST['class']);
    $teacher = sanitize($_POST['teacher']);
    $room = sanitize($_POST['room']);
    $timetable_id = $_POST['timetable_id'] ?? null;

    if (empty($day_of_week) || empty($start_time) || empty($end_time) || empty($subject)) {
        $error = 'Please fill in all required fields';
    } else {
        try {
            if ($timetable_id) {
                // Update existing timetable
                $stmt = $pdo->prepare("UPDATE timetable SET day_of_week = ?, start_time = ?, end_time = ?, subject = ?, class = ?, teacher = ?, room = ? WHERE id = ?");
                $stmt->execute([$day_of_week, $start_time, $end_time, $subject, $class, $teacher, $room, $timetable_id]);
                $success = 'Timetable updated successfully!';
            } else {
                // Insert new timetable
                $stmt = $pdo->prepare("INSERT INTO timetable (day_of_week, start_time, end_time, subject, class, teacher, room) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$day_of_week, $start_time, $end_time, $subject, $class, $teacher, $room]);
                $success = 'Timetable entry added successfully!';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Handle delete timetable
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM timetable WHERE id = ?");
        $stmt->execute([$delete_id]);
        $success = 'Timetable entry deleted successfully!';
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Get timetable for editing
$edit_timetable = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    try {
        $stmt = $pdo->prepare("SELECT * FROM timetable WHERE id = ?");
        $stmt->execute([$edit_id]);
        $edit_timetable = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Get all timetable entries
try {
    $stmt = $pdo->query("SELECT * FROM timetable ORDER BY 
        FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'),
        start_time");
    $timetable_entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $timetable_entries = [];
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
                <a class="nav-link active" href="manage.php">Manage Timetable</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Manage Timetable</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5><?php echo $edit_timetable ? 'Edit Timetable Entry' : 'Add New Timetable Entry'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if ($edit_timetable): ?>
                        <input type="hidden" name="timetable_id" value="<?php echo $edit_timetable['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Day of Week *</label>
                            <select class="form-control" name="day_of_week" required>
                                <option value="">Select Day</option>
                                <option value="Monday" <?php echo ($edit_timetable && $edit_timetable['day_of_week'] == 'Monday') ? 'selected' : ''; ?>>Monday</option>
                                <option value="Tuesday" <?php echo ($edit_timetable && $edit_timetable['day_of_week'] == 'Tuesday') ? 'selected' : ''; ?>>Tuesday</option>
                                <option value="Wednesday" <?php echo ($edit_timetable && $edit_timetable['day_of_week'] == 'Wednesday') ? 'selected' : ''; ?>>Wednesday</option>
                                <option value="Thursday" <?php echo ($edit_timetable && $edit_timetable['day_of_week'] == 'Thursday') ? 'selected' : ''; ?>>Thursday</option>
                                <option value="Friday" <?php echo ($edit_timetable && $edit_timetable['day_of_week'] == 'Friday') ? 'selected' : ''; ?>>Friday</option>
                                <option value="Saturday" <?php echo ($edit_timetable && $edit_timetable['day_of_week'] == 'Saturday') ? 'selected' : ''; ?>>Saturday</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class</label>
                            <input type="text" class="form-control" name="class" 
                                   value="<?php echo $edit_timetable ? htmlspecialchars($edit_timetable['class']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Time *</label>
                            <input type="time" class="form-control" name="start_time" 
                                   value="<?php echo $edit_timetable ? $edit_timetable['start_time'] : ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Time *</label>
                            <input type="time" class="form-control" name="end_time" 
                                   value="<?php echo $edit_timetable ? $edit_timetable['end_time'] : ''; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subject *</label>
                            <input type="text" class="form-control" name="subject" 
                                   value="<?php echo $edit_timetable ? htmlspecialchars($edit_timetable['subject']) : ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teacher</label>
                            <input type="text" class="form-control" name="teacher" 
                                   value="<?php echo $edit_timetable ? htmlspecialchars($edit_timetable['teacher']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <input type="text" class="form-control" name="room" 
                               value="<?php echo $edit_timetable ? htmlspecialchars($edit_timetable['room']) : ''; ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_timetable ? 'Update Timetable' : 'Add Timetable'; ?>
                    </button>
                    <?php if ($edit_timetable): ?>
                        <a href="manage_timetable.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Current Timetable</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Time</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Teacher</th>
                                <th>Room</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($timetable_entries as $entry): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($entry['day_of_week']); ?></td>
                                <td><?php echo date('h:i A', strtotime($entry['start_time'])); ?> - <?php echo date('h:i A', strtotime($entry['end_time'])); ?></td>
                                <td><?php echo htmlspecialchars($entry['subject']); ?></td>
                                <td><?php echo htmlspecialchars($entry['class']); ?></td>
                                <td><?php echo htmlspecialchars($entry['teacher']); ?></td>
                                <td><?php echo htmlspecialchars($entry['room']); ?></td>
                                <td>
                                    <a href="?edit_id=<?php echo $entry['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="?delete_id=<?php echo $entry['id']; ?>" class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this timetable entry?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($timetable_entries)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No timetable entries found</td>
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