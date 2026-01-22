<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users");
$stmt->execute();
$users_data = $stmt->fetchAll();

$stmt = $conn->prepare("SELECT * FROM courses");
$stmt->execute();
$courses_data = $stmt->fetchAll();

$num_users = count($users_data);
$num_admins = 0;
foreach ($users_data as $user) {
    if ($user['is_admin'] == 1) {
        $num_admins++;
    }
}

$num_courses = count($courses_data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .navbar-nav .nav-link { font-weight: bold; font-size: 1.1rem; transition: 0.3s; }
        .navbar-nav .nav-link:hover { transform: scale(1.1); color: #bbb !important; }
        body { background-color: #f5f5f5; padding-top: 80px; }
        
        .page-title { font-family: cursive; font-size: 3rem; font-weight: bold; text-align: center; margin-top: 20px; margin-bottom: 30px; }
        
        .card { transition: all 0.3s ease; border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .card-img-top { height: 200px; object-fit: cover; transition: transform 0.5s; }
        .card:hover .card-img-top { transform: scale(1.05); }
        
        .sidebar-link { border-radius: 10px; margin-bottom: 5px; font-weight: 500; }
        .sidebar-link.active { background-color: #212529; border-color: #212529; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navRes">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navRes">
            <a class="navbar-brand me-4" href="#">
</a>
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-white" href="home.php"><i class="fas fa-home me-1"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="about.php"><i class="fas fa-info-circle me-1"></i> About</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="course-h.php"><i class="fas fa-book me-1"></i> Course</a></li>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a class="text-white" href="#" data-bs-toggle="dropdown"><i class="fas fa-globe-americas"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><img src="img/15.png" width="20" class="me-2"> English</a></li>
                        <li><a class="dropdown-item" href="#"><img src="img/14.png" width="20" class="me-2"> French</a></li>
                        <li><a class="dropdown-item" href="#"><img src="img/13.png" width="20" class="me-2"> Albanian</a></li>
                    </ul>
                </div>

                <div class="dropdown">
                    <a class="text-white position-relative" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">1</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow p-3" style="width: 280px;">
                        <p class="small fw-bold border-bottom pb-2">Notifications</p>
                        <a href="#!" class="dropdown-item p-0 mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-alt text-success me-2"></i>
                                <div>
                                    <p class="mb-0 small text-wrap">New course available now!</p>
                                    <small class="text-muted">3 mins ago</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="dropdown">
                    <a class="dropdown-toggle d-flex align-items-center text-decoration-none" href="#" data-bs-toggle="dropdown">
                        <img src="img/p1.jpg" class="rounded-circle border border-2 border-light" height="35" width="35" alt="Profile" onerror="this.src='https://via.placeholder.com/35'"/>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="setting.php"><i class="fas fa-cog me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-md-5 mt-4">
    <div class="row">
        <aside class="col-md-3 col-lg-2">
            <div class="list-group shadow-sm">
                <a href="course.php" class="list-group-item list-group-item-action active sidebar-link">
                    <i class="fas fa-layer-group me-2"></i> Courses
                </a>
                <a href="coursesView.php" class="list-group-item list-group-item-action sidebar-link">
                    <i class="fas fa-plus-circle me-2"></i> Add Course
                </a>
                <a href="users.php" class="list-group-item list-group-item-action sidebar-link">
                    <i class="fas fa-users me-2"></i> Users
                </a>
            </div>
        </aside>

        <main class="col-md-9 col-lg-10">
            <h2 class="page-title text-start">Manage Courses</h2>
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($courses_data as $course): ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="img/<?php echo $course['c_img'];?>" class="card-img-top" alt="Course Image" onerror="this.src='https://via.placeholder.com/300x200'">
                            <span class="position-absolute top-0 end-0 m-3 badge bg-dark opacity-75"><?php echo $course['c_cat'];?></span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo $course['c_name'];?></h5>
                            <p class="card-text text-muted small"><?php echo substr($course['c_description'], 0, 100); ?>...</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-success fw-bold fs-5">$<?php echo $course['c_price'];?></span>
                                <span class="text-warning small"><i class="fas fa-star me-1"></i><?php echo $course['c_rating'];?></span>
                            </div>
                            
                            <p class="small mb-3"><i class="fas fa-chalkboard-teacher me-2 text-primary"></i><?php echo $course['c_teacher'];?></p>
                            
                            <div class="d-flex gap-2">
                                <a href="editCourse.php?id=<?php echo $course['id'];?>" class="btn btn-sm btn-outline-secondary w-100">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="deleteCourse.php?id=<?php echo $course['id'];?>" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Delete this course?')">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>

<footer class="bg-white border-top py-5 mt-5">
    <div class="container">
        <div class="row g-4 text-start">
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">ARTINA</h5>
                <p class="text-muted">Empowering students through quality online education across the globe.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="fw-bold mb-3">Links</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-decoration-none text-muted">Pricing</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Courses</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Help</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold mb-3">Contact</h6>
                <p class="text-muted small mb-1"><i class="fas fa-envelope me-2"></i> info@artina.com</p>
                <p class="text-muted small"><i class="fas fa-phone me-2"></i> +389 7x xxx xxx</p>
            </div>
        </div>
        <hr class="my-4 text-muted">
        <div class="text-center text-muted small">
            © 2026 Artina. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>