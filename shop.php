<?php
session_start();
include 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop - Nexlura Impex</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #000000;
            --accent-color: #ff3e00; 
            --bg-light: #ffffff;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-light);
            color: #000;
        }

        /* --- NAVBAR MATCHING HOME --- */
        .navbar { background: #1a1a1a !important; padding: 12px 0; }
        .navbar-brand { font-weight: 800; font-size: 1.4rem; color: #fff !important; }
        .nav-link { color: #ccc !important; font-weight: 500; }
        .nav-link:hover { color: #fff !important; }

        .search-container .form-control { border-radius: 5px 0 0 5px; border: none; width: 200px; }
        .search-container .btn-search { border-radius: 0 5px 5px 0; background: #fff; border: none; padding: 7px 15px; font-weight: 600; }

        /* --- SHOP HEADER --- */
        .shop-banner {
            background: #f8f8f8;
            padding: 60px 0;
            margin-bottom: 40px;
            border-bottom: 1px solid #eee;
        }
        .shop-banner h2 { font-family: 'Syncopate', sans-serif; font-weight: 700; letter-spacing: -1px; }

        /* --- CATEGORY FILTERS --- */
        .filter-btn {
            border: 1px solid #ddd;
            color: #555;
            border-radius: 30px;
            padding: 8px 22px;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 5px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .filter-btn:hover, .filter-btn.active {
            background: var(--primary-color);
            color: #fff;
            border-color: var(--primary-color);
        }

        /* --- PRODUCT CARDS --- */
        .product-card {
            border: none;
            transition: 0.4s;
            margin-bottom: 30px;
        }
        .img-container {
            background: #f6f6f6;
            padding: 30px;
            position: relative;
            overflow: hidden;
            aspect-ratio: 1/1;
            display: flex;
            align-items: center;
        }
        .product-card img {
            width: 100%;
            transition: 0.5s ease;
            mix-blend-mode: multiply;
        }
        .product-card:hover img { transform: scale(1.1); }
        
        .product-info { padding: 15px 0; }
        .product-info h6 { 
            font-weight: 700; 
            font-size: 0.95rem; 
            margin-bottom: 5px; 
            text-transform: uppercase;
        }
        .product-price { color: #666; font-weight: 500; font-size: 0.9rem; }

        .quick-add {
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            background: #000;
            color: #fff;
            text-align: center;
            padding: 10px;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }
        .product-card:hover .quick-add { bottom: 0; }

        @media (max-width: 768px) {
            .search-container { width: 100%; margin-top: 10px; }
            .col-6 { padding: 5px; } /* Mobile grid tight */
        }

        

    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">Nexlura Impex</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3 active" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link nav-track text-white" href="track-order.php">
                        <i class="bi bi-truck me-2"></i>Track Order
                    </a>
                </li>
            </ul>
            <form class="d-flex ms-lg-4 search-container" action="shop.php" method="GET">
                <input class="form-control" type="search" placeholder="Search..." name="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                <button class="btn-search" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>

<div class="shop-banner text-center">
    <div class="container">
        <h2>EXPLORE COLLECTION</h2>
        <p class="text-muted">High-performance gear for elite athletes.</p>
        
        <div class="mt-4">
            <a href="shop.php" class="filter-btn <?php echo !isset($_GET['category']) ? 'active' : ''; ?>">All</a>
            <a href="shop.php?category=Running" class="filter-btn <?php echo (@$_GET['category']=='Running') ? 'active' : ''; ?>">Running</a>
            <a href="shop.php?category=Sports" class="filter-btn <?php echo (@$_GET['category']=='Sports') ? 'active' : ''; ?>">Sports</a>
            <a href="shop.php?category=Casual" class="filter-btn <?php echo (@$_GET['category']=='Casual') ? 'active' : ''; ?>">Casual</a>
            <a href="shop.php?category=Training" class="filter-btn <?php echo (@$_GET['category']=='Training') ? 'active' : ''; ?>">Training</a>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <?php
        // Logic for Search and Category
        $query = "SELECT * FROM products";
        if(isset($_GET['search'])) {
            $s = mysqli_real_escape_string($conn, $_GET['search']);
            $query .= " WHERE name LIKE '%$s%'";
        } elseif(isset($_GET['category'])) {
            $cat = mysqli_real_escape_string($conn, $_GET['category']);
            $query .= " WHERE category='$cat'";
        }

        $result = mysqli_query($conn, $query);
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)){
            ?>
            <div class="col-lg-3 col-md-4 col-6">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        <a href="product.php?id=<?php echo $row['id']; ?>" class="quick-add">VIEW PRODUCT</a>
                    </div>
                    <div class="product-info">
                        <h6><?php echo $row['name']; ?></h6>
                        <span class="product-price">$<?php echo $row['price']; ?></span>
                    </div>
                </div>
            </div>
            <?php 
            }
        } else {
            echo "<div class='col-12 text-center py-5'><p class='text-muted'>No products found matching your criteria.</p></div>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>