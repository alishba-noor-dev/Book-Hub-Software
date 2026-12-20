<?php 
include 'db.php'; 
include 'header.php'; 

// Check user login (optional but good for tracking)
$is_logged_in = isset($_SESSION['user_id']);

if(!isset($_GET['id'])) { header("Location: index.php"); exit(); }

$topic_id = intval($_GET['id']);
$topic_query = mysqli_query($conn, "SELECT * FROM topics WHERE id = $topic_id");

if(mysqli_num_rows($topic_query) == 0) { echo "<div class='container mt-5'><h3>Topic not found!</h3></div>"; include 'footer.php'; exit(); }

$topic = mysqli_fetch_assoc($topic_query);

// Comment submit logic
if(isset($_POST['post_comment']) && $is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    mysqli_query($conn, "INSERT INTO topic_comments (topic_id, user_id, comment, created_at) VALUES ('$topic_id', '$user_id', '$comment', NOW())");
    echo "<script>window.location='topic_details.php?id=$topic_id';</script>";
}
?>

<style>
    body { background-color: #f0f2f5; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    /* Topic Main Header */
    .topic-banner { 
        background: white; 
        border-radius: 24px; 
        padding: 40px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        border-left: 6px solid #1a1a1a;
        margin-bottom: 40px;
    }
    .topic-banner h1 { font-weight: 800; color: #1a1a1a; letter-spacing: -1px; }
    
    /* Comment Cards */
    .comment-card { 
        background: #fff; 
        border-radius: 20px; 
        padding: 25px; 
        margin-bottom: 20px; 
        border: 1px solid rgba(0,0,0,0.03);
        transition: 0.3s;
    }
    .comment-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    
    .user-avatar { 
        width: 45px; height: 45px; 
        background: linear-gradient(135deg, #1a1a1a 0%, #444 100%); 
        color: white; 
        display: flex; align-items: center; justify-content: center; 
        border-radius: 14px; font-weight: 700; font-size: 1.2rem;
    }

    /* Comment Box */
    .reply-box { 
        background: #fff; 
        border-radius: 24px; 
        padding: 30px; 
        box-shadow: 0 -10px 30px rgba(0,0,0,0.02);
        border: 1px solid #eee;
    }
    .modern-textarea { 
        border-radius: 18px !important; 
        border: 2px solid #f0f0f0 !important; 
        padding: 20px !important;
        background: #fcfcfc !important;
        resize: none;
    }
    .modern-textarea:focus { border-color: #1a1a1a !important; background: #fff !important; box-shadow: none !important; }

    .btn-post { 
        padding: 12px 35px !important; 
        border-radius: 50px !important; 
        font-weight: 700 !important;
        background: #1a1a1a !important;
        color: white !important;
        border: none !important;
    }

    .timestamp { font-size: 0.75rem; color: #94a3b8; }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            <div class="topic-banner">
                <span class="badge bg-light text-dark mb-3 px-3 py-2 border rounded-pill">Discussion Topic</span>
                <h1><?php echo $topic['title']; ?></h1>
                <p class="text-secondary lead mb-0"><?php echo $topic['description']; ?></p>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="fw-bold m-0"><i class="fa fa-comments me-2"></i> Community Replies</h4>
                <span class="text-muted small">Sort by: Oldest First</span>
            </div>

            <div class="discussion-timeline">
                <?php 
                $comments = mysqli_query($conn, "SELECT topic_comments.*, users.name FROM topic_comments JOIN users ON topic_comments.user_id = users.id WHERE topic_id = $topic_id ORDER BY created_at ASC");
                
                if(mysqli_num_rows($comments) > 0) {
                    while($c = mysqli_fetch_assoc($comments)) {
                        $timestamp = date('d M, Y • h:i A', strtotime($c['created_at']));
                        $initial = strtoupper(substr($c['name'], 0, 1));
                        ?>
                        <div class="comment-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar"><?php echo $initial; ?></div>
                                    <div class="ms-3">
                                        <h6 class="m-0 fw-bold"><?php echo $c['name']; ?></h6>
                                        <div class="timestamp"><i class="fa fa-clock-o me-1"></i><?php echo $timestamp; ?></div>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                    <ul class="dropdown-menu border-0 shadow-sm rounded-3">
                                        <li><a class="dropdown-item small" href="#"><i class="fa fa-flag me-2"></i> Report</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="ps-md-5">
                                <p class="text-dark mb-0" style="line-height: 1.7;"><?php echo nl2br(htmlspecialchars($c['comment'])); ?></p>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="text-center py-5 bg-white rounded-4 mb-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/1380/1380338.png" width="60" class="opacity-25 mb-3">
                        <p class="text-muted">No thoughts shared yet. Be the first to start the conversation!</p>
                    </div>
                    <?php
                }
                ?>
            </div>

            <?php if($is_logged_in): ?>
                <div class="reply-box mt-5">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fa fa-pencil me-2 text-primary"></i>
                        <h5 class="fw-bold m-0">Write a Reply</h5>
                    </div>
                    <form method="POST">
                        <textarea name="comment" class="form-control modern-textarea mb-3" rows="4" placeholder="Type your message here..." required></textarea>
                        <div class="d-flex justify-content-end">
                            <button name="post_comment" class="btn btn-post">
                                Post Message <i class="fa fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert alert-warning border-0 rounded-4 p-4 mt-5 d-flex align-items-center">
                    <i class="fa fa-lock fa-2x me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Want to join the discussion?</h6>
                        <p class="m-0 small">Please <a href="login.php" class="fw-bold text-dark">Login</a> or <a href="register.php" class="fw-bold text-dark">Create an account</a> to post a reply.</p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>