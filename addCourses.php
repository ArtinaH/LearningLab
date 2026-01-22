<?php 
include_once('config.php');

if(isset($_POST['submit']))
{
    $c_img = "default.png"; 

    if(isset($_FILES['c_img']) && $_FILES['c_img']['error'] == 0) {
        $c_img = $_FILES['c_img']['name']; 
        $temp_name = $_FILES['c_img']['tmp_name'];
        $folder = "img/" . $c_img;
        move_uploaded_file($temp_name, $folder);
    }

    $c_name = $_POST['c_name'];
    $c_description = $_POST['c_description'];
    $c_price = $_POST['c_price'];
    $c_teacher = $_POST['c_teacher'];
    $c_rating = $_POST['c_rating'];
    $c_cat = $_POST['c_cat'];
    $sql = "INSERT INTO courses(c_img, c_name, c_description, c_price, c_teacher, c_rating, c_cat) 
            VALUES (:c_img, :c_name, :c_description, :c_price, :c_teacher, :c_rating, :c_cat)";

    $insertCourse = $conn->prepare($sql);

    $insertCourse->bindParam(':c_img', $c_img);
    $insertCourse->bindParam(':c_name', $c_name);
    $insertCourse->bindParam(':c_description', $c_description);
    $insertCourse->bindParam(':c_price', $c_price);
    $insertCourse->bindParam(':c_teacher', $c_teacher);
    $insertCourse->bindParam(':c_rating', $c_rating);
    $insertCourse->bindParam(':c_cat', $c_cat);

    if ($insertCourse->execute()) {
        header('Location: coursesView.php');
        exit;
    }
}
?>