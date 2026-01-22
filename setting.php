<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$selectUsers = $conn->prepare("SELECT * FROM users");
$selectUsers->execute();
$users_data = $selectUsers->fetchAll();

$selectCourses = $conn->prepare("SELECT * FROM courses");
$selectCourses->execute();
$courses_data = $selectCourses->fetchAll();

$num_users = count($users_data);
$num_courses = count($courses_data);
$num_admins = 0;
foreach ($users_data as $user) {
    if ($user['is_admin'] == 1) $num_admins++;
}

$isAdmin = false;
if (isset($_SESSION['is_admin']) && ($_SESSION['is_admin'] == 1 || $_SESSION['is_admin'] == 'true' || $_SESSION['is_admin'] == '1')) {
    $isAdmin = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Artina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .navbar-nav .nav-link { font-weight: bold; font-size: 1.1rem; transition: 0.3s; }
        .navbar-nav .nav-link:hover { transform: scale(1.1); color: #bbb !important; }
        body { background-color: #f5f5f5; padding-top: 100px; }
        .card-stats { border: none; border-radius: 12px; transition: 0.3s; }
        .table-container { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navRes">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navRes">
            <a class="navbar-brand me-4" href="home.php">
            </a>
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-white" href="home.php"><i class="fas fa-home me-1"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="about.php"><i class="fas fa-info-circle me-1"></i> About</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="course-h.php"><i class="fas fa-book me-1"></i> Course</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container mt-4">
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4">
            <div class="card card-stats bg-primary text-white p-3 shadow-sm">
                <h6 class="text-uppercase small fw-bold">Total Users</h6>
                <h2 class="mb-0 fw-bold"><?= $num_users ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats bg-success text-white p-3 shadow-sm">
                <h6 class="text-uppercase small fw-bold">Total Courses</h6>
                <h2 class="mb-0 fw-bold"><?= $num_courses ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats bg-warning text-dark p-3 shadow-sm">
                <h6 class="text-uppercase small fw-bold">Total Admins</h6>
                <h2 class="mb-0 fw-bold"><?= $num_admins ?></h2>
            </div>
        </div>
    </div>

    <?php if($isAdmin): ?>
        <div class="table-container shadow-sm">
            <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-users-cog me-2"></i>User Management</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users_data as $user): ?>
                            <tr>
                                <td class="ps-3"><?= $user['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="editUsers.php?id=<?= $user['id'] ?>" class="btn btn-outline-primary btn-sm px-3">Edit</a>
                                        <form method="post" action="deleteUsers.php">
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete user?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger shadow-sm text-center py-5 border-0 rounded-4">
            <i class="fas fa-shield-alt fa-3x mb-3"></i>
            <h4 class="fw-bold">Access Denied</h4>
            <p>Your account is not recognized as an Admin in the current session.</p>
            <a href="home.php" class="btn btn-danger mt-2 px-4">Return Home</a>
        </div>
    <?php endif; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>