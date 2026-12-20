<?php
session_start();
include 'db.php';

// Agar user login nahi hai toh login page par bhejein
if(!isset($_SESSION['user_id'])) { 
    if(isset($_GET['ajax'])) {
        echo json_encode(['status' => 'error', 'message' => 'Please login first']);
        exit();
    }
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];

// Check karein ke book_id mil rahi hai ya nahi
if(!isset($_GET['book_id'])) {
    header("Location: index.php");
    exit();
}

$book_id = intval($_GET['book_id']);

// Check karein ki kya ye book pehle se wishlist mein hai
$check = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id = '$user_id' AND book_id = '$book_id'");

if(mysqli_num_rows($check) > 0) {
    // Agar pehle se hai, toh remove (Delete) karein
    $query = "DELETE FROM wishlist WHERE user_id = '$user_id' AND book_id = '$book_id'";
    $action = "removed";
} else {
    // Agar nahi hai, toh add (Insert) karein
    $query = "INSERT INTO wishlist (user_id, book_id) VALUES ('$user_id', '$book_id')";
    $action = "added";
}

if(mysqli_query($conn, $query)) {
    // Agar AJAX request hai (modern way)
    if(isset($_GET['ajax'])) {
        echo json_encode(['status' => 'success', 'action' => $action]);
        exit();
    }
    
    // Normal redirect (purana way)
    header("Location: book_details.php?id=$book_id&wishlist=$action");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>