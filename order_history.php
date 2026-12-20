<?php 
include 'db.php'; 
// Redirect hamesha include 'header.php' se pehle hona chahiye
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

include 'header.php'; 
$u_id = $_SESSION['user_id'];
?>

<style>
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .page-header { padding: 40px 0; text-align: center; }
    .page-title { font-weight: 900; letter-spacing: -1.5px; color: #1a1a1a; font-size: 2.5rem; }

    .order-card { 
        background: #fff; 
        border-radius: 24px; 
        border: 1px solid rgba(0,0,0,0.04); 
        padding: 25px; 
        margin-bottom: 20px;
        transition: 0.3s;
    }
    .order-card:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(0,0,0,0.05); }

    .order-id { font-weight: 800; font-size: 0.9rem; color: #64748b; text-transform: uppercase; }
    
    .status-badge {
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
    }
    .status-pending { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
    .status-delivered { background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; }
    .status-shipped { background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; }

    .price-tag { font-weight: 900; font-size: 1.2rem; color: #1a1a1a; }
    
    .btn-details {
        background: #f1f5f9;
        color: #1a1a1a;
        border: none;
        padding: 10px 20px;
        border-radius: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
        font-size: 0.9rem;
    }
    .btn-details:hover { background: #1a1a1a; color: #fff; }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 30px;
    }
</style>

<div class="container mb-5">
    <div class="page-header">
        <h1 class="page-title">Order History</h1>
        <p class="text-muted">Track your book deliveries and past purchases.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <?php 
            // Query using order_date from your database
            $orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$u_id' ORDER BY id DESC");
            
            if(mysqli_num_rows($orders) > 0) {
                while($order = mysqli_fetch_assoc($orders)) {
                    $date_val = $order['order_date'];
                    $formatted_date = date('d M, Y', strtotime($date_val));
                    $month = date('M', strtotime($date_val));
                    $day = date('d', strtotime($date_val));
                    
                    $status = $order['status'] ?? 'Pending';
                    $status_class = 'status-pending';
                    if($status == 'Delivered') $status_class = 'status-delivered';
                    if($status == 'Shipped') $status_class = 'status-shipped';
                    
                    $total = $order['total_price'] ?? $order['price'] ?? '0';
                    ?>
                    
                    <div class="order-card d-flex flex-wrap align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="me-4 text-center p-3 bg-light rounded-4" style="min-width: 80px;">
                                <span class="d-block small text-muted text-uppercase fw-bold"><?php echo $month; ?></span>
                                <span class="d-block h4 fw-black m-0"><?php echo $day; ?></span>
                            </div>
                            <div>
                                <div class="order-id mb-1">Order #<?php echo $order['id']; ?></div>
                                <div class="text-secondary small">Placed on <?php echo $formatted_date; ?></div>
                            </div>
                        </div>

                        <div class="my-3 my-md-0">
                            <span class="status-badge <?php echo $status_class; ?>">
                                <i class="fa fa-circle me-1" style="font-size: 8px;"></i> <?php echo $status; ?>
                            </span>
                        </div>

                        <div class="text-md-end">
                            <div class="price-tag mb-2">Rs. <?php echo number_format($total); ?></div>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn-details">
                                View Items <i class="fa fa-chevron-right ms-1" style="font-size: 10px;"></i>
                            </a>
                        </div>
                    </div>

                <?php } 
            } else { ?>
                <div class="empty-state">
                    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" width="100" class="opacity-25 mb-4">
                    <h4 class="fw-bold">No orders found!</h4>
                    <p class="text-muted">You haven't placed any orders yet.</p>
                    <a href="index.php" class="btn btn-dark rounded-pill px-5 py-3 mt-3 fw-bold">Start Shopping</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>