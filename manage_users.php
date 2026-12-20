<?php
include 'db.php';

// Security: Sirf admin hi access kar sakay
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// User delete karne ki logic (Optional: Agar aap kisi ko remove karna chahen)
if(isset($_GET['delete'])) {
    $u_id = $_GET['delete'];
    // Admin khud ko delete na kar sakay uske liye check
    if($u_id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = '$u_id'");
        $msg = "User removed successfully!";
    } else {
        $error = "You cannot delete yourself!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; }
        .user-card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .role-badge { padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fa fa-users me-2"></i> Registered Users</h3>
        <a href="admin_dashboard.php" class="btn btn-dark btn-sm rounded-pill px-3">Back to Dashboard</a>
    </div>

    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <div class="card user-card p-4 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $users_query = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                    
                    if(mysqli_num_rows($users_query) > 0) {
                        while($row = mysqli_fetch_assoc($users_query)) {
                    ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                    <i class="fa fa-user small"></i>
                                </div>
                                <span class="fw-bold"><?php echo $row['name']; ?></span>
                            </div>
                        </td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <span class="role-badge <?php echo ($row['role'] == 'admin') ? 'bg-danger text-white' : 'bg-primary text-white'; ?>">
                                <?php echo $row['role']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['id'] != $_SESSION['user_id']): ?>
                                <a href="manage_users.php?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you sure you want to delete this user?')">
                                    <i class="fa fa-trash"></i>
                                </a>
                            <?php else: ?>
                                <small class="text-muted italic">You (Active)</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center py-4'>No users found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>