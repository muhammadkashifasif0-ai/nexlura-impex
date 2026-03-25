<?php
session_start();
include 'includes/db.php'; 

// Agar cart khali hai to wapas shop par bhej dein
if(empty($_SESSION['cart'])){
    header("Location: shop.php");
    exit();
}

// Order Place karne ki logic
if(isset($_POST['place_order'])){
    $user_name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $total_price = mysqli_real_escape_string($conn, $_POST['total_price']);
    
    $order_date = date("Y-m-d H:i:s");
    
    $query = "INSERT INTO orders (user_name, email, phone, address, city, zip_code, total_price, order_status, order_date) 
              VALUES ('$user_name', '$email', '$phone', '$address', '$city', '$zip', '$total_price', 'Pending', '$order_date')";
    
    if(mysqli_query($conn, $query)){
        $last_id = mysqli_insert_id($conn); 
        unset($_SESSION['cart']); 
        
        echo "<script>
                alert('Success! Your Order ID is #$last_id.');
                window.location.href='track-order.php?id=$last_id';
              </script>";
        exit();
    } else {
        die("Connection Error: " . mysqli_error($conn));
    }
}

// Cart ka total calculation (Fixed Logic)
$total = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item){
        // ERROR FIX: Check if item is array (id, qty) or just a string ID
        $id = is_array($item) ? $item['id'] : $item;
        
        $id = mysqli_real_escape_string($conn, $id);
        $res = mysqli_query($conn, "SELECT price FROM products WHERE id='$id'");
        
        if($res && $r = mysqli_fetch_assoc($res)) {
            // Agar quantity system hai to multiply karein, warna direct add
            $qty = (is_array($item) && isset($item['qty'])) ? $item['qty'] : 1;
            $total += ($r['price'] * $qty);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout - Nexlura Impex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .checkout-card { border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.08); background: #fff; }
        .navbar { background: #1a1a1a !important; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #eee; }
        .btn-order { background: #000; color: #fff; border-radius: 12px; padding: 16px; font-weight: 700; width: 100%; border: none; transition: 0.4s; }
        .btn-order:hover { background: #333; transform: translateY(-3px); }
        .order-summary { background: #f8f9fa; border-radius: 15px; padding: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark p-3 mb-5">
    <div class="container text-center">
        <a class="navbar-brand fw-bold" href="index.php">NEXLURA IMPEX</a>
        <a href="shop.php" class="text-white text-decoration-none me-3">BACK TO STORE</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card checkout-card p-4 p-md-5">
                <form action="" method="POST">
                    <h3 class="fw-bold mb-4">Shipping Details</h3>
                    
                    <div class="mb-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Complete Delivery Address</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Zip Code</label>
                            <input type="text" name="zip" class="form-control" required>
                        </div>
                    </div>

                    <input type="hidden" name="total_price" value="<?php echo $total; ?>">

                    <div class="order-summary">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Amount</span>
                            <span class="h3 fw-bold">$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <button type="submit" name="place_order" class="btn btn-order mt-4">
                        CONFIRM & PLACE ORDER
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>