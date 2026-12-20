<?php 
include 'db.php'; 
include 'header.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$u_id = $_SESSION['user_id'];
?>

<style>
    body { background-color: #f8f9fa; }
    
    .order-card { 
        border-radius: 28px !important; 
        border: 1px solid #e9ecef !important; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.02) !important; 
        transition: all 0.3s ease; 
        padding: 28px; 
        background: #fff; 
        margin-bottom: 25px;
    }
    .order-card:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.06) !important; transform: translateY(-3px); }
    
    /* Elegant Pinterest Status Colors */
    .status-pill { 
        padding: 8px 22px; 
        border-radius: 50px; 
        font-weight: 700; 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        letter-spacing: 0.8px; 
    }
    
    /* Pending: Warm Amber/Soft Orange */
    .bg-pending { background: #fff8e1; color: #b45309; }
    
    /* Shipped: Calm Sky Blue */
    .bg-shipped { background: #e0f2fe; color: #0284c7; }
    
    /* Delivered: Fresh Mint Green */
    .bg-delivered { background: #dcfce7; color: #15803d; }

    .btn-back { 
        background: #111; 
        color: #fff; 
        border-radius: 50px; 
        padding: 12px 30px; 
        font-weight: 600; 
        transition: 0.3s;
    }
    .btn-back:hover { background: #000; transform: scale(1.05); color: #fff; }
    
    .price-text { color: #2c3e50; font-weight: 800; font-size: 1.1rem; }
</style>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold m-0" style="letter-spacing: -1px;">My Orders</h2>
        <a href="dashboard.php" class="btn btn-back">Back to Dashboard</a>
    </div>

    <?php 
    $orders = mysqli_query($conn, "SELECT orders.*, books.title, books.cover_image, books.price FROM orders JOIN books ON orders.book_id = books.id WHERE orders.user_id = '$u_id' ORDER BY id DESC");
    
    if(mysqli_num_rows($orders) > 0) {
        while($o = mysqli_fetch_assoc($orders)) {
            $status = $o['status'];
            $badge = ($status == 'Pending') ? 'bg-pending' : (($status == 'Shipped') ? 'bg-shipped' : 'bg-delivered');
            ?>
            <div class="order-card">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <img src="<?php echo $o['cover_image']; ?>" class="img-fluid rounded-4 shadow-sm" style="width: 80px; height: 100px; object-fit: cover;" alt="Book">
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold mb-1" style="font-size: 1.1rem;"><?php echo $o['title']; ?></h6>
                        <p class="text-secondary small mb-0"><i class="fa fa-map-marker-alt me-1"></i> <?php echo $o['address']; ?></p>
                    </div>
                    <div class="col-md-3">
                        <span class="price-text">Rs. <?php echo number_format($o['price'], 2); ?></span>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <span class="status-pill <?php echo $badge; ?>"><?php echo $status; ?></span>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div class='text-center py-5'>
                <h4 class='text-secondary'>Koi order abhi tak place nahi kiya.</h4>
                <a href='index.php' class='btn btn-dark mt-3 rounded-pill px-4'>Shopping Shuru Karein</a>
              </div>";
    }
    ?>
</div>

<?php include 'footer.php'; ?>