<?php
session_start();
include 'includes/db.php';

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn,$query);

$product = mysqli_fetch_assoc($result);

// ADD TO CART CODE
if(isset($_POST['add_to_cart'])){

    $id = $_GET['id'];

    $_SESSION['cart'][] = $id;

    echo "<script>alert('Product Added to Cart');</script>";

}
?>

<!DOCTYPE html>
<html>
<head>

<title><?php echo $product['name']; ?></title>

<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="assets/images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/png" href="assets/images/favicon.png">


<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">Nexlura Impex</a>

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="shop.php">Shop</a>
</li>

<li class="nav-item">
<a class="nav-link" href="cart.php">Cart</a>
</li>

</ul>

</div>

</nav>

<!-- PRODUCT DETAILS -->

<div class="container mt-5">

<div class="row">

<div class="col-md-6">

<img src="assets/images/<?php echo $product['image']; ?>" class="img-fluid">

</div>

<div class="col-md-6">

<h2><?php echo $product['name']; ?></h2>

<h4>$<?php echo $product['price']; ?></h4>

<p><?php echo $product['description']; ?></p>

<!-- ADD TO CART FORM -->

<form method="POST">

<button type="submit" name="add_to_cart" class="btn btn-dark btn-lg">
Add to Cart
</button>

</form>

</div>

</div>

</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>