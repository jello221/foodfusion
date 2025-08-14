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
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>about us</h3>
   <p> <a href="home.php">home</a> / about </p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/about-img.jpg" alt="">
      </div>

      <div class="content">
         <h3>Discover the Heart of FoodFusion</h3>
         <p>At FoodFusion, we believe food is more than sustenance—it’s a universal language of love, culture, and creativity. Our mission is to inspire and empower home cooks, 
            food enthusiasts, and culinary creators to experiment, connect, and grow through the art of cooking.
         </p>
         <h3>We celebrate the joy of cooking by:</h3>
         <p>
         •	Bringing People Together: Food has the power to unite people across cultures, creating unforgettable shared experiences.<br>
         •	Promoting Creativity: Whether it's a twist on a classic dish or a new take on global cuisine, we encourage you to unleash your culinary imagination.<br>
         •	Nurturing Sustainability: We advocate for mindful cooking, waste reduction, and using fresh, local ingredients to create a better future.
         </p>
         <h3>Our Values</h3>
         <p>
         •	Inclusion: We believe everyone belongs in the kitchen, regardless of skill level or background.<br>
         •	Passion: Cooking is an act of love, and we bring this passion to everything we do.<br>
         •	Community: FoodFusion thrives on the stories, recipes, and experiences shared by our vibrant community.
         </p>

         <a href="contact.php" class="btn">contact us</a>
      </div>

   </div>

</section>

<section class="reviews">

   <h1 class="title">Meet the Team</h1>
   <p>
   Our team is made up of passionate food enthusiasts, professional chefs, and culinary educators who work tirelessly to curate a platform that inspires creativity and innovation. 
   From developing unique recipes to sharing expert tips, we’re here to support you on your culinary journey.
   </p>

   <div class="box-container">

      <div class="box">
         <img src="images/chef1.jpg" alt="">
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>John - The Visionary Chef</h3>
         <p>John is the heart and soul of FoodFusion. A former executive chef at a Michelin-starred restaurant, he left the fine dining world to pursue his dream of making cooking accessible to everyone. 
            John specializes in blending traditional flavors with modern techniques, creating recipes that are both nostalgic and innovative. 
            When he's not experimenting in the kitchen, you can find him mentoring young chefs or hosting community cooking workshops.</p>
      </div>

      <div class="box">
         <img src="images/chef2.jpg" alt="">
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Becca - The Flavor Explorer</h3>
         <p>Becca grew up traveling the world, immersing herself in diverse culinary traditions. From street food in Bangkok to fine dining in Paris, her palate knows no bounds. 
            Becca’s passion lies in creating recipes that celebrate global cuisines, introducing FoodFusion’s audience to exotic ingredients and unique flavor combinations. 
            She’s also a strong advocate for sustainable cooking and loves crafting dishes that are kind to the planet.</p>
      </div>

      <div class="box">
         <img src="images/chef3.jpg" alt="">
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Hubert - The Master Baker</h3>
         <p>Hubert is FoodFusion's resident baking expert. With over 20 years of experience as a pastry chef, he’s the mastermind behind the platform’s bread, cake, and dessert recipes. 
            Known for his precision and artistry, Hubert loves to demystify the science of baking, making it approachable for everyone. 
            His secret weapon? A passion for teaching and a knack for turning even the simplest ingredients into edible masterpieces.</p>
      </div>

      <div class="box">
         <img src="images/chef4.jpg" alt="">
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Elizabeth - The Culinary Educator</h3>
         <p>Elizabeth is a former culinary school instructor with a gift for breaking down complex techniques into simple, easy-to-follow steps. 
            She’s dedicated to empowering home cooks by teaching them the "why" behind every recipe. Whether it’s perfecting knife skills or mastering the art of a good roux, 
            Elizabeth’s tutorials are a favorite among beginners and seasoned cooks alike. Her warmth and encouragement make everyone feel like a pro in the kitchen.</p>
      </div>

      <div class="box">
         <img src="images/chef5.jpg" alt="">
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Skyler - The Food Scientist</h3>
         <p>Skyler combines a background in food science with a deep love for cooking. She’s all about innovation, crafting recipes that are not only delicious but also nutritionally balanced. 
            Skyler also leads FoodFusion’s exploration into plant-based and alternative diets, making sure there’s something for everyone. 
            When she’s not developing recipes, she’s sharing fascinating insights about the chemistry of cooking on the platform’s blog.</p>
      </div>

      <div class="box">
         <img src="images/chef6.jpg" alt="">
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Demir - The Grill Master</h3>
         <p>Hailing from a family of butchers and grill masters, Demir has barbecue in his blood. His expertise lies in grilling, smoking, and creating mouthwatering marinades. 
            Demir is known for turning simple backyard grills into culinary powerhouses, sharing techniques that bring out the best in meats, vegetables, and even desserts. 
            His infectious enthusiasm and step-by-step guides have made him a fan favorite among FoodFusion’s audience.</p>
      </div>

   </div>

</section>


<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>