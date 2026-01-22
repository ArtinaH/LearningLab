<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

try {
    $sql = "SELECT * FROM users WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $user = $stmt->fetch();

    if (!$user) {
        die("User not found.");
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    try {
        $sql = "UPDATE users SET name = :name, username = :username, email = :email WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':username' => $username,
            ':email' => $email,
            ':id' => $id
        ]);

        header('Location: profile.php?success=1');
        exit;
    } catch (PDOException $e) {
        $error_msg = "Update failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Artina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .navbar-nav .nav-link { font-weight: bold; font-size: 1.1rem; transition: 0.3s; }
        .navbar-nav .nav-link:hover { transform: scale(1.1); color: #bbb !important; }
        body { background-color: #f5f5f5; padding-top: 100px; }
        .profile-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 40px; }
        .btn-dark { background-color: #212529; border: none; transition: 0.3s; }
        .btn-dark:hover { background-color: #333; transform: translateY(-2px); }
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
            <div class="dropdown">
                <a class="btn btn-outline-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i> My Account
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<main class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="profile-card">
                <h2 class="text-center fw-bold mb-4">Edit Profile</h2>

                <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success border-0 shadow-sm text-center mb-4">
                        <i class="fas fa-check-circle me-2"></i> Profile updated successfully!
                    </div>
                <?php endif; ?>

                <form action="" method="post">
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="name" placeholder="Name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        <label for="name">Full Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control" id="username" placeholder="Username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        <label for="username">Username</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="email" name="email" class="form-control" id="email" placeholder="Email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        <label for="email">Email address</label>
                    </div>

                    <button type="submit" name="submit" class="btn btn-dark btn-lg w-100 fw-bold py-3">
                        Save Changes
                    </button>
                    
                    <a href="home.php" class="btn btn-link w-100 text-decoration-none text-muted mt-2">Back to Dashboard</a>
                </form>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 