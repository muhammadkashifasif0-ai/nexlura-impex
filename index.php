<?php
session_start();
include 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nexlura Impex | Elite Sportswear</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #000000;
            --accent-color: #ff3e00; 
            --bg-light: #ffffff;
            --soft-gray: #f8f9fa;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-light);
            color: #000;
            overflow-x: hidden;
        }
        
        html { scroll-behavior: smooth; }

     /* --- NAVBAR MATCHING HOME --- */
        .navbar { background: #1a1a1a !important; padding: 12px 0; }
        .navbar-brand { font-weight: 800; font-size: 1.4rem; color: #fff !important; }
        .nav-link { color: #ccc !important; font-weight: 500; }
        .nav-link:hover { color: #fff !important; }

        .search-container .form-control { border-radius: 5px 0 0 5px; border: none; width: 200px; }
        .search-container .btn-search { border-radius: 0 5px 5px 0; background: #fff; border: none; padding: 7px 15px; font-weight: 600; }

        /* --- HERO SECTION --- */
        #nexluraHero { height: 90vh; overflow: hidden; }
        .carousel-item { height: 90vh; background-size: cover; background-position: center; }
        
        /* Background Zoom Animation */
        .carousel-item.active { animation: zoomBg 20s infinite alternate; }
        @keyframes zoomBg { from { transform: scale(1); } to { transform: scale(1.15); } }

        .carousel-item::before {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(to right, rgba(0,0,0,0.85), transparent); 
        }

        .carousel-caption { text-align: left; left: 10%; bottom: 20%; z-index: 10; }
        .hero-tagline { font-family: 'Syncopate', sans-serif; font-size: 0.85rem; letter-spacing: 6px; color: var(--accent-color); text-transform: uppercase; font-weight: 700; margin-bottom: 20px; display: block; }
        
        .carousel-caption h1 {
            font-family: 'Syncopate', sans-serif;
            font-size: clamp(2.5rem, 6vw, 5.5rem);
            font-weight: 700; line-height: 1.1; margin-bottom: 40px;
            overflow: hidden;
        }

        .reveal-text {
            display: block; transform: translateY(100%);
            animation: revealUp 1s cubic-bezier(0.77, 0, 0.175, 1) forwards;
        }
        @keyframes revealUp { to { transform: translateY(0); } }

        .btn-hero { background: #fff; color: #000; padding: 16px 50px; font-weight: 800; text-decoration: none; transition: 0.5s; display: inline-block; letter-spacing: 2px; }
        .btn-hero:hover { background: var(--accent-color); color: #fff; transform: translateY(-5px); box-shadow: 0 10px 30px rgba(255, 62, 0, 0.3); }

        /* --- MODERN PRODUCT CARDS (MODIFIED) --- */
        .product-card { border: none; background: transparent; transition: 0.4s ease; }
        .img-wrapper { 
            background: var(--soft-gray); 
            padding: 35px; 
            overflow: hidden; 
            position: relative; 
            aspect-ratio: 1/1; 
            display: flex; 
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            transition: 0.4s ease;
        }
        
        /* Modern Hover: Tilt khatam, Smooth Scale aur Subtle Float shuru */
        .product-card img { 
            max-width: 90%; 
            transition: 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94); 
            mix-blend-mode: multiply; 
        }
        
        .product-card:hover .img-wrapper { background: #f0f0f0; }
        .product-card:hover img { 
            transform: scale(1.1) translateY(-10px); /* Sirf scale aur halka sa upar */
        }
        
        .view-btn { 
            position: absolute; bottom: -60px; left: 0; width: 100%; 
            background: #000; color: #fff; text-align: center; padding: 15px; 
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1); text-decoration: none; font-size: 0.8rem; font-weight: 800; 
        }
        .product-card:hover .view-btn { bottom: 0; }

        /* --- BENTO GRID --- */
        .bento-grid { display: grid; grid-template-columns: repeat(12, 1fr); grid-template-rows: repeat(2, 320px); gap: 20px; }
        .bento-item { position: relative; overflow: hidden; background: var(--soft-gray); border-radius: 20px; }
        .bento-large { grid-column: span 7; grid-row: span 2; }
        .bento-small { grid-column: span 5; grid-row: span 1; }
        .bento-item img { width: 100%; height: 100%; object-fit: contain; padding: 40px; transition: 0.9s cubic-bezier(0.4, 0, 0.2, 1); }
        .bento-item:hover img { transform: scale(1.08); }
        .bento-overlay {
            position: absolute; bottom: 30px; left: 30px;
            background: #000; color: #fff; padding: 10px 22px;
            font-family: 'Syncopate', sans-serif; font-size: 0.8rem; font-weight: 700;
            clip-path: polygon(0 0, 100% 0, 90% 100%, 0% 100%);
        }

        @media (max-width: 992px) {
            .bento-grid { display: flex; flex-direction: column; }
            .bento-item { height: 400px; }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="index.php" style="font-family: 'Syncopate'; letter-spacing: 2px;">NEXLURA</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3 active" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="login.php">Login</a></li>
                <li class="nav-item">
                    <a class="nav-link nav-track text-white px-3" href="track-order.php">
                        <i class="bi bi-truck me-2"></i>Track Order
                    </a>
                </li>
            </ul>

            <form class="d-flex ms-lg-4 search-container" action="shop.php" method="GET">
                <input class="form-control" type="search" placeholder="Search..." name="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                <button class="btn-search" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <div class="ms-lg-3 mt-3 mt-lg-0">
                <a href="admin/index.php" class="btn btn-outline-light rounded-pill px-4 py-1 fw-bold" style="font-size: 0.75rem; border: 2px solid rgba(255,255,255,0.5);">
                    <i class="bi bi-shield-lock me-1"></i> ADMIN
                </a>
            </div>
        </div>
    </div>
</nav>
            
          

<div id="nexluraHero" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
    <div class="carousel-inner">
        <div class="carousel-item active" style="background-image: url('assets/images/hero2.jpg');">
            <div class="carousel-caption">
                <span class="hero-tagline" data-aos="fade-right">Exhibition 2026</span>
                <h1>
                    <span class="reveal-text">LIMITLESS</span>
                    <span class="reveal-text" style="animation-delay: 0.2s;">PERFORMANCE</span>
                </h1>
                <div data-aos="fade-up" data-aos-delay="600">
                    <a href="shop.php" class="btn-hero">SHOP COLLECTION</a>
                </div>
            </div>
        </div>
        <div class="carousel-item" style="background-image: url('assets/images/hero1.jpg');">
            <div class="carousel-caption">
                <span class="hero-tagline">Elite Gear</span>
                <h1>
                    <span class="reveal-text">BUILT FOR</span>
                    <span class="reveal-text" style="animation-delay: 0.2s;">VICTORY</span>
                </h1>
                <div data-aos="fade-up" data-aos-delay="600">
                    <a href="shop.php" class="btn-hero">EXPLORE</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
        <div>
            <h6 class="text-danger fw-bold mb-0">TOP PICKS</h6>
            <h2 style="font-family: 'Syncopate'; font-weight:700;">HOT SELLING</h2>
        </div>
        <a href="shop.php" class="text-black fw-bold text-decoration-none border-bottom border-2 border-dark pb-1">VIEW ALL</a>
    </div>

    <div class="row">
        <?php
        $query = "SELECT * FROM products LIMIT 4";
        $result = mysqli_query($conn, $query);
        $delay = 100;
        if($result && mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
        ?>
        <div class="col-lg-3 col-md-6 col-6 mb-5" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
            <div class="product-card">
                <div class="img-wrapper">
                    <img src="assets/images/<?php echo $row['image']; ?>" class="img-fluid">
                    <a href="product.php?id=<?php echo $row['id']; ?>" class="view-btn">QUICK VIEW</a>
                </div>
                <div class="mt-4 text-center">
                    <h6 class="fw-bold mb-1" style="letter-spacing: 0.5px;"><?php echo $row['name']; ?></h6>
                    <p class="text-muted small mb-0">$<?php echo $row['price']; ?></p>
                </div>
            </div>
        </div>
        <?php 
            $delay += 150; 
            }
        } 
        ?>
    </div>
</div>

<div class="container mt-5 mb-5 pb-5">
    <div class="mb-5" data-aos="fade-right">
        <h2 style="font-family: 'Syncopate'; font-weight:700;">CATEGORIES</h2>
    </div>
    <div class="bento-grid">
        <a href="shop.php" class="bento-item bento-large" data-aos="zoom-in">
            <img src="assets/images/background.png">
            <div class="bento-overlay">SPORTS GEAR</div>
        </a>
        <a href="shop.php" class="bento-item bento-small" data-aos="fade-left" data-aos-delay="200">
            <img src="assets/images/background1.png">
            <div class="bento-overlay">LIFESTYLE</div>
        </a>
        <a href="shop.php" class="bento-item bento-small" data-aos="fade-left" data-aos-delay="400">
            <img src="assets/images/background2.png">
            <div class="bento-overlay">TRAINING</div>
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({ duration: 1000, once: false, mirror: true });

    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNavbar');
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });

    const heroCarousel = document.getElementById('nexluraHero');
    heroCarousel.addEventListener('slid.bs.carousel', function () {
        AOS.refresh();
    });
</script>

</body>
</html>