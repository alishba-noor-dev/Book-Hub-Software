<?php
include 'db.php';

// Sirf admin hi access kar sakay
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Image Upload Logic
    $image_name = $_FILES['cover_image']['name'];
    $image_tmp = $_FILES['cover_image']['tmp_name'];
    $image_folder = "img/" . $image_name;

    if(move_uploaded_file($image_tmp, $image_folder)) {
        // Database mein entry (cover_image column mein 'img/filename.jpg' save hoga)
        $insert = "INSERT INTO books (title, author, price, stock, category, description, cover_image) 
                   VALUES ('$title', '$author', '$price', '$stock', '$category', '$description', '$image_folder')";
        
        if(mysqli_query($conn, $insert)) {
            $success = "Book added successfully!";
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    } else {
        $error = "Image upload failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Book | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; }
        .form-card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="manage_books.php" class="btn btn-sm btn-outline-dark mb-3">← Back to Manage Books</a>
            
            <div class="card form-card p-4">
                <h3 class="fw-bold mb-4">Add New Book</h3>

                <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Book Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Peer-e-Kamil" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Author Name</label>
                            <input type="text" name="author" class="form-control" placeholder="e.g. Umera Ahmed" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Price (Rs.)</label>
                            <input type="number" name="price" class="form-control" placeholder="1200" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Stock</label>
                            <input type="number" name="stock" class="form-control" placeholder="10" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Category</label>
                            <input type="text" name="category" class="form-control" placeholder="Fiction / Islamic">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Book Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Write something about the book..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Book Cover Image</label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*" required>
                    </div>

                    <button type="submit" name="add_book" class="btn btn-dark w-100 py-2 fw-bold">Upload Book</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>