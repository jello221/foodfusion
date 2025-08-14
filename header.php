<?php

// Check if session variables are set
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Guest";
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : "Not logged in";

if (isset($message)) {
    // Check if $message is an array
    if (is_array($message)) {
        foreach ($message as $msg) {
            echo '
            <div class="message">
                <span>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
            </div>
            ';
        }
    } else {
        // If $message is a string, display it directly
        echo '
        <div class="message">
            <span>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

<header class="header">
   <div class="header-1">
      <div class="flex">
         <div class="share">
            <a href="https://www.facebook.com/" class="fab fa-facebook-f"></a>
            <a href="https://x.com/" class="fab fa-twitter"></a>
            <a href="https://www.instagram.com/" class="fab fa-instagram"></a>
            <a href="https://www.linkedin.com/" class="fab fa-linkedin"></a>
         </div>
         <p> new <a href="login.php">login</a> | <a href="register.php">register</a> </p>
         <p><a href="reset_password.php">Reset</a></p>
      </div>
   </div>

   <div class="header-2">
      <div class="flex">
         <a href="home.php" class="logo">FoodFusion</a>

         <nav class="navbar">
            <a href="home.php">home</a>
            <a href="recipes.php">recipes</a>
            <a href="community.php">community</a>
            <a href="about.php">about</a>           
            <a href="contact.php">contact</a>            
            <a href="culinary_resources.php">culinary resources</a>
            <a href="educational_resources.php">educational resources</a>
         </nav>

         <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="user-btn" class="fas fa-user"></div>
         </div>

         <div class="user-box">
            <p>username: <span><?php echo $user_name; ?></span></p>
            <p>email: <span><?php echo $user_email; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
         </div>
      </div>
   </div>
</header>
