<?php 
include 'db.php'; 
include 'header.php'; 

if(isset($_POST['send_msg'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    mysqli_query($conn, "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')");
    
    echo "<script>alert('Shukriya! Aapka message humein mil gaya hai. Hum jald hi aapse rabta karenge.'); window.location='contact.php';</script>";
}
?>

<style>
    body { background-color: #f9f9f9; }
    .contact-card {
        border-radius: 35px !important;
        border: 1px solid #efefef !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03) !important;
        padding: 50px !important;
        background: #ffffff;
    }
    .form-control { 
        border-radius: 15px !important; 
        padding: 15px !important; 
        border: 1px solid #eee !important; 
        background: #fcfcfc !important; 
    }
    .form-control:focus { background: #fff !important; border-color: #000 !important; box-shadow: none !important; }
    .btn-contact { 
        padding: 16px !important; 
        font-weight: 700 !important; 
        background: #111 !important;
        border-radius: 50px !important; 
        transition: 0.3s;
    }
    .btn-contact:hover { background: #E60023 !important; transform: scale(1.02); }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card contact-card">
                <h2 class="text-center fw-bold mb-3">Get In Touch</h2>
                <p class="text-center text-secondary mb-4">Aapka feedback humare liye bohat ahem hai.</p>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">FULL NAME</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary small">YOUR MESSAGE</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Apna message likhein..." required></textarea>
                    </div>
                    <button name="send_msg" class="btn btn-dark w-100 btn-contact text-white">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>