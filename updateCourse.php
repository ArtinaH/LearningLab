<?php
include_once('config.php');

if(isset($_POST['submit1']))
{
    $id = $_POST['id'];
    $c_name = $_POST['c_name'];
    $c_description = $_POST['c_description'];
    $c_price = $_POST['c_price'];
    $c_teacher = $_POST['c_teacher'];
    $c_rating = $_POST['c_rating'];
    $c_cat = $_POST['c_cat'];
    
    $old_img = $_POST['old_img'];
    $new_img = $_FILES['c_img']['name'];

    if(!empty($new_img)) {
        $update_filename = $new_img;
        move_uploaded_file($_FILES['c_img']['tmp_name'], "img/".$new_img);
    } else {
        $update_filename = $old_img;
    }

    try {
        $sql = "UPDATE courses SET 
                c_img = :c_img, 
                c_name = :c_name, 
                c_description = :c_description, 
                c_price = :c_price, 
                c_teacher = :c_teacher, 
                c_rating = :c_rating, 
                c_cat = :c_cat 
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        
        $stmt->execute([
            ':c_img' => $update_filename,
            ':c_name' => $c_name,
            ':c_description' => $c_description,
            ':c_price' => $c_price,
            ':c_teacher' => $c_teacher,
            ':c_rating' => $c_rating,
            ':c_cat' => $c_cat,
            ':id' => $id
        ]);

        header("Location: course-h.php?status=updated");
        exit;
        
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>