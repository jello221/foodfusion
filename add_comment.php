<?php
// Assuming you have a database connection file
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment'])) {
    $comment = $_POST['comment'];
    $recipe_id = $_POST['recipe_id']; // Assuming you pass recipe_id in the form

    // Insert comment into database
    $sql = "INSERT INTO comments (recipe_id, comment) VALUES ('$recipe_id', '$comment')";
    if (mysqli_query($conn, $sql)) {
        echo "Comment posted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
