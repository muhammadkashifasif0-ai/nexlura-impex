<?php
session_start();
include 'includes/db.php';

$order_details = null;
$search_id = "";

if(isset($_GET['id'])){
    $search_id = mysqli_real_escape_string($conn, $_GET['id']);
} elseif(isset($_POST['order_id'])){
    $search_id = mysqli_real_escape_string($conn, $_POST['order_id']);
}

if($search_id != ""){
    $query = "SELECT * FROM orders WHERE id='$search_id'";
    $result = mysqli_query($conn, $query);
    $order_details = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order - Nexlura Impex</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        
        /* Premium Black Nav Bar as per your requirement */
        .track-nav { 
            background: #1a1a1a; /* Deep Black */
            padding: 18px 0; 
            border-bottom: 1px solid #333;
        }
        .brand-text { 
            color: #fff; 
            font-weight: 800; 
            font-size: 1.4rem; 
            text-decoration: none; 
            letter-spacing: -1px;
        }
        .continue-link { 
            color: #fff; 
            text-decoration: none; 
            font-size: 0.95rem; 
            font-weight: 500;
            transition: 0.3s;
        }
        .continue-link:hover { opacity: 0.7; color: #fff; }

        /* Card Styling */
        .track-card { border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.06); background: #fff; }
        
        /* Stepper Styling */
        .stepper { display: flex; justify-content: space-between; position: relative; margin: 40px 0; }
        .stepper::before { content: ""; position: absolute; top: 18px; left: 0; right: 0; height: 2px; background: #eee; z-index: 1; }
        .step { position: relative; z-index: 2; text-align: center; width: 33.33%; }
        .step-icon { width: 38px; height: 38px; border-radius: 50%; background: #eee; display: inline-flex; align-items: center; justify-content: center; color: #999; margin-bottom: 10px; }
        
        .step.active .step-icon { background: #000; color: #fff; }
        .step.completed .step-icon { background: #198754; color: #fff; }
        .step-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #aaa; }
        .step.active .step-label { color: #000; }
        
        .order-info-box { background: #fafafa; border-radius: 12px; padding: 20px; border: 1px solid #f0f0f0; height: 100%; }
        .status-badge-lg { font-size: 1rem; padding: 10px 25px; border-radius: 50px; letter-spacing: 1px; }
    </style>
</head>
<body>

<nav class="track-nav">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="index.php" class="brand-text">Nexlura Impex</a>
        <a href="shop.php" class="continue-link">
            Continue Shopping <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card track-card p-4 p-md-5">
                <div class="text-center mb-5">
                    <h3 class="fw-bold">Track Shipment</h3>
                    <p class="text-muted small">Enter your order details to see real-time updates</p>
                </div>

                <form action="" method="POST" class="mb-5">
                    <div class="input-group mb-3 shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 ps-4"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="order_id" class="form-control border-0 p-3" value="<?php echo $search_id; ?>" placeholder="Order ID (e.g. 6)" required>
                        <button name="track" class="btn btn-dark px-5 fw-bold" type="submit">TRACK</button>
                    </div>
                </form>

                <?php if($order_details){ 
                    $status = $order_details['order_status'];
                    $display_date = !empty($order_details['order_date']) ? $order_details['order_date'] : 
                                   (!empty($order_details['created_at']) ? $order_details['created_at'] : date("Y-m-d"));

                    $step1 = "active"; $step2 = ""; $step3 = "";
                    if($status == 'Shipped') { $step1 = "completed"; $step2 = "active"; }
                    if($status == 'Delivered') { $step1 = "completed"; $step2 = "completed"; $step3 = "active"; }
                ?>

                    <div class="order-result">
                        <div class="stepper">
                            <div class="step <?php echo $step1; ?>">
                                <div class="step-icon"><i class="bi bi-box-seam"></i></div>
                                <div class="step-label">Processing</div>
                            </div>
                            <div class="step <?php echo $step2; ?>">
                                <div class="step-icon"><i class="bi bi-truck"></i></div>
                                <div class="step-label">Shipped</div>
                            </div>
                            <div class="step <?php echo $step3; ?>">
                                <div class="step-icon"><i class="bi bi-house-check"></i></div>
                                <div class="step-label">Delivered</div>
                            </div>
                        </div>

                        <div class="row g-4 mt-4">
                            <div class="col-md-6">
                                <div class="order-info-box">
                                    <h6 class="text-muted small fw-bold text-uppercase mb-3">Order Info</h6>
                                    <p class="mb-1"><strong>ID:</strong> #<?php echo $order_details['id']; ?></p>
                                    <p class="mb-1"><strong>Name:</strong> <?php echo $order_details['user_name']; ?></p>
                                    <p class="mb-0"><strong>Date:</strong> <?php echo date('d M, Y', strtotime($display_date)); ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="order-info-box">
                                    <h6 class="text-muted small fw-bold text-uppercase mb-3">Shipping To</h6>
                                    <p class="mb-1 small"><?php echo $order_details['address']; ?>, <?php echo $order_details['city']; ?></p>
                                    <p class="mb-0"><strong>Phone:</strong> <?php echo $order_details['phone']; ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <span class="badge bg-dark status-badge-lg">
                                STATUS: <?php echo strtoupper($status); ?>
                            </span>
                        </div>
                    </div>

                <?php } elseif($search_id != "") { ?>
                    <div class="alert alert-light border text-center rounded-pill">
                        <i class="bi bi-exclamation-circle me-2"></i> Order ID not found.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>