<?php 
session_start();
include_once('config.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

try {
    $sql = "SELECT * FROM courses WHERE id = :id";
    $selectCourse = $conn->prepare($sql);
    $selectCourse->bindParam(':id', $id, PDO::PARAM_INT);
    $selectCourse->execute();
    $courseData = $selectCourse->fetch();

    if (!$courseData) {
        die("Course not found!");
    }
} catch (PDOException $e) {
    die('Query failed: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Artina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .bg-darkgrey { background-color: #333333 !important; }
        .navbar-nav .nav-link { transition: transform 0.2s; margin-right: 15px; }
        .navbar-nav .nav-link:hover { border-bottom: 3px solid #007bff; }
        body { background-color: #f8f9fa; padding-top: 100px; }
        .form-card { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 30px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-darkgrey fixed-top text-white">
    <div class="container-fluid">
        <a class="navbar-brand mt-2 mt-lg-0" href="#">
            <img src="img/logo.png" height="25" alt="Logo" onerror="this.src='https://via.placeholder.com/25'">
        </a>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold" href="home.php"><i class="fas fa-home me-1"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold" href="about.php"><i class="fas fa-info-circle me-1"></i> About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold" href="course-h.php"><i class="fas fa-book me-1"></i> Course</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="form-card">
                <h2 class="text-center mb-4 fw-bold">Edit Course Details</h2>
                <form action="updateCourse.php" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="id" value="<?php echo $courseData['id']; ?>">
                    <input type="hidden" name="old_img" value="<?php echo $courseData['c_img']; ?>">

                    <div class="text-center mb-3">
                        <p class="small text-muted mb-1">Current Image</p>
                        <img src="img/<?php echo $courseData['c_img']; ?>" class="rounded shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Change Image</label>
                        <input type="file" class="form-control" name="c_img">
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="c_name" id="c_name" placeholder="Name" value="<?php echo htmlspecialchars($courseData['c_name']); ?>" required>
                        <label for="c_name">Course Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <textarea class="form-control" name="c_description" id="c_desc" style="height: 100px" required><?php echo htmlspecialchars($courseData['c_description']); ?></textarea>
                        <label for="c_desc">Description</label>
                    </div>

                    <div class="row g-2">
                        <div class="col">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="c_price" value="<?php echo $courseData['c_price']; ?>" required>
                                <label>Price ($)</label>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-floating mb-3">
                                <input type="number" step="0.1" class="form-control" name="c_rating" value="<?php echo $courseData['c_rating']; ?>" required>
                                <label>Rating</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="c_teacher" value="<?php echo htmlspecialchars($courseData['c_teacher']); ?>" required>
                        <label>Teacher</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="text" class="form-control" name="c_cat" value="<?php echo htmlspecialchars($courseData['c_cat']); ?>" required>
                        <label>Category</label>
                    </div>

                    <button class="btn btn-primary w-100 btn-lg fw-bold" type="submit" name="submit1">Update Course</button>
                    <a href="coursesView.php" class="btn btn-link w-100 text-muted mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>