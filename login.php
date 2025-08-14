<?php

include 'config.php';
session_start();

if (isset($_POST['submit'])) {

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));

   // Fetch user details from the database
   $query = "SELECT * FROM `users` WHERE email = '$email'";
   $select_user = mysqli_query($conn, $query) or die('Query failed');

   if (mysqli_num_rows($select_user) > 0) {
      $user = mysqli_fetch_assoc($select_user);

      // Check if the user is locked out
      if (!is_null($user['lockout_time']) && strtotime($user['lockout_time']) > time()) {
         $lockout_remaining = (strtotime($user['lockout_time']) - time()) / 60; // Calculate remaining lockout time in minutes
         $message[] = 'Account locked. Try again in ' . ceil($lockout_remaining) . ' minutes.';
      } else {
         // Reset lockout if time has passed
         $conn->query("UPDATE `users` SET `failed_attempts` = 0, `lockout_time` = NULL WHERE email = '$email'");

         // Verify password
         if ($user['password'] === $pass) {
            // Login successful
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_id'] = $user['id'];

            header('location:home.php');
         } else {
            // Increment failed attempts
            $failed_attempts = $user['failed_attempts'] + 1;

            if ($failed_attempts >= 3) {
               // Lockout the user for 15 minutes
               $lockout_time = date('Y-m-d H:i:s', strtotime('+15 minutes'));
               $conn->query("UPDATE `users` SET `failed_attempts` = $failed_attempts, `lockout_time` = '$lockout_time' WHERE email = '$email'");
               $message[] = 'Account locked due to too many failed login attempts. Try again in 15 minutes.';
            } else {
               // Update failed attempts
               $conn->query("UPDATE `users` SET `failed_attempts` = $failed_attempts WHERE email = '$email'");
               $message[] = 'Incorrect email or password! Attempts remaining: ' . (3 - $failed_attempts);
            }
         }
      }
   } else {
      $message[] = 'User not found!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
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
      <h3>Login Now</h3>
      <input type="email" name="email" placeholder="Enter your email" required class="box">
      <input type="password" name="password" placeholder="Enter your password" required class="box">
      <input type="submit" name="submit" value="Login Now" class="btn">
      <p>Don't have an account? <a href="register.php">Register now</a></p>
      <p>Wish to reset your password?<a href="reset_password.php" class="link">Reset Password</a></p>
      <p><a href="home.php">Go back</a></p>
   </form>
</div>

</body>
</html>
