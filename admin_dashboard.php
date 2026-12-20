<?php
include 'db.php';

// Sirf admin hi is page ko khol sake
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Stats calculate karna
$total_books = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM books"));
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'"));
$total_messages = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM contact_messages")); // Messages count
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BookHub | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-link { border: none; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; color: #555; font-weight: 600; }
        .sidebar-link:hover { background-color: #e2e8f0; color: #000; }
        .sidebar-link.active { background-color: #1a1a1a; color: #fff !important; }
        .card-stat { border-radius: 20px; border: none; transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
        .recent-table { border-radius: 20px; overflow: hidden; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark shadow-sm py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="admin_dashboard.php">
            <i class="fa fa-book-open me-2"></i>BOOKHUB <span class="badge bg-danger ms-2" style="font-size: 0.6rem; vertical-align: middle;">ADMIN</span>
        </a>
        <div class="d-flex align-items-center">
            <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3 me-3">
                <i class="fa fa-eye me-1"></i> View Website
            </a>
            <a href="logout.php" class="btn btn-sm btn-danger rounded-pill px-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm p-3 sticky-top" style="border-radius: 20px; top: 90px;">
                <h6 class="text-muted small text-uppercase fw-bold mb-3 ps-2">Main Menu</h6>
                <div class="list-group list-group-flush">
                    <a href="admin_dashboard.php" class="list-group-item list-group-item-action sidebar-link active py-3 border-0"><i class="fa fa-chart-line me-2"></i> Overview</a>
                    <a href="manage_books.php" class="list-group-item list-group-item-action sidebar-link py-3 border-0"><i class="fa fa-book me-2"></i> Manage Books</a>
                    <a href="manage_orders.php" class="list-group-item list-group-item-action sidebar-link py-3 border-0"><i class="fa fa-shopping-cart me-2"></i> Manage Orders</a>
                    <a href="manage_users.php" class="list-group-item list-group-item-action sidebar-link py-3 border-0"><i class="fa fa-users me-2"></i> View Users</a>
                    <a href="admin_messages.php" class="list-group-item list-group-item-action sidebar-link py-3 border-0"><i class="fa fa-envelope me-2"></i> Messages <span class="badge bg-warning text-dark float-end"><?php echo $total_messages; ?></span></a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0">Dashboard Overview</h3>
                <span class="text-muted small"><?php echo date('D, d M Y'); ?></span>
            </div>
            
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card card-stat bg-white p-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted small text-uppercase fw-bold mb-1">Total Books</h6>
                                <h2 class="fw-bold m-0 text-primary"><?php echo $total_books; ?></h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 text-primary rounded-pill p-3">
                                <i class="fa fa-book-journal-whills fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat bg-white p-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted small text-uppercase fw-bold mb-1">Total Orders</h6>
                                <h2 class="fw-bold m-0 text-success"><?php echo $total_orders; ?></h2>
                            </div>
                            <div class="bg-success bg-opacity-10 text-success rounded-pill p-3">
                                <i class="fa fa-truck-fast fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stat bg-white p-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted small text-uppercase fw-bold mb-1">Total Users</h6>
                                <h2 class="fw-bold m-0 text-warning"><?php echo $total_users; ?></h2>
                            </div>
                            <div class="bg-warning bg-opacity-10 text-warning rounded-pill p-3">
                                <i class="fa fa-user-group fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm recent-table mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold m-0 float-start">Latest Orders</h5>
                    <a href="manage_orders.php" class="btn btn-link btn-sm text-dark fw-bold text-decoration-none float-end">View All <i class="fa fa-arrow-right small"></i></a>
                </div>
                <div class="table-responsive p-3">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">Order ID</th>
                                <th class="border-0">Customer</th>
                                <th class="border-0">Status</th>
                                <th class="border-0">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_orders = mysqli_query($conn, "SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 5");
                            while($order = mysqli_fetch_assoc($recent_orders)):
                            ?>
                            <tr>
                                <td class="fw-bold">#<?php echo $order['id']; ?></td>
                                <td><?php echo $order['name']; ?></td>
                                <td>
                                    <span class="badge rounded-pill <?php echo ($order['status'] == 'Pending') ? 'bg-warning text-dark' : 'bg-success'; ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?php echo date('d M', strtotime($order['order_date'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="add_book.php" class="btn btn-dark rounded-pill px-4 py-2"><i class="fa fa-plus me-1"></i> Add New Book</a>
                    <a href="admin_messages.php" class="btn btn-outline-dark rounded-pill px-4 py-2"><i class="fa fa-comment me-1"></i> Read Messages</a>
                    <a href="manage_users.php" class="btn btn-outline-secondary rounded-pill px-4 py-2">Manage Staff</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>