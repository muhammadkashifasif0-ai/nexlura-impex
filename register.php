<?php
include 'includes/db.php';

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = "INSERT INTO users (name,email,password)
VALUES ('$name','$email','$password')";

mysqli_query($conn,$query);

echo "<script>alert('Registration Successful');</script>";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register - Nexlura Impex</title>

<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="assets/images/favicon.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container mt-5" style="max-width:500px;">

<h2 class="text-center">Create Account</h2>

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="register" class="btn btn-dark w-100">
Register
</button>

</form>

</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>