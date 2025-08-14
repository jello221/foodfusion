<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = ''; // Initialize message
$delete_message = ''; // Initialize delete message
$comment_success = false; // Initialize comment success

// Handle the recipe submission form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_recipe']) && isset($_SESSION['user_id'])) {
    $recipe_title = mysqli_real_escape_string($conn, $_POST['recipe_title']);
    $recipe_description = mysqli_real_escape_string($conn, $_POST['recipe_description']);
    $user_id = $_SESSION['user_id'];

    // Handle image upload
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["recipe_photo"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
        if (move_uploaded_file($_FILES["recipe_photo"]["tmp_name"], $target_file)) {
            // Use prepared statement to insert data
            $sql = "INSERT INTO recipes (user_id, title, description, photo_path) VALUES (?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "isss", $user_id, $recipe_title, $recipe_description, $target_file);
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Recipe posted successfully!";
                } else {
                    $message = "Error: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            $message = "Sorry, there was an error uploading your file.";
        }
    } else {
        $message = "Sorry, only JPG, JPEG, PNG, and GIF files are allowed.";
    }
}

// Handle comment submission
$comment_success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment'])) {
    $recipe_id = intval($_POST['recipe_id']);
    $comment_text = mysqli_real_escape_string($conn, $_POST['comment_text']);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO comments (recipe_id, user_id, comment_text) VALUES (?, ?, ?)";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "iis", $recipe_id, $user_id, $comment_text);
        if (mysqli_stmt_execute($stmt)) {
            $comment_success = true;
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle recipe deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_recipe'])) {
    $recipe_id = filter_var($_POST['recipe_id'], FILTER_SANITIZE_NUMBER_INT);
    $delete_message = ''; // Initialize the delete message

    if ($conn) { // Ensure the connection is valid
        $sql = "DELETE FROM recipes WHERE recipe_id = ? AND user_id = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $recipe_id, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    $delete_message = "Recipe deleted successfully!";
                } else {
                    $delete_message = "No recipe found or unauthorized action.";
                }
            } else {
                $delete_message = "Failed to delete the recipe. Please try again.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $delete_message = "Database error. Could not prepare statement.";
        }
    } else {
        $delete_message = "Database connection failed.";
    }
}
?>

<!-- Use data attribute to pass the message -->
<div id="delete-message" data-message="<?php echo addslashes($delete_message); ?>" style="display: none;"></div>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="heading">
   <h3>Community Cookbook</h3>
   <p>Join hands (and hearts!) with fellow food lovers. Share your favorite recipes, cooking tips, and stories, and help grow our collaborative FoodFusion cookbook.<br><a href="home.php">home</a> / community </p>
</div>

<!-- Recipe Submission Form -->
<div class="form-container">
  <form id="recipeForm" action="community.php" method="POST" enctype="multipart/form-data">
    <label for="recipe-title">Recipe Title</label>
    <input type="text" id="recipe-title" name="recipe_title" required class="box">

    <label for="recipe-description">Description</label>
    <textarea id="recipe-description" name="recipe_description" required class="box"></textarea>

    <label for="recipe-photo">Upload Photo</label>
    <input type="file" id="recipe-photo" name="recipe_photo" accept="image/*" class="btn">

    <button type="submit" name="submit_recipe" class="btn">Post Recipe</button>
  </form>
</div>

<div id="delete-message" class="message" style="display: none;"></div>

<!-- Recipes List -->
<?php
$sql = "SELECT recipes.*, users.name FROM recipes INNER JOIN users ON recipes.user_id = users.id ORDER BY recipes.created_at DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='recipe-post'>";
        echo "<h3>" . $row['title'] . "</h3>";
        echo "<p><strong>Posted by:</strong> " . $row['name'] . "</p>";
        echo "<p>" . $row['description'] . "</p>";

        echo "<div class='image-container'>";
        echo "<img src='" . $row['photo_path'] . "' alt='Recipe Photo'>";
        echo "</div>";

        if ($user_id == $row['user_id']) {
            echo "<form action='community.php' method='POST' class='delete-form'>";
            echo "<input type='hidden' name='recipe_id' value='" . $row['recipe_id'] . "'>";
            echo "<button type='submit' name='delete_recipe' class='delete-btn'>Delete Post</button>";
            echo "</form>";
        }

        echo "<div class='comments-section'>";
        echo "<h4>Comments:</h4>";

        $recipe_id = $row['recipe_id'];
        $comment_sql = "SELECT comments.*, users.name FROM comments INNER JOIN users ON comments.user_id = users.id WHERE comments.recipe_id = $recipe_id ORDER BY comments.created_at ASC";
        $comment_result = mysqli_query($conn, $comment_sql);

        if (mysqli_num_rows($comment_result) > 0) {
            while ($comment_row = mysqli_fetch_assoc($comment_result)) {
                echo "<div class='comment'>";
                echo "<p><strong>" . $comment_row['name'] . ":</strong> " . $comment_row['comment_text'] . "</p>";
                echo "<p class='timestamp'>" . $comment_row['created_at'] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No comments yet. Be the first to comment!</p>";
        }

        echo "<form action='community.php' method='POST' class='comment-form'>";
        echo "<input type='hidden' name='recipe_id' value='" . $row['recipe_id'] . "'>";
        echo "<textarea name='comment_text' placeholder='Write a comment...' required></textarea>";
        echo "<button type='submit' name='submit_comment' class='btn'>Post Comment</button>";
        echo "</form>";

        echo "</div>"; // End of comments-section
        echo "</div>"; // End of recipe-post
    }
} else {
    echo "No recipes found.";
}
?>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
