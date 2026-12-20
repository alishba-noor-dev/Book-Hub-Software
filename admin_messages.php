<?php
include 'db.php';


// Admin security check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Message delete karne ki logic
if(isset($_GET['delete'])) {
    $msg_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id = '$msg_id'");
    header("Location: admin_messages.php?deleted=1");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Messages | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; }
        .msg-card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: 0.3s; }
        .msg-card:hover { transform: translateY(-5px); }
        .user-icon { width: 45px; height: 45px; background: #2c3e50; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark"><i class="fa fa-envelope-open text-warning me-2"></i> Customer Messages</h3>
        <a href="admin_dashboard.php" class="btn btn-dark btn-sm rounded-pill px-4">Dashboard</a>
    </div>

    <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Message deleted successfully!</div>
    <?php endif; ?>

    <div class="row">
        <?php
        // Messages fetch karna (Latest first)
        $msg_query = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
        
        if(mysqli_num_rows($msg_query) > 0) {
            while($row = mysqli_fetch_assoc($msg_query)) {
        ?>
        <div class="col-md-6 mb-4">
            <div class="card msg-card p-4 bg-white">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="user-icon me-3">
                            <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0"><?php echo $row['name']; ?></h6>
                            <small class="text-muted"><?php echo $row['email']; ?></small>
                        </div>
                    </div>
                    <a href="admin_messages.php?delete=<?php echo $row['id']; ?>" 
                       class="text-danger" onclick="return confirm('Delete this message?')">
                        <i class="fa fa-trash-can"></i>
                    </a>
                </div>
                <div class="bg-light p-3 rounded small text-secondary">
                    <?php echo $row['message']; ?>
                </div>
                <div class="text-end mt-2">
                    <small style="font-size: 0.7rem;" class="text-muted">
                        <i class="fa fa-clock me-1"></i><?php echo date('d M, Y', strtotime($row['created_at'])); ?>
                    </small>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<div class='col-12 text-center py-5'><p class='text-muted'>No messages found.</p></div>";
        }
        ?>
    </div>
</div>

</body>
</html>