<?php 
include 'db.php'; 
include 'header.php'; 

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : null;
if(!$book_id && isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cart_keys = array_keys($_SESSION['cart']);
    $book_id = $cart_keys[0]; 
}

if(!$book_id) {
    echo "<script>alert('Please select a book first!'); window.location='index.php';</script>";
    exit();
}

$book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id = $book_id"));

if(isset($_POST['confirm_order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $user_id = $_SESSION['user_id'];

    // Order Insert
    mysqli_query($conn, "INSERT INTO orders (user_id, book_id, name, phone, address, status) 
                        VALUES ('$user_id', '$book_id', '$name', '$phone', '$address', 'Pending')");
    
    // Naya Order ID lein
    $new_order_id = mysqli_insert_id($conn);
    
    // Cart saaf karein
    if(isset($_SESSION['cart'][$book_id])) { unset($_SESSION['cart'][$book_id]); }
    
    // Redirect to Order Success Page
    echo "<script>window.location='order_success.php?order_id=$new_order_id';</script>";
    exit();
}
?>

<style>
    body { background-color: #f9f9f9; }
    .checkout-card { 
        border-radius: 30px !important; 
        border: 1px solid #efefef !important; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.03) !important; 
        padding: 40px !important; 
        background: #fff; 
    }
    .form-control { 
        border-radius: 15px !important; 
        padding: 15px !important; 
        border: 1px solid #eee !important; 
        background: #fcfcfc !important;
    }
    .form-control:focus { background: #fff !important; border-color: #000 !important; box-shadow: none !important; }
    
    .btn-checkout { 
        padding: 18px !important; 
        font-weight: 700 !important; 
        background: #E60023 !important; 
        border-radius: 50px !important; 
        border: none !important;
        transition: 0.3s; 
    }
    .btn-checkout:hover { background: #ad081b !important; transform: translateY(-2px); }
</style>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="checkout-card sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                <img src="<?php echo $book['cover_image']; ?>" class="img-fluid rounded-4 mb-3 w-100" style="height: 250px; object-fit: cover;">
                <h5 class="fw-bold"><?php echo $book['title']; ?></h5>
                <p class="text-secondary small"><?php echo $book['author']; ?></p>
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <span>Total:</span>
                    <h4 class="fw-bold m-0">Rs. <?php echo number_format($book['price'], 2); ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="checkout-card">
                <h4 class="fw-bold mb-4"><i class="fa fa-truck me-2 text-danger"></i>Shipping Details</h4>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="+92 3xx 0000000" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-secondary fw-bold">Delivery Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Street, House #, City..." required></textarea>
                    </div>
                    <button name="confirm_order" class="btn btn-checkout w-100 text-white">Place Order Now</button>
                    <p class="text-center text-muted small mt-3">Secure payment on delivery.</p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>