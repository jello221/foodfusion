<?php
session_start();
if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

   // Check if the user already exists
   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $message[] = 'User already exists!';
   }else{
      if($pass != $cpass){
         $message[] = 'Confirm password does not match!';
      }else{
         // Insert the new user with a default user type (e.g., "user")
         $insert_query = "INSERT INTO `users`(name, email, password) VALUES('$name', '$email', '$cpass')";
         $insert_result = mysqli_query($conn, $insert_query);
         
         if ($insert_result) {
             $message[] = 'Registered successfully!';
         } else {
             $message[] = 'Error in registration, please try again.';
         }
      }
   }
}
?>

<?php
// Display messages (success or error)
if(!empty($message)){
   foreach($message as $msg){
      echo "<p>$msg</p>";
   }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">


</head>
<body>
   
<?php include 'header.php'; ?>

<section class="home">

   <div class="content">
      <h3>Unleash Your Inner Chef.</h3>
      <p>At FoodFusion, we believe that cooking is more than just preparing meals. It's an art, a passion, and a way to connect with loved ones. Our mission is to inspire culinary creativity and bring the joy of home cooking to your kitchen. Whether you’re a seasoned chef or a kitchen newbie, FoodFusion is here to guide you on a delicious journey of exploration and discovery.</p>
      <button class="btn" onclick="openPopup('register-popup')">Join Us</button>
   </div>
</section>

<section>
     <!-- Registration Pop-Up -->
     <div id="register-popup" class="popup-container">
        <div class="popup">
            <h3>Register Now</h3>
            <form action="register.php" method="post">
                <input type="text" name="name" placeholder="Enter your first and last name" required class="box">
                <input type="email" name="email" placeholder="Enter your email" required class="box">
                <input type="password" name="password" placeholder="Enter your password" required class="box">
                <input type="password" name="cpassword" placeholder="Confirm your password" required class="box">
                <input type="submit" name="submit" value="Register" class="btn">
                <p>
                    Already a user? 
                    <a href="#" class="link" onclick="toggleLogin()">Login here</a>
                </p>
                <button type="button" class="close-btn" onclick="closePopup('register-popup')">Close</button>
            </form>

            <!-- Embedded Login Form -->
            <div id="login-section" class="hidden">
                <h3>Login Now</h3>
                <form action="login.php" method="post">
                    <input type="email" name="email" placeholder="Enter your email" required class="box">
                    <input type="password" name="password" placeholder="Enter your password" required class="box">
                    <input type="submit" name="submit" value="Login" class="btn">
                    <p>
                        Not a member? 
                        <a href="#" class="link" onclick="toggleRegister()">Register here</a>
                    </p>
                    <p> 
                        Reset Password?
                        <a href="reset_password.php" class="link">Reset</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

    <!-- Featured Recipes Section -->
    <section class="featured-recipes">
        <h2>Featured Recipes</h2>
        <div class="recipe-grid">
            <div class="recipe-card">
                <img src="images/shorshe_ilish_featured.jpg" alt="shorshe ilish">
                <h3>Shorshe Ilish</h3>
                <p>Bangladeshi | Hard | Carnivore</p>
                <button onclick="showRecipe('shorshe_ilish.png')">View Recipe</button>
            </div>
            <div class="recipe-card">
                <img src="images/paella_valenciana_featured1.jpg" alt="paella valenciana">
                <h3>Paella Valenciana</h3>
                <p>Spanish | Hard | Carnivore</p>
                <button onclick="showRecipe('paella_valenciana.png')">View Recipe</button>
            </div>
            <div class="recipe-card">
                <img src="images/fasolada_featured.jpg" alt="fasolada">
                <h3>Fasolada</h3>
                <p>Greek | Medium | Vegan</p>
                <button onclick="showRecipe('fasolada.png')">View Recipe</button>
            </div>
        </div>
    </section>

    <!-- Recipe Display Section -->
<section id="recipe-display" style="display: none; text-align: center; margin: 20px 0;">
    <h2>Recipe</h2><br>
    <img id="recipe-image" src="" alt="Recipe Image" style="max-width: 80%; border-radius: 8px;" />
</section>

<!-- Slideshow Section -->
<section class="slideshow-header">
<h1>Events</h1>
</section>
<section class="slideshow-container">
        <div class="slide fade">
            <img src="images/event1.png" alt="event1">
        </div>
        <div class="slide fade">
            <img src="images/event3.png" alt="event3">
        </div>
        <div class="slide fade">
            <img src="images/event4.png" alt="event4">
        </div>
        <div class="slide fade">
            <img src="images/event2.png" alt="event2">
        </div>
        <div class="slide fade">
            <img src="images/event5.png" alt="event5">
        </div>

        <!-- Navigation Arrows -->
        <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
        <a class="next" onclick="changeSlide(1)">&#10095;</a>
    </section>

<section class="home-contact">

   <div class="content">
      <h3>have any questions?</h3>
      <a href="contact.php" class="white-btn">contact us</a>
   </div>

</section>


<?php include 'footer.php'; ?>


<!-- Cookie Notification -->
<div id="cookie-notification" class="cookie-popup">
        <p>We use cookies to enhance your experience. By continuing to browse, you agree to our <a href="cookie.php">cookie policy</a>.</p>
        <button id="accept-cookies">Accept</button>
    </div>

<!-- custom js file link  -->
<script src="js/script.js"></script>

    </body>

</html>