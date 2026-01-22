<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course - Artina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .navbar-nav .nav-link { font-weight: bold; font-size: 1.1rem; transition: 0.3s; }
        .navbar-nav .nav-link:hover { transform: scale(1.1); color: #bbb !important; }
        body { background-color: #f5f5f5; padding-top: 80px; }
        
        .page-title { font-family: cursive; font-size: 3rem; font-weight: bold; text-align: center; margin-top: 20px; margin-bottom: 30px; }
        
        .form-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; }
        .form-control:focus { border-color: #212529; box-shadow: 0 0 0 0.25Ref rgba(33, 37, 41, 0.1); }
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

<main class="container py-4">
    <h2 class="page-title">Add New Course</h2>
    
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="form-card">
                <form action="addCourses.php" method="POST" enctype="multipart/form-data">
                    <div class="form-floating mb-3">
                        <input type="file" class="form-control" id="c_img" name="c_img" required>
                        <label for="c_img">Course Thumbnail</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="c_name" placeholder="Course Name" name="c_name" required>
                        <label for="c_name">Course Name</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <textarea class="form-control" id="c_description" placeholder="Description" name="c_description" style="height: 100px" required></textarea>
                        <label for="c_description">Course Description</label>
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-md">
                            <div class="form-floating mb-3">
                                <input type="number" step="0.01" class="form-control" id="c_price" placeholder="Price" name="c_price" required>
                                <label for="c_price">Price ($)</label>
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="form-floating mb-3">
                                <input type="number" step="0.1" max="5" class="form-control" id="c_rating" placeholder="Rating" name="c_rating" required>
                                <label for="c_rating">Initial Rating (0-5)</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="c_teacher" placeholder="Teacher" name="c_teacher" required>
                        <label for="c_teacher">Teacher Name</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="text" class="form-control" id="c_cat" placeholder="Category" name="c_cat" required>
                        <label for="c_cat">Category (e.g. Grammar, Business)</label>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button class="btn btn-dark btn-lg w-100 py-3 fw-bold" type="submit" name="submit">Create Course</button>
                        <a href="course.php" class="btn btn-outline-secondary btn-lg px-4 d-flex align-items-center"><i class="fas fa-times"></i></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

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