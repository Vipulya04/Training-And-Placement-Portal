<?php
session_start();
require_once 'php/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

// Fetch all courses
$query = "SELECT * FROM cms2024_courses WHERE status = 1 ORDER BY course_name";
$result = $conn->query($query);
$courses = $result->fetch_all(MYSQLI_ASSOC);

// Fetch user's enrolled courses
$enrolled_query = "SELECT course_id FROM cms2024_enrollments WHERE student_id = ?";
$stmt = $conn->prepare($enrolled_query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$enrolled_result = $stmt->get_result();
$enrolled_courses = [];
while ($row = $enrolled_result->fetch_assoc()) {
    $enrolled_courses[] = $row['course_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses - Training and Placement Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .course-card {
            transition: transform 0.3s ease;
            height: 100%;
        }
        .course-card:hover {
            transform: translateY(-5px);
        }
        .enrolled-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Training Portal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="courses.php">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_courses.php">My Courses</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="php/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="mb-4">Available Courses</h1>
        
        <div class="row g-4">
            <?php foreach ($courses as $course): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card course-card">
                    <?php if (in_array($course['id'], $enrolled_courses)): ?>
                    <div class="enrolled-badge">
                        <span class="badge bg-success">Enrolled</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($course['course_name']); ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($course['course_code']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($course['description']); ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary"><?php echo htmlspecialchars($course['credits']); ?> Credits</span>
                            <?php if (!in_array($course['id'], $enrolled_courses)): ?>
                            <a href="course_sections.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary">
                                Enroll Now
                            </a>
                            <?php else: ?>
                            <a href="course_sections.php?course_id=<?php echo $course['id']; ?>" class="btn btn-success">
                                Continue Learning
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 