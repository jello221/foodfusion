<?php
include 'config.php';

header('Content-Type: application/json'); // Ensure response is JSON
ob_clean(); // Clear any unexpected output

session_start();

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if (!$conn) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

if (isset($_POST['recipe_id'])) {
    $recipe_id = intval($_POST['recipe_id']);
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM recipes WHERE recipe_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $recipe_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $photo_path = $row['photo_path'];

        if (is_file($photo_path)) {
            unlink($photo_path);
        }

        $sql = "DELETE FROM recipes WHERE recipe_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $recipe_id);

        if ($stmt->execute()) {
            http_response_code(200); // Success
            echo json_encode(['success' => true, 'message' => 'Recipe deleted successfully']);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode(['success' => false, 'message' => 'Error deleting recipe']);
        }
    } else {
        http_response_code(404); // Not Found
        echo json_encode(['success' => false, 'message' => 'Recipe not found or unauthorized']);
    }
    $stmt->close();
} else {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Recipe ID not provided']);
}
?>
