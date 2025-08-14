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
   <title>culinary resources</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">


</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>Culinary Resources</h3>
   <p> <a href="home.php">home</a> / Culinary Resources </p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/culinary_resource-heading.jpg" alt="">
      </div>

</section>

<section class="reviews">

   <h1 class="title">Elevate Your Cooking Skills with FoodFusionn</h1>
   <p>
   Welcome to FoodFusion's Culinary Resources! Whether you’re a beginner or a seasoned chef, we’ve got something for everyone. 
   Dive into our curated collection of downloadable recipe cards and step-by-step cooking videos that bring out the best in your kitchen skills.
   At FoodFusion, we’re passionate about making cooking easy, fun, and accessible. Let’s transform ordinary ingredients into extraordinary meals!
   </p>
   
</section>

  <section class="featured-recipes">
  <h2>Downloadable Resources</h2>
        <div class="recipe-grid">
            <div class="recipe-card">
                <img src="upload_from_here/shorshe_ilish_upload.jpg" alt="shorshe ilish">
                <h3>Shorshe Ilish</h3>
                <p>Bangladeshi | Hard | Carnivore</p>
                <a href="images/shorshe_ilish.png" class="btn" download>Download Recipe</a>
                <a href="videos/shorshe_ilish_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/paella_upload.jpg" alt="paella valenciana">
                <h3>Paella Valenciana</h3>
                <p>Spanish | Hard | Carnivore</p>
                <a href="images/paella_valenciana.png" class="btn" download>Download Recipe</a>
                <a href="videos/paella_velencia_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/fasolada_upload.jpg" alt="fasolada">
                <h3>Fasolada</h3>
                <p>Greek | Medium | Vegan</p>
                <a href="images/fasolada.png" class="btn" download>Download Recipe</a>
                <a href="videos/fasolada_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/gazpacho_upload.webp" alt="gazpacho">
                <h3>Gazpacho</h3>
                <p>Spanish | Easy | Vegan</p>
                <a href="images/gazpacho.png" class="btn" download>Download Recipe</a>
                <a href="videos/gazpacho_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/osso_buco_upload.jpeg" alt="osso buco">
                <h3>Osso Buco</h3>
                <p>Italian | Hard | Carnivore</p>
                <a href="images/osso_buco.png" class="btn" download>Download Recipe</a>
                <a href="videos/osso_buco_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/panzanella_upload.jpeg" alt="panzanella">
                <h3>Panzanella</h3>
                <p>Italian | Easy | Vegan</p>
                <a href="images/panzanella.png" class="btn" download>Download Recipe</a>
                <a href="videos/panzanella_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/ratatouille_upload.jpeg" alt="ratatouille">
                <h3>Ratatouille</h3>
                <p>French | Medium | Vegetarian</p>
                <a href="images/ratatouille.png" class="btn" download>Download Recipe</a>
                <a href="videos/ratatouille_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/mushroom_risotto_upload.jpeg" alt="risotto">
                <h3>Mushroom Risotto</h3>
                <p>Italian | Easy | Vegetarian</p>
                <a href="images/risotto.png" class="btn" download>Download Recipe</a>
                <a href="videos/mushroom_risotto_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/sauerbraten_upload.jpeg" alt="sauerbraten">
                <h3>Sauerbraten</h3>
                <p>German | Hard | Carnivore</p>
                <a href="images/sauerbraten.png" class="btn" download>Download Recipe</a>
                <a href="videos/sauerbraten_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/shakshuka_upload.jpeg" alt="shakshuka">
                <h3>Shakshuka</h3>
                <p>North African | Vegetarian | Easy</p>
                <a href="images/shakshuka.png" class="btn" download>Download Recipe</a>
                <a href="videos/shakshuka_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/souvlaki_upload.jpeg" alt="souvlaki">
                <h3>Souvlaki</h3>
                <p>Greek | Medium | Carnivore</p>
                <a href="images/souvlaki.png" class="btn" download>Download Recipe</a>
                <a href="videos/souvlaki_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
            <div class="recipe-card">
                <img src="upload_from_here/spanakopita_upload.jpeg" alt="spanakopita">
                <h3>Spanakopita</h3>
                <p>Greek | Medium | Vegetarian</p>
                <a href="images/spanakopita.png" class="btn" download>Download Recipe</a>
                <a href="videos/spanakopita_how_to_cook.mp4" class="btn" download>Download Cooking Video</a>
            </div>
        </div>
    </section>

  <?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>

</html>

