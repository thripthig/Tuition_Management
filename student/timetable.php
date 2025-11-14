<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isStudent()) {
    redirect('../login.php');
}
?>

<?php include 's_header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="sidebar">
            <div class="nav flex-column">
                <a class="nav-link" href="dash.php">Dashboard</a>
                <a class="nav-link" href="s_attendence.php">My Attendance</a>
                <a class="nav-link active" href="timetable.php">Timetable</a>
                <a class="nav-link" href="notes.php">Study Materials</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Class Timetable</h2>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>Time</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                                <th>Saturday</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="table-secondary">9:00 AM - 10:00 AM</td>
                                <td>Mathematics</td>
                                <td>Physics</td>
                                <td>Mathematics</td>
                                <td>Chemistry</td>
                                <td>Mathematics</td>
                                <td>Revision</td>
                            </tr>
                            <tr>
                                <td class="table-secondary">10:00 AM - 11:00 AM</td>
                                <td>Physics</td>
                                <td>Chemistry</td>
                                <td>Physics</td>
                                <td>Mathematics</td>
                                <td>Physics</td>
                                <td>Test</td>
                            </tr>
                            <tr>
                                <td class="table-secondary">11:00 AM - 11:15 AM</td>
                                <td colspan="6" class="text-center table-warning">Break</td>
                            </tr>
                            <tr>
                                <td class="table-secondary">11:15 AM - 12:15 PM</td>
                                <td>Chemistry</td>
                                <td>Mathematics</td>
                                <td>Chemistry</td>
                                <td>Physics</td>
                                <td>Chemistry</td>
                                <td>Doubt Session</td>
                            </tr>
                            <tr>
                                <td class="table-secondary">12:15 PM - 1:15 PM</td>
                                <td>Biology</td>
                                <td>Biology</td>
                                <td>Biology</td>
                                <td>Biology</td>
                                <td>Biology</td>
                                <td>-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    <h5>Notes:</h5>
                    <ul>
                        <li>Classes are held from Monday to Saturday</li>
                        <li>Sunday is a holiday</li>
                        <li>Special doubt clearing sessions on Saturdays</li>
                        <li>Weekly tests every Saturday</li>
                        <li>For any changes, please contact the admin</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>