<?php 
include 'db.php'; 
include 'header.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $u_id"));

if(isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    mysqli_query($conn, "UPDATE users SET name='$name', email='$email', address='$address' WHERE id=$u_id");
    echo "<script>alert('Profile Updated Successfully!'); window.location='profile.php';</script>";
}
?>

<style>
    body { background-color: #f0f2f5; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .profile-card { 
        border-radius: 40px !important; 
        border: none !important; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.05) !important; 
        padding: 60px !important; 
        background: #fff;
        transition: 0.3s ease;
    }
    
    /* Pinterest style avatar */
    .avatar-container {
        position: relative;
        display: inline-block;
    }
    .avatar { 
        width: 110px; height: 110px; 
        font-size: 45px; font-weight: 800;
        background: #111; color: #fff; 
        border-radius: 35px; /* Squircle shape like modern apps */
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .form-label {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 12px;
        font-size: 0.9rem;
        padding-left: 5px;
    }

    .form-control { 
        border-radius: 20px !important; 
        padding: 18px 25px !important; 
        border: 2px solid #f1f1f1 !important; 
        background: #f8f9fa !important;
        font-size: 16px;
        color: #1a1a1a;
        transition: all 0.3s ease;
    }
    .form-control:focus { 
        background: #fff !important; 
        border-color: #111 !important; 
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; 
        outline: none;
    }
    
    /* Amazon/Pinterest mixed button style */
    .btn-save { 
        background: #111 !important; 
        color: #fff !important; 
        border-radius: 25px !important; 
        padding: 16px 50px !important; 
        font-weight: 800 !important;
        border: none !important;
        letter-spacing: 0.5px;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .btn-save:hover { 
        background: #E60023 !important; /* Pinterest Red on hover */
        transform: translateY(-5px); 
        box-shadow: 0 15px 30px rgba(230, 0, 35, 0.2);
    }

    .section-title {
        font-weight: 900;
        letter-spacing: -1.5px;
        color: #1a1a1a;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="profile-card">
                
                <div class="text-center mb-5">
                    <div class="avatar-container mb-4">
                        <div class="avatar mx-auto">
                            <?php echo strtoupper(substr($user['name'],0,1)); ?>
                        </div>
                    </div>
                    <h1 class="section-title">Personal Settings</h1>
                    <p class="text-muted">Update your information for a better shopping experience.</p>
                </div>

                <form method="POST">
                    <div class="row mt-4">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" placeholder="Enter your name" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" placeholder="Email for order updates" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Shipping Address</label>
                        <textarea name="address" class="form-control" rows="4" placeholder="Your complete delivery address..."><?php echo $user['address'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="text-center mt-5">
                        <button name="update_profile" class="btn btn-save">
                            Update My Profile
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-4">
                    <a href="dashboard.php" class="text-decoration-none text-muted small fw-bold">
                        <i class="fa fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>