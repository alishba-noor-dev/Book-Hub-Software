<?php 
include 'db.php'; 
include 'header.php'; 

if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already exists!');</script>";
    } else {
        // Default role 'user' set kar rahe hain
        mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$pass', 'user')");
        echo "<script>alert('Account Created! Welcome to Book Hub.'); window.location='login.php';</script>";
    }
}
?>

<style>
    body { background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%); min-height: 90vh; }
    .signup-container { margin-top: 60px; }
    .signup-card {
        border-radius: 35px !important;
        border: none !important;
        box-shadow: 0 30px 60px rgba(0,0,0,0.1) !important;
        padding: 50px !important;
        background: #ffffff;
    }
    .signup-title { font-weight: 800; color: #2c3e50; letter-spacing: -1px; }
    .form-control { border-radius: 12px; padding: 12px; background: #f9f9f9; border: 1px solid #eee; }
    .btn-signup { 
        padding: 14px !important; 
        font-weight: 700 !important; 
        background: #f39c12 !important;
        color: #fff !important;
        border-radius: 15px !important;
        border: none;
    }
    .btn-signup:hover { background: #d68910 !important; transform: scale(1.02); }
</style>

<div class="container signup-container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card signup-card">
                <div class="text-center mb-4">
                    <i class="fa fa-user-plus text-primary fa-3x mb-3"></i>
                    <h2 class="signup-title">Join Book Hub</h2>
                    <p class="text-muted">Start your reading journey today</p>
                </div>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">FULL NAME</label>
                        <input type="text" name="name" class="form-control" placeholder="Alishba Bibi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control" placeholder="alishba@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                        <input type="password" name="password" class="form-control" placeholder="Choose a strong password" required>
                    </div>
                    <button name="register" class="btn btn-warning w-100 btn-signup">Create My Account</button>
                    <p class="text-center mt-4 text-muted">Already a member? <a href="login.php" class="text-primary fw-bold text-decoration-none">Log In</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>