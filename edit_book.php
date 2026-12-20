<?php
include 'db.php';


// Admin Security
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// URL se Book ID pakarna
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM books WHERE id = '$id'");
    $book = mysqli_fetch_assoc($result);
}

// Update Logic
if(isset($_POST['update_book'])) {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Agar nayi image upload ki jaye
    if($_FILES['cover_image']['name'] != "") {
        $image_name = $_FILES['cover_image']['name'];
        $image_tmp = $_FILES['cover_image']['tmp_name'];
        $image_folder = "img/" . $image_name;
        move_uploaded_file($image_tmp, $image_folder);
        
        $update = "UPDATE books SET title='$title', author='$author', price='$price', stock='$stock', category='$category', description='$description', cover_image='$image_folder' WHERE id='$id'";
    } else {
        // Agar image change nahi karni
        $update = "UPDATE books SET title='$title', author='$author', price='$price', stock='$stock', category='$category', description='$description' WHERE id='$id'";
    }

    if(mysqli_query($conn, $update)) {
        header("Location: manage_books.php?msg=Book updated successfully");
    } else {
        $error = "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .edit-card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card edit-card p-4">
                <h3 class="fw-bold mb-4">Edit Book Details</h3>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Book Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $book['title']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Author Name</label>
                            <input type="text" name="author" class="form-control" value="<?php echo $book['author']; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Price (Rs.)</label>
                            <input type="number" name="price" class="form-control" value="<?php echo $book['price']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Stock</label>
                            <input type="number" name="stock" class="form-control" value="<?php echo $book['stock']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Category</label>
                            <input type="text" name="category" class="form-control" value="<?php echo $book['category']; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?php echo $book['description']; ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Current Image</label><br>
                        <img src="<?php echo $book['cover_image']; ?>" width="80" class="rounded mb-2 shadow-sm border"><br>
                        <label class="form-label fw-bold small text-muted">Change Image (Leave blank to keep old one)</label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="update_book" class="btn btn-dark w-100 py-2 fw-bold">Save Changes</button>
                        <a href="manage_books.php" class="btn btn-outline-secondary w-50 py-2 fw-bold">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>