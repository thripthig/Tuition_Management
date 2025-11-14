<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

// ensure_session_started();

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
                <a class="nav-link" href="timetable.php">Timetable</a>
                <a class="nav-link active" href="notes.php">Study Materials</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Study Materials & Notes</h2>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Mathematics</h5>
                        <p class="card-text">Study materials for Mathematics</p>
                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm me-2">Chapter 1 PDF</a>
                            <a href="#" class="btn btn-outline-primary btn-sm">Chapter 2 PDF</a>
                        </div>
                        <div class="mt-2">
                            <a href="#" class="btn btn-outline-success btn-sm me-2">Formulas</a>
                            <a href="#" class="btn btn-outline-success btn-sm">Practice Sets</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Physics</h5>
                        <p class="card-text">Study materials for Physics</p>
                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm me-2">Mechanics PDF</a>
                            <a href="#" class="btn btn-outline-primary btn-sm">Optics PDF</a>
                        </div>
                        <div class="mt-2">
                            <a href="#" class="btn btn-outline-success btn-sm me-2">Formulas</a>
                            <a href="#" class="btn btn-outline-success btn-sm">Lab Manual</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Chemistry</h5>
                        <p class="card-text">Study materials for Chemistry</p>
                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm me-2">Organic PDF</a>
                            <a href="#" class="btn btn-outline-primary btn-sm">Inorganic PDF</a>
                        </div>
                        <div class="mt-2">
                            <a href="#" class="btn btn-outline-success btn-sm me-2">Periodic Table</a>
                            <a href="#" class="btn btn-outline-success btn-sm">Reactions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Biology</h5>
                        <p class="card-text">Study materials for Biology</p>
                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm me-2">Botany PDF</a>
                            <a href="#" class="btn btn-outline-primary btn-sm">Zoology PDF</a>
                        </div>
                        <div class="mt-2">
                            <a href="#" class="btn btn-outline-success btn-sm me-2">Diagrams</a>
                            <a href="#" class="btn btn-outline-success btn-sm">Terminology</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Previous Papers</h5>
                        <p class="card-text">Previous year question papers</p>
                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-warning btn-sm me-2">2023 Papers</a>
                            <a href="#" class="btn btn-outline-warning btn-sm">2022 Papers</a>
                        </div>
                        <div class="mt-2">
                            <a href="#" class="btn btn-outline-warning btn-sm me-2">2021 Papers</a>
                            <a href="#" class="btn btn-outline-warning btn-sm">2020 Papers</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Reference Books</h5>
                        <p class="card-text">Recommended reference books</p>
                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-info btn-sm me-2">Maths Books</a>
                            <a href="#" class="btn btn-outline-info btn-sm">Science Books</a>
                        </div>
                        <div class="mt-2">
                            <a href="#" class="btn btn-outline-info btn-sm me-2">Sample Books</a>
                            <a href="#" class="btn btn-outline-info btn-sm">Guide Books</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5>Important Instructions:</h5>
                <ul>
                    <li>All study materials are for educational purposes only</li>
                    <li>Download the materials before the class for better preparation</li>
                    <li>Complete the assignments on time</li>
                    <li>Contact your teacher if you have any doubts</li>
                    <li>Regular revision is recommended for better retention</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>