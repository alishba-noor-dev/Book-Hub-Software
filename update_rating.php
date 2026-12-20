<?php
include 'db.php';
session_start();

// Header set kar rahe hain taake response JSON mein jaye (AJAX ke liye)
header('Content-Type: application/json');

if(isset($_SESSION['user_id']) && isset($_GET['book_id']) && isset($_GET['rating'])) {
    
    $u_id = $_SESSION['user_id'];
    $b_id = intval($_GET['book_id']);
    $rating = intval($_GET['rating']);

    // Rating 1 se 5 ke darmiyan honi chahiye
    if($rating < 1 || $rating > 5) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid rating value']);
        exit();
    }

    // Check karein ke book exist karti hai ya nahi
    $book_check = mysqli_query($conn, "SELECT id FROM books WHERE id = $b_id");
    if(mysqli_num_rows($book_check) == 0) {
        echo json_encode(['status' => 'error', 'message' => 'Book not found']);
        exit();
    }

    // REPLACE INTO ka use: Agar user ne pehle rating di hai toh update ho jayegi, warna new insert hogi
    $query = "REPLACE INTO reviews (book_id, user_id, rating, created_at) 
              VALUES ('$b_id', '$u_id', '$rating', NOW())";

    if(mysqli_query($conn, $query)) {
        // Naya average rating calculate karein (optional lekin professional hai)
        $avg_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(rating) as average FROM reviews WHERE book_id = $b_id"));
        $new_avg = round($avg_res['average'], 1);

        echo json_encode([
            'status' => 'success', 
            'message' => 'Thank you for rating!',
            'new_avg' => $new_avg
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Authentication required or missing data']);
}
?>