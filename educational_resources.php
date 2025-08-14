<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>educational resources</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">


</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>Educational Resources</h3>
   <p> <a href="home.php">home</a> / Educational Resources </p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/education_heading.png" alt="">
      </div>

</section>

<section class="sustainability-section">

   <h1 class="sustainability-title">Cooking Sustainably with FoodFusion</h1>
   <p class="sustainability-intro">
      Welcome to FoodFusion's Educational Resources, where we explore the exciting intersection of food, cooking, and sustainability. 
      Here, you’ll find downloadable guides, engaging infographics, and informative videos to help you embrace eco-friendly practices in your kitchen and beyond. 
      Learn how renewable energy and sustainable choices can revolutionize the way we cook, eat, and live.
   </p>
   <p class="sustainability-intro">
      Why Sustainable Cooking Matters
      At FoodFusion, we believe that small changes in the way we cook and eat can lead to a big impact on the planet. 
      Did you know that switching to energy-efficient cooking methods, reducing food waste, and incorporating renewable energy in food production can significantly lower your carbon footprint? 
      Let’s make every meal a step toward a greener future!
   </p>

   <div class="content-container">

      <div class="content-box">
         <img src="images/food_waste_climate_change.png" alt="Sustainable Cooking" class="content-image"><br>
         <h2 class="content-title">Cooking Sustainably with FoodFusion</h2><br>
         <p class="content-description">
            Welcome to FoodFusion's Educational Resources, where we explore the exciting intersection of food, cooking, and sustainability. 
            Here, you’ll find downloadable resources, infographics, and informative videos to help you embrace eco-friendly practices in your kitchen and beyond. 
            Learn how renewable energy and sustainable choices can revolutionize the way we cook, eat, and live.
         </p>
      </div>
   </div>
</section>


<section class="resource-section">
    <h2 class="resource-title">Downloadable Resources</h2>
    <div class="resource-grid">
        <div class="resource-card">
            <img src="images/sustainable_food_system.jpg" alt="sustainable food practices at home" class="resource-image">
            <h3 class="resource-heading">SUSTAINABLE FOOD PRACTICES AT HOME</h3>
            <a href="sustainable_cooking_files/sustainable_food_practices_at_home1.pdf" class="resource-btn" download>Download Resource</a>
            <a href="images/sustainable_food_system.jpg" class="resource-btn" download>Download Infographic</a>
        </div>
        <div class="resource-card">
            <img src="images/nourish_food_system.png" alt="a practice of sustainable home cooking" class="resource-image">
            <h3 class="resource-heading">A PRACTICE OF SUSTAINABLE HOME COOKING</h3>
            <a href="sustainable_cooking_files/sustainable_food_practices_at_home2.pdf" class="resource-btn" download>Download Resource</a>
            <a href="images/nourish_food_system.png" class="resource-btn" download>Download Infographic</a>
        </div>
        <div class="resource-card">
            <img src="images/reduce_food_waste.jpg" alt="sustainable culinary skills" class="resource-image">
            <h3 class="resource-heading">SUSTAINABLE CULINARY SKILLS</h3>
            <a href="sustainable_cooking_files/sustainable_food_practices_at_home3.pdf" class="resource-btn" download>Download Resource</a>
            <a href="images/reduce_food_waste.jpg" class="resource-btn" download>Download Infographic</a>
        </div>
        <div class="resource-card">
            <video class="resource-video" autoplay muted controls>
                <source src="videos/sustainable1.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <h3 class="resource-heading">NATURE AND CLIMATE</h3>
            <a href="videos/sustainable1.mp4" class="resource-btn" download>Download Video</a>
        </div>
        <div class="resource-card">
            <video class="resource-video" autoplay muted controls>
                <source src="videos/sustainable2.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <h3 class="resource-heading">CLEAN COOKING</h3>
            <a href="videos/sustainable2.mp4" class="resource-btn" download>Download Video</a>
        </div>
        <div class="resource-card">
            <video class="resource-video" autoplay muted controls>
                <source src="videos/sustainable3.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <h3 class="resource-heading">ZERO WASTE</h3>
            <a href="videos/sustainable3.mp4" class="resource-btn" download>Download Video</a>
        </div>
    </div>
</section>

  <?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>

</html>