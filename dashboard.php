<?php 
include 'db.php'; 
include 'header.php'; 

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$u_id = $_SESSION['user_id'];

// User ka naam fetch karein greeting ke liye
$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM users WHERE id = '$u_id'"));
$user_name = $user_data['name'] ?? 'User';
?>

<style>
    body { background-color: #f9f9f9; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    /* Premium Header */
    .dashboard-header { 
        padding: 60px 0 40px; 
        text-align: center;
    }
    .welcome-text { font-weight: 800; font-size: 2.5rem; letter-spacing: -1.5px; color: #111; }
    
    /* Pinterest Style Grid */
    .pinterest-container {
        columns: 5 250px; /* Automatic masonry columns */
        column-gap: 20px;
        width: 90%;
        margin: 0 auto;
    }

    /* Pinterest Pin Card */
    .pin-card { 
        break-inside: avoid;
        margin-bottom: 25px;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        transition: 0.3s ease;
        position: relative;
        cursor: pointer;
    }
    
    .pin-image-wrapper {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
    }
    
    .pin-image-wrapper img {
        width: 100%;
        display: block;
        transition: 0.5s ease;
    }

    /* Hover Overlay */
    .pin-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.2);
        opacity: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 15px;
        transition: 0.3s ease;
        z-index: 2;
    }
    
    .pin-card:hover .pin-overlay { opacity: 1; }
    .pin-card:hover .pin-image-wrapper img { transform: scale(1.05); filter: brightness(0.9); }

    /* Pinterest Buttons */
    .save-btn {
        background: #E60023;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 30px;
        font-weight: 700;
        align-self: flex-end;
    }
    
    .action-icon {
        background: rgba(255,255,255,0.9);
        width: 35px; height: 35px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #111;
        margin-left: auto;
    }

    .pin-title {
        font-size: 0.95rem;
        font-weight: 700;
        margin-top: 10px;
        padding: 0 5px;
        color: #111;
    }

    /* Stats & Nav */
    .dash-nav {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 50px;
    }
    .nav-pill-custom {
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        color: #111;
        background: #f0f0f0;
        transition: 0.3s;
    }
    .nav-pill-custom.active { background: #111; color: #fff; }
    .nav-pill-custom:hover:not(.active) { background: #e2e2e2; }

    @media (max-width: 768px) {
        .pinterest-container { columns: 2 150px; }
        .welcome-text { font-size: 1.8rem; }
    }
</style>

<div class="container-fluid">
    <div class="dashboard-header">
        <div class="avatar-sm mb-3 mx-auto" style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.5rem;">
            <?php echo strtoupper(substr($user_name, 0, 1)); ?>
        </div>
        <h1 class="welcome-text"><?php echo $user_name; ?>'s Library</h1>
        <p class="text-muted">Your saved ideas and curated book collection</p>
    </div>

    <div class="dash-nav">
        <a href="dashboard.php" class="nav-pill-custom active">Saved Books</a>
        <a href="my_orders.php" class="nav-pill-custom">My Orders</a>
        <a href="profile.php" class="nav-pill-custom">Settings</a>
    </div>

    <div class="pinterest-container">
        <?php 
        // Wishlist query
        $res = mysqli_query($conn, "SELECT books.* FROM books JOIN wishlist ON books.id = wishlist.book_id WHERE wishlist.user_id = '$u_id'");
        
        if(mysqli_num_rows($res) > 0) {
            while($book = mysqli_fetch_assoc($res)) {
                ?>
                <div class="pin-card" onclick="window.location='book_details.php?id=<?php echo $book['id']; ?>'">
                    <div class="pin-image-wrapper">
                        <img src="<?php echo $book['cover_image']; ?>" alt="Book Cover">
                        <div class="pin-overlay">
                            <button class="save-btn">View Details</button>
                            <div class="d-flex">
                                <div class="action-icon"><i class="fa fa-share"></i></div>
                                <div class="action-icon ms-2"><i class="fa fa-ellipsis-h"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="pin-title"><?php echo $book['title']; ?></div>
                    <div class="text-muted small ps-1">BookHub Collection</div>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="text-center w-100 py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/10503/10503975.png" width="80" class="opacity-25 mb-3">
                <h5 class="fw-bold">No saved books yet</h5>
                <p class="text-muted">Start exploring and save your favorite books here.</p>
                <a href="index.php" class="btn btn-dark rounded-pill px-4 mt-2">Explore Books</a>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<div class="mb-5"></div>

<?php include 'footer.php'; ?>