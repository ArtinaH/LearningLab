<?php 
session_start();
include_once('config.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id=:id";
$selectUser = $conn->prepare($sql);
$selectUser->bindParam(':id', $id);
$selectUser->execute();
$user_data = $selectUser->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Artina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .navbar-nav .nav-link { font-weight: bold; font-size: 1.1rem; transition: 0.3s; }
        .navbar-nav .nav-link:hover { transform: scale(1.1); color: #bbb !important; }
        body { background-color: #f5f5f5; padding-top: 100px; }
        .form-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 40px; }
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
                <img src="img/logo.png" height="30" alt="Logo" onerror="this.src='https://via.placeholder.com/30'">
            </a>
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-white" href="home.php"><i class="fas fa-home me-1"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="about.php"><i class="fas fa-info-circle me-1"></i> About</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="course-h.php"><i class="fas fa-book me-1"></i> Course</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="form-card">
                <h2 class="text-center fw-bold mb-4">Edit User Details</h2>
                <form action="updateUsers.php" method="post">
                    
                    <input type="hidden" name="id" value="<?php echo $user_data['id'] ?>">

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name" 
                        value="<?php echo htmlspecialchars($user_data['name']) ?>" required>
                        <label for="name">Full Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="username" id="username" placeholder="Username" 
                        value="<?php echo htmlspecialchars($user_data['username']) ?>" required>
                        <label for="username">Username</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email" 
                        value="<?php echo htmlspecialchars($user_data['email']) ?>" required>
                        <label for="email">Email address</label>
                    </div>

                    <button class="btn btn-dark btn-lg w-100 fw-bold py-3" type="submit" name="submit">Update User</button>
                    <a href="home.php" class="btn btn-link w-100 text-muted mt-2 text-decoration-none">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>