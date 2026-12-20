<?php 
include 'db.php'; 
include 'header.php'; 

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);

    if($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role']; 

        if($user['role'] == 'admin') {
            echo "<script>window.location='admin_dashboard.php';</script>";
        } else {
            echo "<script>window.location='index.php';</script>";
        }
        exit();
    } else {
        echo "<script>alert('Invalid Email or Password!');</script>";
    }
}
?>

<style>
    body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 90vh; }
    .login-container { margin-top: 80px; }
    .login-card { 
        border-radius: 30px !important; 
        border: none !important; 
        box-shadow: 0 25px 50px rgba(0,0,0,0.1) !important; 
        padding: 50px !important; 
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
    }
    .login-title { font-weight: 800; color: #2c3e50; letter-spacing: -1px; }
    .form-control { 
        border-radius: 12px; 
        padding: 12px; 
        border: 1px solid #eee;
        background: #fdfdfd;
    }
    .form-control:focus { box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1); border-color: #2c3e50; }
    .btn-login { 
        padding: 14px !important; 
        font-weight: 700 !important; 
        background: #2c3e50 !important; 
        border-radius: 15px !important; 
        transition: 0.3s;
    }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
</style>

<div class="container login-container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card login-card">
                <div class="text-center mb-4">
                    <i class="fa fa-lock text-warning fa-3x mb-3"></i>
                    <h2 class="login-title">Welcome Back</h2>
                    <p class="text-muted">Enter your credentials to access your account</p>
                </div>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="alishba@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-muted">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button name="login" class="btn btn-dark w-100 btn-login">Sign In Now</button>
                    <div class="text-center mt-4">
                        <span class="text-muted">New here?</span> 
                        <a href="signup.php" class="text-primary fw-bold text-decoration-none ms-1">Create an Account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>