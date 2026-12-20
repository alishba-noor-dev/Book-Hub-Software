<?php 
include 'db.php'; 
include 'header.php'; 

if(isset($_POST['post_topic'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $user_id = $_SESSION['user_id'] ?? 0; // User tracking ke liye
    mysqli_query($conn, "INSERT INTO topics (title, description, created_at) VALUES ('$title', '$desc', NOW())");
    echo "<script>window.location='forum.php';</script>";
}
?>

<style>
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .forum-header { 
        background: white; 
        padding: 50px 0; 
        border-bottom: 1px solid #eee;
        margin-bottom: 40px;
    }

    .topic-card { 
        border-radius: 24px !important; 
        border: 1px solid rgba(0,0,0,0.04) !important; 
        background: #fff;
        padding: 30px !important; 
        transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .topic-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 15px 35px rgba(0,0,0,0.05) !important; 
        border-color: #111 !important;
    }

    .btn-new { 
        background: #111; 
        color: #fff; 
        padding: 14px 30px; 
        border-radius: 50px; 
        font-weight: 800; 
        border: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .btn-new:hover { background: #E60023; color: #fff; transform: scale(1.05); }

    .comment-count-badge {
        background: #f1f5f9;
        color: #475569;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 8px 16px;
        border-radius: 12px;
    }

    .modal-content { border-radius: 30px !important; border: none; }
    .form-control { border-radius: 15px !important; background: #f8f9fa !important; border: 2px solid #f1f1f1 !important; }
    .form-control:focus { border-color: #111 !important; background: #fff !important; box-shadow: none !important; }
</style>

<div class="forum-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-black m-0" style="font-weight: 900; letter-spacing: -1.5px;">Community Hub</h1>
            <p class="text-muted m-0">Discuss books, authors, and share your reading journey.</p>
        </div>
        <button class="btn btn-new" data-bs-toggle="modal" data-bs-target="#topicModal">
            <i class="fa fa-plus me-2"></i> Start Discussion
        </button>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <?php 
            $topics = mysqli_query($conn, "SELECT * FROM topics ORDER BY id DESC");
            if(mysqli_num_rows($topics) > 0) {
                while($row = mysqli_fetch_assoc($topics)) {
                    $tid = $row['id'];
                    $c_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM topic_comments WHERE topic_id = $tid");
                    $c_count = mysqli_fetch_assoc($c_res);
                    ?>
                    <div class="topic-card mb-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="fw-bold m-0" style="letter-spacing: -0.5px;"><?php echo $row['title']; ?></h4>
                            <div class="comment-count-badge">
                                <i class="fa fa-comments me-1"></i> <?php echo $c_count['total']; ?>
                            </div>
                        </div>
                        <p class="text-secondary" style="line-height: 1.6;"><?php echo substr($row['description'], 0, 200); ?>...</p>
                        <div class="d-flex align-items-center mt-4">
                            <a href="topic_details.php?id=<?php echo $row['id']; ?>" class="btn btn-dark rounded-pill px-4 fw-bold small">Join Discussion</a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='text-center py-5 bg-white rounded-5'><p class='text-muted'>No discussions yet. Start the first one!</p></div>";
            }
            ?>
        </div>
    </div>
</div>

<div class="modal fade" id="topicModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0">New Discussion</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="mb-3">
                    <label class="fw-bold small text-uppercase text-muted ms-2">Topic Title</label>
                    <input type="text" name="title" class="form-control p-3" placeholder="What should we talk about?" required>
                </div>
                <div class="mb-4">
                    <label class="fw-bold small text-uppercase text-muted ms-2">Details</label>
                    <textarea name="desc" class="form-control p-3" placeholder="Share your thoughts..." rows="4" required></textarea>
                </div>
                <button name="post_topic" class="btn btn-dark w-100 rounded-pill py-3 fw-bold shadow-sm">Post to Community</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>