<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM users";
$selectUsers = $conn->prepare($sql);
$selectUsers->execute();
$users_data = $selectUsers->fetchAll();

$sql1 = "SELECT * FROM courses";
$selectCourses = $conn->prepare($sql1);
$selectCourses->execute();
$courses_data = $selectCourses->fetchAll();

$num_users = count($users_data);
$num_admins = 0;
foreach ($users_data as $user) {
    if ($user['is_admin'] == 1) $num_admins++;
}
$num_courses = count($courses_data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artina Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
      :root { --primary-blue: #3F84B3; }
        body { background-color: #f5f5f5; padding-top: 56px; }
        
        .navbar-nav .nav-link { font-weight: bold; font-size: 1.1rem; transition: 0.3s; }
        .navbar-nav .nav-link:hover { transform: scale(1.1); color: #bbb !important; }
        
        .carousel-item { height: 550px; }
        .carousel-item img { object-fit: cover; height: 100%; filter: brightness(70%); }
        .carousel-caption { bottom: 20%; background: rgba(0,0,0,0.5); padding: 2rem; border-radius: 15px; }
      .mission-section h2 { font-weight: 800; color: #212529; position: relative; padding-bottom: 10px; }
        .mission-section h2::after { content: ''; position: absolute; left: 0; bottom: 0; width: 50px; height: 3px; background: var(--primary-blue); }
        .mission-img { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
        .mission-img:hover { transform: translateY(-10px); }
        .counter-container { display: flex; align-items: center; justify-content: center; gap: 40px; margin: 50px 0; }
        .counter-container { display: flex; align-items: center; justify-content: center; gap: 40px; margin: 50px 0; }  
        .counter-item { text-align: center; }
        .counter-circle { 
            width: 120px; height: 120px; border-radius: 50%; background: white; 
            display: flex; justify-content: center; align-items: center; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); position: relative; overflow: hidden; }
        .counter-number { font-size: 2.5rem; font-weight: bold; z-index: 2; position: relative; transition: 0.4s; }
        .counter-circle::before {
            content: ""; position: absolute; width: 100%; height: 100%;
            background: var(--primary-blue); transform: scale(0); transition: 0.4s; border-radius: 50%;
        }
        .counter-circle:hover::before { transform: scale(1); }
        .counter-circle:hover .counter-number { color: white; }

        .course-img { object-fit: cover; width: 100%; height: 280px; transition: 0.4s; }
        .card:hover .course-img { transform: scale(1.05); }
        .courses-title { font-family: 'Segoe UI', sans-serif; font-size: 3rem; font-weight: bold; text-align: center; margin: 50px 0; }

        #translation-results { min-height: 60px; background: #fff; }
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
                        <li><a class="dropdown-item" href="#"><img src="img/15.png" width="20" class="me-2" onerror="this.hidden=true"> English</a></li>
                        <li><a class="dropdown-item" href="#"><img src="img/14.png" width="20" class="me-2" onerror="this.hidden=true"> French</a></li>
                        <li><a class="dropdown-item" href="#"><img src="img/13.png" width="20" class="me-2" onerror="this.hidden=true"> Albanian</a></li>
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
                        <a href="#!" class="btn btn-sm btn-light w-100 mt-2">View All</a>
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

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/a1.jpg" class="d-block w-100" alt="Slide 1">
            <div class="carousel-caption">
                <h2 class="display-4 fw-bold">Learn Without Limits</h2>
                <p class="lead">Access thousands of courses from industry experts.</p>
                <a href="#courses" class="btn btn-primary btn-lg px-4">Browse Now</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="img/a3.jpg" class="d-block w-100" alt="Slide 2">
            <div class="carousel-caption">
                <h2 class="display-4 fw-bold">Build Your Future</h2>
                <p class="lead">Get the skills you need for the job you want.</p>
                <a href="about.php" class="btn btn-outline-light btn-lg px-4">Learn More</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071" class="d-block w-100" alt="Slide 3">
            <div class="carousel-caption">
                <h2 class="display-4 fw-bold">Join Our Community</h2>
                <p class="lead">Connect with thousands of students worldwide.</p>
                <a href="register.php" class="btn btn-primary btn-lg px-4">Get Started</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<div class="container py-5 mission-section">
    <div class="text-center mb-5">
        <h6 class="text-primary fw-bold text-uppercase">Who We Are</h6>
        <h1 class="fw-bold">Our Commitment to Excellence</h1>
    </div>

    <div class="row align-items-center mb-5">
        <div class="col-md-6 order-md-2 ps-md-5">
            <h2>Our Mission</h2>
            <p class="text-muted lead">Our mission is to revolutionize online education by providing accessible, high-quality learning experiences to individuals worldwide. We believe knowledge should have no borders.</p>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-success me-2"></i> Quality Content</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Global Accessibility</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Expert Mentorship</li>
            </ul>
        </div>
        <div class="col-md-6 order-md-1">
            <img src="img/a2.jpg" class="img-fluid mission-img" alt="Mission">
        </div>
    </div>

    <div class="row align-items-center mb-5">
        <div class="col-md-6 pe-md-5">
            <h2>Our Team</h2>
            <p class="text-muted lead">Meet the dedicated team behind our platform. Educators, content creators, and technology experts working together to provide enriching learning experiences for every student.</p>
            <a href="team.php" class="btn btn-dark px-4">Meet Everyone</a>
        </div>
        <div class="col-md-6">
            <img src="img/a1.jpg" class="img-fluid mission-img" alt="Team">
        </div>
    </div>

    <div class="row align-items-center">
        <div class="col-md-6 order-md-2 ps-md-5">
            <h2>About Us</h2>
            <p class="text-muted lead">Our platform is more than an online learning hub; it's a global community of curious minds and lifelong learners exploring new skills and professional passions.</p>
            <p class="text-muted">Founded in 2024, we have helped thousands of students transition into new careers through practical, project-based education.</p>
        </div>
        <div class="col-md-6 order-md-1">
            <img src="img/a3.jpg" class="img-fluid mission-img" alt="About">
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 card shadow border-0 p-4">
            <h3 class="text-center mb-4"><i class="fas fa-language me-2 text-primary"></i>Quick Translator</h3>
            <div class="mb-3">
                <textarea id="text-to-translate" class="form-control" rows="3" placeholder="Type text here..."></textarea>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label class="small text-muted">From:</label>
                    <select id="from-language" class="form-select">
                        <option value="en">English</option>
                        <option value="fr">French</option>
                        <option value="es">Spanish</option>
                        <option value="de">German</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="small text-muted">To:</label>
                    <select id="to-language" class="form-select">
                        <option value="fr">French</option>
                        <option value="en">English</option>
                        <option value="es">Spanish</option>
                        <option value="de">German</option>
                    </select>
                </div>
            </div>
            <button id="translate-button" class="btn btn-primary w-100 py-2 fw-bold">Translate</button>
            <div id="translation-results" class="border rounded p-3 mt-3 shadow-sm">
                <p id="translated-text" class="mb-0 text-dark italic"></p>
            </div>
        </div>
    </div>
</div>

<div class="counter-container">
    <div class="counter-item">
        <p class="h5 mb-2 fw-bold">Total Users</p>
        <div class="counter-circle">
            <span class="counter-number"><?= $num_users; ?></span>
        </div>
    </div>
    <div class="counter-item">
        <p class="h5 mb-2 fw-bold">Available Courses</p>
        <div class="counter-circle">
            <span class="counter-number"><?= $num_courses; ?></span>
        </div>
    </div>
</div>

<div id="courses" class="container">
    <div class="section-title">
        <h2 class="courses-title">Discover Courses</h2>
        <p class="text-center text-muted mb-5">Popular choices picked just for you</p>
    </div>

    <div class="row g-4">
        <?php foreach ($courses_data as $course): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 overflow-hidden">
                <a href="course.php?id=<?= $course['id']; ?>">
                    <img src="img/<?= $course['c_img']; ?>" class="course-img" alt="Course" onerror="this.src='https://via.placeholder.com/400x250?text=No+Image'">
                </a>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0"><?= $course['c_name']; ?></h5>
                        <span class="badge bg-success">$<?= $course['c_price']; ?></span>
                    </div>
                    <p class="card-text text-muted small"><?= substr($course['c_description'], 0, 100); ?>...</p>
                    <p class="small fw-bold text-dark"><i class="fas fa-user-tie me-2"></i><?= $course['c_teacher']; ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="btn-group">
                            <a href="deleteCourse.php?id=<?= $course['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this course?')">Delete</a>
                            <a href="editCourse.php?id=<?= $course['id']; ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                        </div>
                        <div class="text-warning small">
                            <i class="fas fa-star"></i> <?= $course['c_rating']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <a href="course-h.php" class="btn btn-dark btn-lg px-5 shadow">View All Courses <i class="fas fa-arrow-right ms-2"></i></a>
    </div>
</div>

<footer class="bg-white border-top py-5 mt-5">
    <div class="container">
        <div class="row g-4">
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
<script>
document.getElementById('translate-button').addEventListener('click', () => {
    const text = document.getElementById('text-to-translate').value.trim();
    const fromLang = document.getElementById('from-language').value;
    const toLang = document.getElementById('to-language').value;
    const resultBox = document.getElementById('translated-text');

    if(!text) { alert("Please enter text!"); return; }

    resultBox.textContent = "Translating...";
    
    const apiUrl = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=${fromLang}&tl=${toLang}&dt=t&q=${encodeURIComponent(text)}`;
    
    fetch(apiUrl)
        .then(res => res.json())
        .then(data => {
            resultBox.textContent = data[0].map(item => item[0]).join('');
        })
        .catch(err => {
            resultBox.textContent = "Error occurred. Please try again.";
        });
});
</script>
</body>
</html>