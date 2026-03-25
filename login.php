<?php
session_start();
include 'includes/db.php';


if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

$user = mysqli_fetch_assoc($result);

$_SESSION['user'] = $user['name'];

echo "<script>alert('Login Successful');</script>";
echo "<script>window.location='index.php';</script>";

}
else{

echo "<script>alert('Invalid Email or Password');</script>";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login - Nexlura Impex</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="icon" type="image/png" href="assets/images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5" style="max-width:500px;">

<h2 class="text-center">Login</h2>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-dark w-100">
Login
</button>

</form>

<p class="text-center mt-3">
Don't have an account? <a href="register.php">Register</a>
</p>

</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>