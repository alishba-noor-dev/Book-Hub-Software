<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = intval($_POST['book_id']);
    $rating = intval($_POST['rating']);
    $review_text = mysqli_real_escape_string($conn, $_POST['comment']);

    // Database mein review insert karne ki query
    $query = "INSERT INTO reviews (book_id, user_id, rating, review_text) VALUES ($book_id, $user_id, $rating, '$review_text')";
    
    if (mysqli_query($conn, $query)) {
        // Wapis usi book details page par bhej dein
        header("Location: book_details.php?id=" . $book_id);
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Agar user login nahi hai to login page par bhej dein
    header("Location: login.php");
}
?>