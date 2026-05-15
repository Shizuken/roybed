<?php
include 'db.php';
$result = mysqli_query($conn, "
SELECT g.*, 
           p.name_platform, 
           d.name_developer, 
           c.name_category
    FROM game g
    JOIN platform p ON g.id_platform = p.id_platform
    JOIN developer d ON g.id_developer = d.id_developer
    JOIN category c ON g.id_category = c.id_category
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROYBE - Your Gaming Site</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Cham:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>
        <a href="#" class="logo">ROYBE</a>
        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#product">Product</a>
            <a href="#contact-us">Contact Us</a>
        </nav>
        <div id="cart-icon">
            <i class="ri-shopping-bag-line"></i>
            <span class="cart-item-count"></span>
        </div>
    </header>
    <section class="home" id="home">
        <div class="home-content">
            <div class="text">
                <h1>
                    Your Experience is Our Top Priority
                </h1>
                <h3>
                    NO GAME NO LIFE
                </h3>
                <p>
                    Roybe is a platform dedicated to supporting game developers across Indonesia by connecting them with
                    gamers ranging from casual players to professionals. Our mission is to serve as a bridge between
                    developers of all skill levels, from beginners to experts, and the gaming community, fostering
                    collaboration, innovation, and growth within the industry.
                </p>
                <a href="#" class="btn">
                    Explore Our Game Collections!
                </a>
            </div>
            <div class="img">
                <img src="unravel-two.jpg" alt="">
            </div>
        </div>
    </section>
    <section class="product" id="product">
        <div class="cart">
            <h2 class="cart-title">Your Cart</h2>
            <div class="cart-content">
            </div>
            <div class="total">
                <div class="total-title">Total</div>
                <div class="total-price">$0</div>
            </div>
            <button class="btn-buy">Buy Now</button>
            <i class="ri-close-line" id="cart-close"></i>
        </div>
        <section class="shop">
            <h1 class="section-title">
                Our Game Collection
            </h1>

            <div class="product-content">
                <?php while ($game = mysqli_fetch_assoc($result)) { ?>
                    <div class="product-box">
                        <div class="img-box">
                            <img src="data:image/jpeg;base64,<?= base64_encode($game['image']); ?>" alt="">
                        </div>
                        <h2 class="product-title">
                           <?php echo $game['name_game']; ?>
                        </h2>
                        <div class="price-and-cart">
                            <span class="price">
                            $<?php echo $game['price']; ?>
                            </span>
                            <i class="ri-shopping-bag-line add-cart"></i>
                        </div>
                        <div class="info-product">
                            <h5 class="category">
                            Category: <?php echo $game['name_category']; ?>
                            </h5>
                            <h5 class="platform">
                            Platform: <?php echo $game['name_platform']; ?>
                            </h5>
                            <h5 class="developer">
                            By: <?php echo $game['name_developer']; ?>
                            </h5>

                        </div>
                    </div>
                <?php } ?>
            </div>

        </section>
    </section>
    <section class="contact-us" id="contact-us">
    </section>
    <section class="footer">
        <div class="social-media">
            <a href="https://www.instagram.com/neasafykree/?__d=11">
                <i class="ri-instagram-line"></i>
            </a>
            <a href="https://x.com/neasafykree">
                <i class="ri-twitter-x-line"></i>
            </a>
            <a href="www.facebook.com">
                <i class="ri-facebook-circle-line"></i>
            </a>
            <a href="https://www.linkedin.com/in/nisa-fikri-05432b2a7/">
                <i class="ri-linkedin-box-fill"></i>
            </a>
        </div>
        <div class="text">
            Copyright @ROYBE 2026 All Right Reserved
        </div>
    </section>
    <script src="script.js"></script>
</body>

</html>