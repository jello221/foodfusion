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
   <title>recipes</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">


</head>
<body>
   
<?php include 'header.php'; ?>

<section class="recipes">

   <div class="content">
      <h1>Discover the World of Flavors</h1>
      <p>Dive into our curated collection of recipes featuring dishes from every corner of the globe. From comforting classics to adventurous fusion creations, there’s something to tantalize every taste bud. Explore recipes tailored to your dietary preferences, cooking skill level, or the cuisine you love most.</p>
      <a href="about.php" class="white-btn">discover more</a>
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

<!-- Recipe Categories -->
<section class="categories">
    <h2>Browse Recipes</h2>
    <div class="category-container">
        <div class="category">
            <h3>Carnivore</h3>
            <ul>
            <li><button onclick="showRecipe('osso_buco.png')">Italy: Osso Buco – Braised veal shank with vegetables |Hard|</button></li>
            <li><button onclick="showRecipe('paella_valenciana.png')">Spain: Paella Valenciana – Rice dish with chicken and rabbit |Medium|</button></li>
            <li><button onclick="showRecipe('sauerbraten.png')">Germany: Sauerbraten – Marinated pot roast |Hard|</button></li>
            <li><button onclick="showRecipe('souvlaki.png')">Greece: Souvlaki – Grilled meat skewers |Medium|</button></li>
            <li><button onclick="showRecipe('shorshe_ilish.png')">Bangladesh: Shorshe Ilish – Hilsha Fish Cooked In Mustard Oil |Hard|</button></li>
            </ul>
        </div>
        <div class="category">
            <h3>Vegetarian</h3>
            <ul>
                <li><button onclick="showRecipe('risotto.png')">Italy: Risotto – Creamy rice cooked in broth with vegetables |Easy|</button></li>
                <li><button onclick="showRecipe('ratatouille.png')">France: Ratatouille – Stewed vegetables like zucchini and eggplant |Medium|</button></li>
                <li><button onclick="showRecipe('spanakopita.png')">Greece: Spanakopita – Spinach and feta cheese pie |Medium|</button></li>
                <li><button onclick="showRecipe('shakshuka.png')">North Africa: Shakshuka – Eggs Poached In Tomato Sauce |Easy|</button></li>
            </ul>
        </div>
        <div class="category">
            <h3>Vegan</h3>
            <ul>
                <li><button onclick="showRecipe('gazpacho.png')">Spain: Gazpacho – Cold tomato-based soup |Easy|</button></li>
                <li><button onclick="showRecipe('fasolada.png')">Greece: Fasolada – Bean soup with olive oil and vegetables |Medium|</button></li>
                <li><button onclick="showRecipe('panzanella.png')">Italy: Panzanella – Tuscan bread salad with tomatoes and basil |Easy|</button></li>
            </ul>
        </div>
    </div>
</section>

<!-- Recipe Display Section -->
<section id="recipe-display" style="display: none; text-align: center; margin: 20px 0;">
    <h2>Recipe</h2><br>
    <img id="recipe-image" src="" alt="Recipe Image" style="max-width: 80%; border-radius: 8px;" />
</section>


<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>


</html>