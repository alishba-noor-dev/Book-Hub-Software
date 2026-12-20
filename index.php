<?php 
include 'db.php'; 
include 'header.php'; 
?>

<style>
    .hero-section {
        background: linear-gradient(135deg, #2c3e50, #000);
        color: white;
        padding: 80px 0;
        text-align: center;
        border-bottom-left-radius: 50px;
        border-bottom-right-radius: 50px;
    }
    /* Category Pills Style */
    .filter-pill {
        display: inline-block;
        padding: 8px 20px;
        margin: 5px;
        border-radius: 50px;
        background: #eee;
        color: #333;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }
    .filter-pill:hover, .filter-pill.active { background: #ffc107; color: #000; }
    
    .book-card { transition: 0.4s; border-radius: 20px; border: none; background: #f8f9fa; }
    .book-card:hover { transform: translateY(-15px); box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important; }
    .book-img { height: 280px; object-fit: cover; border-radius: 20px 20px 0 0; }
    .price-tag { color: #27ae60; font-weight: 800; font-size: 1.3rem; }
    .star-rating i { cursor: pointer; transition: 0.2s; }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-bold">Find Your Next Adventure</h1>
        <p class="lead mb-4">Explore our curated collection of premium books.</p>
        
        <form method="GET" action="index.php" class="d-flex justify-content-center mb-4">
            <input type="text" name="search" class="form-control w-50 rounded-pill p-3" placeholder="Search by title, author, or genre..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button class="btn btn-warning ms-2 px-5 rounded-pill fw-bold" type="submit">SEARCH</button>
        </form>

        <div class="mt-3">
            <a href="index.php" class="filter-pill <?php echo !isset($_GET['genre']) ? 'active' : ''; ?>">All</a>
            <?php
            // Popular Genres List
            $popular_genres = ['Fiction', 'History', 'Poetry', 'Science', 'Biography', 'Mystery', 'Fantasy'];
            foreach($popular_genres as $g) {
                $active = (isset($_GET['genre']) && $_GET['genre'] == $g) ? 'active' : '';
                echo "<a href='index.php?genre=$g' class='filter-pill $active'>$g</a>";
            }
            ?>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row">
        <?php 
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
        $genre = isset($_GET['genre']) ? mysqli_real_escape_string($conn, $_GET['genre']) : '';
        
        // Query construction
        $query = "SELECT * FROM books WHERE (title LIKE '%$search%' OR author LIKE '%$search%' OR genre LIKE '%$search%')";
        if($genre) { $query .= " AND genre = '$genre'"; }
        $query .= " ORDER BY id DESC";
        
        $res = mysqli_query($conn, $query);

        if(mysqli_num_rows($res) > 0) {
            while($book = mysqli_fetch_assoc($res)) {
                $b_id = $book['id'];
                $r_query = mysqli_query($conn, "SELECT AVG(rating) as avg_r FROM reviews WHERE book_id = $b_id");
                $r_data = mysqli_fetch_assoc($r_query);
                $stars = round($r_data['avg_r'] ?? 0);
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-5">
                    <div class="card book-card h-100 shadow-sm">
                        <img src="<?php echo $book['cover_image']; ?>" class="card-img-top book-img" alt="Book Cover">
                        <div class="card-body text-center d-flex flex-column">
                            <span class="badge bg-dark mb-2"><?php echo $book['genre']; ?></span>
                            <h5 class="fw-bold text-truncate"><?php echo $book['title']; ?></h5>
                            <p class="text-muted small">By <?php echo $book['author']; ?></p>
                            
                            <div class="star-rating mb-2" id="star-container-<?php echo $b_id; ?>">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fa fa-star <?php echo ($i <= $stars) ? 'text-warning' : 'text-secondary'; ?>" 
                                       onclick="submitRating(<?php echo $b_id; ?>, <?php echo $i; ?>)"></i>
                                <?php endfor; ?>
                            </div>

                            <div class="price-tag mb-3">Rs. <?php echo number_format($book['price'], 2); ?></div>
                            <a href="book_details.php?id=<?php echo $b_id; ?>" class="btn btn-outline-dark w-100 rounded-pill mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12 text-center py-5'><h3>No books found in this category.</h3></div>";
        }
        ?>
    </div>
</div>

<script>
function submitRating(bookId, rating) {
    let container = document.getElementById('star-container-' + bookId);
    let stars = container.getElementsByTagName('i');
    for(let i=0; i<stars.length; i++) {
        stars[i].className = (i < rating) ? 'fa fa-star text-warning' : 'fa fa-star text-secondary';
    }
    fetch('update_rating.php?book_id=' + bookId + '&rating=' + rating);
}
</script>

<?php include 'footer.php'; ?>