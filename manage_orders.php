<?php
include 'db.php';

// Admin security check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Order Status Update karne ki logic
if(isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $update_query = "UPDATE orders SET status = '$new_status' WHERE id = '$order_id'";
    if(mysqli_query($conn, $update_query)) {
        $msg = "Order status updated successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .order-card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Customer Orders Management</h3>
        <a href="admin_dashboard.php" class="btn btn-dark btn-sm rounded-pill px-3">Back to Dashboard</a>
    </div>

    <?php if(isset($msg)) echo "<div class='alert alert-success shadow-sm'>$msg</div>"; ?>

    <div class="card order-card p-4 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Book Info</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // JOIN query taake books table se price aur title mil sakay
                    $query = "SELECT o.*, u.name as customer_name, b.title as book_title, b.price as book_price 
                              FROM orders o 
                              JOIN users u ON o.user_id = u.id 
                              JOIN books b ON o.book_id = b.id 
                              ORDER BY o.id DESC";
                    
                    $orders_query = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($orders_query) > 0) {
                        while($order = mysqli_fetch_assoc($orders_query)) {
                    ?>
                    <tr>
                        <td><span class="fw-bold text-muted">#<?php echo $order['id']; ?></span></td>
                        <td>
                            <div class="fw-bold"><?php echo $order['customer_name']; ?></div>
                            <small class="text-muted"><i class="fa fa-phone me-1 small"></i><?php echo $order['phone']; ?></small>
                        </td>
                        <td>
                            <div class="small fw-bold"><?php echo $order['book_title']; ?></div>
                            <small class="text-muted">ID: #<?php echo $order['book_id']; ?></small>
                        </td>
                        <td class="fw-bold text-success">Rs. <?php echo number_format($order['book_price']); ?></td>
                        <td>
                            <span class="status-badge 
                                <?php 
                                    if($order['status'] == 'Pending') echo 'bg-warning text-dark';
                                    elseif($order['status'] == 'Shipped') echo 'bg-info text-white';
                                    else echo 'bg-success text-white';
                                ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="form-select form-select-sm shadow-none" style="width: 110px;">
                                    <option value="Pending" <?php if($order['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Shipped" <?php if($order['status'] == 'Shipped') echo 'selected'; ?>>Shipped</option>
                                    <option value="Delivered" <?php if($order['status'] == 'Delivered') echo 'selected'; ?>>Delivered</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-dark">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-4 text-muted'>No orders found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>