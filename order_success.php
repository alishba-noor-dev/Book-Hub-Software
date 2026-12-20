<?php 
include 'db.php'; 
include 'header.php'; 

// Order ID fetch karein
$order_id = isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : '0000';
?>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

<style>
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .success-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .success-card {
        background: #fff;
        border-radius: 40px;
        padding: 60px 40px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.08);
        max-width: 650px;
        width: 100%;
        text-align: center;
        border: 1px solid rgba(0,0,0,0.02);
        position: relative;
        overflow: hidden;
    }

    /* Animated Checkmark */
    .icon-circle {
        width: 100px;
        height: 100px;
        background: #ecfdf5;
        color: #10b981;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        margin: 0 auto 30px;
        animation: scaleIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes scaleIn {
        0% { transform: scale(0); }
        100% { transform: scale(1); }
    }

    .order-id-badge {
        background: #f1f5f9;
        color: #475569;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 25px;
        font-size: 0.9rem;
    }

    .main-heading { font-weight: 900; font-size: 2.5rem; color: #1a1a1a; margin-bottom: 15px; }
    .sub-text { color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 40px; }

    .action-btns .btn {
        padding: 15px 35px;
        border-radius: 18px;
        font-weight: 700;
        transition: 0.3s;
        margin: 5px;
    }

    .btn-primary-dark {
        background: #1a1a1a;
        color: white;
        border: none;
    }
    .btn-primary-dark:hover { background: #000; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }

    .btn-outline-custom {
        background: transparent;
        border: 2px solid #e2e8f0;
        color: #475569;
    }
    .btn-outline-custom:hover { background: #f8fafc; border-color: #cbd5e1; color: #1a1a1a; }

    /* Floating decoration */
    .decoration {
        position: absolute;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(237,137,54,0.05) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        z-index: -1;
    }
</style>

<div class="success-wrapper">
    <div class="container d-flex justify-content-center">
        <div class="success-card">
            <div class="decoration" style="top: -50px; left: -50px;"></div>
            <div class="decoration" style="bottom: -50px; right: -50px;"></div>

            <div class="icon-circle">
                <i class="fa fa-check"></i>
            </div>

            <div class="order-id-badge">
                ORDER ID: #<?php echo $order_id; ?>
            </div>

            <h1 class="main-heading">Order Placed!</h1>
            <p class="sub-text">
                Shukriya! Aapka order receive ho gaya hai. <br>
                Hum jald hi aap se contact karenge aur aapki pasandida kitab <br> aap tak pohanch jayegi.
            </p>

            <div class="action-btns">
                <a href="index.php" class="btn btn-primary-dark">
                    <i class="fa fa-shopping-bag me-2"></i> Continue Shopping
                </a>
                <a href="dashboard.php" class="btn btn-outline-custom">
                    Track My Order
                </a>
            </div>

            <p class="mt-5 text-muted small">
                Need help? <a href="contact.php" class="text-dark fw-bold">Contact Support</a>
            </p>
        </div>
    </div>
</div>

<script>
    // Page load hote hi confetti chalao
    window.onload = function() {
        var duration = 3 * 1000;
        var end = Date.now() + duration;

        (function frame() {
            confetti({
                particleCount: 3,
                angle: 60,
                spread: 55,
                origin: { x: 0 },
                colors: ['#f39c12', '#1a1a1a', '#10b981']
            });
            confetti({
                particleCount: 3,
                angle: 120,
                spread: 55,
                origin: { x: 1 },
                colors: ['#f39c12', '#1a1a1a', '#10b981']
            });

            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
        }());
    };
</script>

<?php include 'footer.php'; ?>