<?php
session_start();
include 'includes/db.php'; 

// Remove Product Logic
if(isset($_GET['remove'])){
    $remove_id = $_GET['remove'];
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key => $value){
            // Error solve: Check if value is array or string
            $current_id = is_array($value) ? $value['id'] : $value;
            if($current_id == $remove_id){
                unset($_SESSION['cart'][$key]);
                break; 
            }
        }
    }
    header("Location: cart.php");
    exit(); // Always use exit after header
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - Nexlura Impex</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --accent-color: #ff3e00; }
        body { font-family: 'Inter', sans-serif; background-color: #fff; }
        .navbar { background: #1a1a1a !important; padding: 12px 0; }
        .navbar-brand { font-weight: 800; font-size: 1.4rem; color: #fff !important; }
        .cart-header { font-family: 'Syncopate', sans-serif; font-weight: 700; margin-top: 50px; margin-bottom: 30px; }
        .table { border-radius: 8px; overflow: hidden; }
        .table thead { background: #f8f9fa; }
        .btn-checkout { background: #000; color: #fff; border-radius: 0; padding: 12px 30px; font-weight: 700; text-decoration: none; transition: 0.3s; display: inline-block; }
        .btn-checkout:hover { background: var(--accent-color); color: #fff; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">Nexlura Impex</a>
        <div class="ms-auto">
            <a href="shop.php" class="text-white text-decoration-none me-3">Continue Shopping</a>
        </div>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <h2 class="cart-header">SHOPPING BAG</h2>

    <div class="row">
        <div class="col-lg-8">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    if(!empty($_SESSION['cart'])){
                        foreach($_SESSION['cart'] as $item){
                            // Error solve: Extract ID if item is an array
                            $id = is_array($item) ? $item['id'] : $item;
                            
                            // Security: Sanitize ID
                            $safe_id = mysqli_real_escape_string($conn, $id);
                            $query = "SELECT * FROM products WHERE id='$safe_id'";
                            $result = mysqli_query($conn, $query);
                            
                            if($result && $row = mysqli_fetch_assoc($result)){
                                $total += $row['price'];
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="assets/images/<?php echo $row['image']; ?>" width="60" class="me-3" style="background:#f4f4f4;">
                                <span class="fw-bold"><?php echo $row['name']; ?></span>
                            </div>
                        </td>
                        <td>$<?php echo $row['price']; ?></td>
                        <td class="text-center">
                            <a href="cart.php?remove=<?php echo $id; ?>" class="text-danger text-decoration-none small fw-bold">REMOVE</a>
                        </td>
                    </tr>
                    <?php } } } else { ?>
                    <tr><td colspan="3" class="text-center py-5">Your cart is empty.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 bg-light p-4">
                <h5 class="fw-bold mb-4">ORDER SUMMARY</h5>
                <div class="d-flex justify-content-between mb-3">
                    <span>Subtotal</span>
                    <span>$<?php echo $total; ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span>Shipping</span>
                    <span class="text-success">FREE</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold h4">$<?php echo $total; ?></span>
                </div>
                <?php if($total > 0){ ?>
                    <a href="checkout.php" class="btn btn-checkout w-100 text-center">PROCEED TO CHECKOUT</a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php if(file_exists('includes/footer.php')) include 'includes/footer.php'; ?>
</body>
</html>