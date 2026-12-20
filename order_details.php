<?php 
include 'db.php'; 

if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

include 'header.php'; 

if(isset($_GET['id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['id']);
    $order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$order_id' AND user_id = '{$_SESSION['user_id']}'");
    $order_data = mysqli_fetch_assoc($order_query);

    if(!$order_data) {
        echo "<div class='container mt-5 text-center'><h3>Order not found!</h3></div>";
        include 'footer.php';
        exit();
    }
} else {
    header("Location: order_history.php");
    exit();
}
?>

<style>
    body { background-color: #f8fafc; }
    .detail-card { background: #fff; border-radius: 24px; border: 1px solid rgba(0,0,0,0.05); }
    .book-img { width: 80px; height: 110px; object-fit: cover; border-radius: 12px; border: 1px solid #eee; }
    .item-row { border-bottom: 1px solid #f1f5f9; padding: 20px 0; }
    .item-row:last-child { border-bottom: none; }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="order_history.php" class="text-decoration-none text-dark fw-bold small mb-4 d-inline-block">← Back to History</a>
            
            <div class="detail-card p-4 shadow-sm">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase fw-bold mb-1">Shipping Address</p>
                        <p class="fw-bold mb-0"><?php echo $order_data['address'] ?: 'Address not provided'; ?></p>
                        <p class="text-secondary small">Phone: <?php echo $order_data['phone'] ?: 'N/A'; ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-muted small text-uppercase fw-bold mb-1">Order Status</p>
                        <span class="badge bg-primary rounded-pill px-3 py-2"><?php echo $order_data['status']; ?></span>
                    </div>
                </div>

                <hr>
                <h5 class="fw-bold mb-3">Items Purchased</h5>
                
                <?php 
                $b_id = $order_data['book_id'];
                $book_query = mysqli_query($conn, "SELECT * FROM books WHERE id = '$b_id'");
                
                if($book = mysqli_fetch_assoc($book_query)) {
                    // Aapke DB mein 'cover_image' column hai aur usme 'img/' pehle se shamil hai
                    $image_path = $book['cover_image']; 
                    $final_price = $order_data['price'] ?? 0;
                ?>
                <div class="item-row d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <img src="<?php echo $image_path; ?>" class="book-img me-3" onerror="this.src='https://via.placeholder.com/80x110?text=No+Cover'">
                        <div>
                            <h6 class="fw-bold mb-1"><?php echo $book['title']; ?></h6>
                            <p class="text-muted small mb-0">Order ID: #<?php echo $order_id; ?></p>
                        </div>
                    </div>
                    <div class="fw-bold text-dark">
                        Rs. <?php echo number_format($final_price); ?>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold">Total Amount</h5>
                        <h5 class="fw-bold text-danger">Rs. <?php echo number_format($final_price); ?></h5>
                    </div>
                </div>
                <?php } else { echo "<p class='text-muted'>Book details are missing.</p>"; } ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>