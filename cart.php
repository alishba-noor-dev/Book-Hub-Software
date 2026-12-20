<?php 
include 'db.php'; 
include 'header.php'; 

if(isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
}

if(isset($_POST['update_cart'])) {
    foreach($_POST['qty'] as $id => $q) {
        if($q <= 0) { unset($_SESSION['cart'][$id]); }
        else { $_SESSION['cart'][$id] = $q; }
    }
    header("Location: cart.php");
}
?>

<style>
    body { background-color: #f8f9fa; }
    .cart-container { margin-top: 50px; margin-bottom: 80px; }
    .cart-card { background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
    .cart-item-img { width: 80px; height: 110px; object-fit: cover; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .qty-input { width: 60px; border-radius: 8px; border: 1px solid #ddd; text-align: center; font-weight: 600; }
    .summary-box { background: #2c3e50; color: white; border-radius: 25px; padding: 30px; position: sticky; top: 100px; }
    .btn-checkout { background: #f39c12; color: #000; border: none; border-radius: 15px; padding: 15px; font-weight: 800; width: 100%; transition: 0.3s; text-transform: uppercase; text-decoration: none; display: block; text-align: center; }
    .btn-checkout:hover { background: #e67e22; transform: translateY(-3px); color: #000; }
</style>

<div class="container cart-container">
    <h2 class="fw-bold mb-5"><i class="fa fa-shopping-bag me-3 text-warning"></i>Your Shopping Bag</h2>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="cart-card">
                <?php 
                if(!empty($_SESSION['cart'])) {
                    echo '<form method="POST" action="cart.php">';
                    $total = 0; $total_savings = 0;
                    foreach($_SESSION['cart'] as $id => $qty) {
                        $res = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
                        $book = mysqli_fetch_assoc($res);
                        $subtotal = $book['price'] * $qty;
                        $total += $subtotal;
                        if(!empty($book['old_price']) && $book['old_price'] > $book['price']) {
                            $total_savings += ($book['old_price'] - $book['price']) * $qty;
                        } ?>
                        <div class="row align-items-center mb-4 pb-4 border-bottom">
                            <div class="col-3 col-md-2"><img src="<?= $book['cover_image'] ?>" class="cart-item-img"></div>
                            <div class="col-9 col-md-5">
                                <h6 class="fw-bold mb-1"><?= $book['title'] ?></h6>
                                <p class="text-muted small mb-2">By <?= $book['author'] ?></p>
                                <a href="cart.php?remove=<?= $id ?>" class="text-danger small text-decoration-none"><i class="fa fa-trash-alt me-1"></i> Remove</a>
                            </div>
                            <div class="col-6 col-md-2 mt-3 mt-md-0"><input type="number" name="qty[<?= $id ?>]" value="<?= $qty ?>" class="qty-input"></div>
                            <div class="col-6 col-md-3 text-end mt-3 mt-md-0"><span class="fw-bold fs-5">Rs. <?= number_format($subtotal) ?></span></div>
                        </div>
                    <?php }
                    echo '<div class="text-end"><button type="submit" name="update_cart" class="btn btn-outline-dark rounded-pill px-4">Update Cart</button></div></form>';
                } else {
                    echo '<div class="text-center py-5"><h4>Your cart is empty!</h4><a href="index.php" class="btn btn-warning rounded-pill px-4 mt-3">Start Shopping</a></div>';
                } ?>
            </div>
        </div>

        <?php if(!empty($_SESSION['cart'])): ?>
        <div class="col-lg-4">
            <div class="summary-box shadow-lg">
                <h4 class="fw-bold mb-4">Order Summary</h4>
                <div class="d-flex justify-content-between mb-3"><span>Subtotal</span><span class="fw-bold">Rs. <?= number_format($total) ?></span></div>
                <div class="d-flex justify-content-between mb-3 text-info"><span>Shipping</span><span class="fw-bold">FREE</span></div>
                <?php if($total_savings > 0): ?>
                    <div class="d-flex justify-content-between mb-3 text-success"><span>Your Savings</span><span class="fw-bold">- Rs. <?= number_format($total_savings) ?></span></div>
                <?php endif; ?>
                <hr class="my-4">
                <div class="d-flex justify-content-between mb-4"><span class="fs-5 fw-bold">Total Amount</span><span class="fs-4 fw-bold text-warning">Rs. <?= number_format($total) ?></span></div>
                
                <a href="checkout.php" class="btn btn-checkout">Proceed to Checkout <i class="fa fa-arrow-right ms-2"></i></a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'footer.php'; ?>