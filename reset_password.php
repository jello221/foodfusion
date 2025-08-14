<?php
include 'config.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

if (isset($_POST['update_password'])) {
    $current_password = mysqli_real_escape_string($conn, md5($_POST['current_password']));
    $new_password = mysqli_real_escape_string($conn, md5($_POST['new_password']));
    $confirm_password = mysqli_real_escape_string($conn, md5($_POST['confirm_password']));
    $user_id = $_SESSION['user_id'];

    // Fetch the current password from the database
    $query = "SELECT * FROM `users` WHERE id = '$user_id'";
    $select_user = mysqli_query($conn, $query) or die('Query failed');

    if (mysqli_num_rows($select_user) > 0) {
        $user = mysqli_fetch_assoc($select_user);

        if ($user['password'] === $current_password) {
            if ($new_password === $confirm_password) {
                // Update the password
                $conn->query("UPDATE `users` SET `password` = '$new_password' WHERE id = '$user_id'");
                $message[] = 'Password updated successfully!';
            } else {
                $message[] = 'New passwords do not match!';
            }
        } else {
            $message[] = 'Current password is incorrect!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
        <div class="message">
            <span>' . $message . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>
<div class="form-container">
    <form action="" method="post">
        <h3>Reset Password</h3>
        <input type="password" name="current_password" placeholder="Enter current password" required class="box">
        <input type="password" name="new_password" placeholder="Enter new password" required class="box">
        <input type="password" name="confirm_password" placeholder="Confirm new password" required class="box">
        <input type="submit" name="update_password" value="Update Password" class="btn">
        <p><a href="home.php">Go back</a></p>
    </form>
</div>
</body>
</html>
