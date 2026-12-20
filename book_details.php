<?php 
include 'db.php'; 
include 'header.php'; 

$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
$book = mysqli_fetch_assoc($res);

if(!$book) { echo "<script>window.location='index.php';</script>"; exit; }

if(isset($_POST['add_to_cart'])) {
    if(!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1; 
    } else {
        $_SESSION['cart'][$id] += 1;
    }
    echo "<script>alert('Added to cart!'); window.location='cart.php';</script>";
}

$in_wishlist = false;
if(isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $check_w = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id = $uid AND book_id = $id");
    if(mysqli_num_rows($check_w) > 0) { $in_wishlist = true; }
}

$savings = 0;
if(!empty($book['old_price']) && $book['old_price'] > $book['price']){
    $savings = $book['old_price'] - $book['price'];
}
?>

<style>
    body { background-color: #f4f7f6; }
    .book-container { margin-top: 50px; margin-bottom: 50px; }
    .glass-card { background: white; border-radius: 35px; padding: 50px; box-shadow: 0 20px 60px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.8); }
    .main-img { border-radius: 30px; box-shadow: 0 30px 50px rgba(0,0,0,0.15); width: 100%; transition: 0.5s; }
    .main-img:hover { transform: scale(1.02); }
    .price-section { margin: 25px 0; }
    .current-price { font-size: 2.5rem; font-weight: 800; color: #2c3e50; }
    .old-price { text-decoration: line-through; color: #95a5a6; font-size: 1.2rem; margin-left: 10px; }
    .savings-tag { background: #27ae60; color: white; padding: 4px 12px; border-radius: 8px; font-size: 0.9rem; font-weight: 600; margin-left: 10px; }

    /* --- Buttons Styling --- */
    .btn-action { height: 55px; border-radius: 12px; font-weight: 700; transition: 0.3s; border: none; text-decoration: none; display: flex; align-items: center; justify-content: center; }
    
    .btn-cart { background: #2c3e50; color: white; width: 100%; }
    .btn-cart:hover { background: #1a252f; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); color: white; }
    
    .btn-buy { background: #f39c12; color: white; width: 100%; }
    .btn-buy:hover { background: #d35400; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); color: white; }
    
    .btn-wish { background: #fff; color: #e74c3c; border: 2px solid #f1f1f1; font-size: 1.2rem; width: 100%; }
    .btn-wish:hover { background: #fff5f5; border-color: #ffcccc; transform: scale(1.05); }
    /* ----------------------- */

    .review-item { border-bottom: 1px solid #eee; padding: 20px 0; }
    .user-avatar { width: 45px; height: 45px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #777; }
</style>

<div class="container book-container">
    <div class="row g-5">
        <div class="col-lg-5">
            <div class="sticky-top" style="top: 110px;">
                <img src="<?php echo $book['cover_image']; ?>" class="main-img" alt="Book Cover">
            </div>
        </div>

        <div class="col-lg-7">
            <div class="glass-card">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                        <li class="breadcrumb-item active"><?php echo $book['genre']; ?></li>
                    </ol>
                </nav>

                <h1 class="display-5 fw-bold mb-2"><?php echo $book['title']; ?></h1>
                <p class="fs-4 text-muted mb-4">By <span class="text-dark fw-semibold"><?php echo $book['author']; ?></span></p>
                <hr class="my-4 opacity-50">

                <div class="price-section">
                    <span class="current-price">Rs. <?php echo number_format($book['price']); ?></span>
                    <?php if($savings > 0): ?>
                        <span class="old-price">Rs. <?php echo number_format($book['old_price']); ?></span>
                        <span class="savings-tag">Save Rs. <?php echo number_format($savings); ?></span>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-uppercase small text-muted mb-2">Description</h6>
                    <p class="text-secondary" style="line-height: 1.8; font-size: 1.1rem;"><?php echo $book['description']; ?></p>
                </div>

                <div class="row g-3 mb-5">
                    <div class="col-md-5">
                        <form method="POST">
                            <button name="add_to_cart" class="btn btn-action btn-cart">
                                <i class="fa fa-shopping-bag me-2"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <a href="checkout.php?book_id=<?php echo $id; ?>" class="btn btn-action btn-buy">
                            <i class="fa fa-bolt me-2"></i> Buy It Now
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="toggle_wishlist.php?book_id=<?php echo $id; ?>" class="btn btn-action btn-wish" title="Wishlist">
                            <i class="fa <?php echo $in_wishlist ? 'fa-heart' : 'fa-heart-o'; ?>"></i>
                        </a>
                    </div>
                </div>

                <div class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0">Community Reviews</h4>
                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#reviewForm">Write a Review</button>
                    </div>
                    <div class="collapse mb-4" id="reviewForm">
                        <div class="card card-body border-0 shadow-sm rounded-4">
                            <form action="submit_review.php" method="POST">
                                <input type="hidden" name="book_id" value="<?php echo $id; ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Rating</label>
                                    <select name="rating" class="form-select rounded-3">
                                        <option value="5">5 Stars</option><option value="4">4 Stars</option>
                                        <option value="3">3 Stars</option><option value="2">2 Stars</option><option value="1">1 Star</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Your Review</label>
                                    <textarea name="comment" class="form-control rounded-3" rows="3" placeholder="What did you like or dislike?"></textarea>
                                </div>
                                <button type="submit" class="btn btn-dark rounded-pill px-4">Post Review</button>
                            </form>
                        </div>
                    </div>
                    <?php 
                    $rev_query = mysqli_query($conn, "SELECT reviews.*, users.name FROM reviews JOIN users ON reviews.user_id = users.id WHERE book_id = $id ORDER BY id DESC LIMIT 5");
                    while($rev = mysqli_fetch_assoc($rev_query)) {
                        $initial = strtoupper(substr($rev['name'], 0, 1)); ?>
                        <div class="review-item">
                            <div class="d-flex align-items-center mb-2">
                                <div class="user-avatar me-3"><?php echo $initial; ?></div>
                                <div><div class="fw-bold"><?php echo $rev['name']; ?></div><div class="text-warning small"><?php echo str_repeat('<i class="fa fa-star"></i>', $rev['rating']); ?></div></div>
                            </div>
                            <p class="text-muted ps-5 mb-0"><?php echo $rev['review_text']; ?></p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>