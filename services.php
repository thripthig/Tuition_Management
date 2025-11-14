<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

try {
    $stmt = $pdo->query("SELECT * FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $courses = [];
}
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <h1 class="text-center mb-4">Our Courses</h1>
        <p class="text-center lead">Explore our comprehensive range of courses designed for academic excellence</p>
        
        <div class="row">
            <?php foreach ($courses as $course): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($course['course_name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($course['description']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($courses)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No courses available at the moment.
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="card mt-4">
            <div class="card-body">
                <h3>Additional Features</h3>
                <ul>
                    <li>Regular tests and assessments</li>
                    <li>Doubt clearing sessions</li>
                    <li>Study material provided</li>
                    <li>Parent-teacher meetings</li>
                    <li>Progress reports</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>