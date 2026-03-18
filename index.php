<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" href="./images/logo.png" type="image/x-icon">
        <link rel="stylesheet" href="style.css" />
        <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700&display=swap" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
        <title>Glorious Clothing</title>
    </head>
    <body>
        <header>
            <nav>
                <div class="menu-icon">
                    <img src="./images/menu.png" alt="Menu" />
                </div>

                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </nav>
            <div class="logo">
                <img src=".\images\logo.png" alt="" />
            </div>

            <div class="rightside">
                <div class="icon search" id="searchIcon">
                    <img src="./images/search.png" alt="Search"/>
                </div>
                <div class="search-bar-container" id="searchBarContainer">
                    <input type="text" class="search-bar" placeholder="Search here..." />
                </div>
                <a href="cart.php">
                    <div class="icon bag">
                        <img src="./images/cart.png" alt="Cart" />
                    </div>
                </a>

                <div class="icon profile">
                    <img src="./images/people.png" alt="Profile" />
                </div>
            </div>

            <div class="overlay">
                <div class="menu-content">
                    <button class="close-btn">&times;</button>
                    <h2>Menu</h2>
                    <ul class="nav-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#shop">Shop</a></li>
                        <li><a href="#about-us">About Us</a></li>
                        <li><a href="#contact-us">Contact Us</a></li>
                    </ul>
                    <div class="rightside">
                        <div class="icon search">
                            <img src="./images/search.png" alt="Search" />
                        </div>
                        <div class="icon bag">
                            <img src="./images/cart.png" alt="Cart" />
                        </div>
                        <div class="icon profile">
                            <img src="./images/people.png" alt="Profile" />
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section>
            <div class="mid">
                <p>Urban Essentials</p>
                <h1>Where Style Meets TheStreet !</h1>
                <h2>Embrace your unique vibe with our Urban Essentials collection, featuring <br>
                graphic tees, oversized hoodie and versatile cargo pants perfect for every <br>
                move you make.</h2>

                <div class="box">
                    <p>View Collection</p>
                </div>
            </div>    
        </section>

        <section class="bg2">
            <div class="mid2">
                <h1>POPULAR</h1>
                <img src="./images/download.png" alt="">
            </div>

            <div class="products">
                <div class="product">
                    <img src="./images/p/p1.jpg" alt="Product 1">
                    <p class="stock-status in-stock">In stock</p>
                    <h3>Lorem Ipsum</h3>
                    <p class="price">$124.90</p>
                    <button>Add to Cart</button>
                </div>
                <div class="product">
                    <img src="./images/p/p20.jpg" alt="Product 1">
                        <p class="stock-status in-stock">In stock</p>
                        <h3>Lorem Ipsum</h3>
                        <p class="price">$124.90</p>
                        <button>Add to Cart</button>
                </div>
                <div class="product">
                    <img src="./images/p/p4.jpg" alt="Product 1">
                        <p class="stock-status out-of-stock">Out of stock</p>
                        <h3>Lorem Ipsum</h3>
                        <p class="price">$124.90</p>
                        <button disabled>Add to Cart</button>
                    </div>
                <div class="product selected">
                    <img src="./images/p/p25.jpg" alt="Product 1">
                        <p class="stock-status out-of-stock">Out of stock</p>
                        <h3>Lorem Ipsum</h3>
                        <p class="price">$124.90</p>
                        <button disabled>Add to Cart</button>
                </div>
                </div>

            <div class="vid">
                <video controls autoplay loop muted>
                    <source src="./images/p/video1.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="desc">
                <div class="des">
                    <img src="./images/fp1.jpg" alt="Description of image 1" class="desc-image">
                </div>
                <div class="des">
                    <img src="./images/fp2.jpg" alt="Description of image 2" class="desc-image">
                </div>
                <div class="des">
                    <img src="./images/fp3.jpg" alt="Description of image 3" class="desc-image">
                </div>
                <h1>Glorious Clothing brings you premium streetwear that blends bold designs, urban vibes, and everyday comfort. Redefine your style, own the streets, and stand out in every crowd.</h1>
            </div>
    

            <div class="container">
                <div class="product-grid">
                <div class="product-card">
                    <img src="./images/p/p5.jpg" alt="Blue and beige hoodie">
                    <p class="stock">In stock</p>
                    <h3>Lorem Ipsum</h3>
                    <p class="price">$124.90</p>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
                <div class="product-card">
                    <img src="./images/p/p10.jpg" alt="Patterned beanie">
                    <p class="stock">In stock</p>
                    <h3>Lorem Ipsum</h3>
                    <p class="price">$124.90</p>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
                <div class="product-card">
                    <img src="./images/p/p19.jpg" alt="Black pants">
                    <p class="stock">In stock</p>
                    <h3>Lorem Ipsum</h3>
                    <p class="price">$124.90</p>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
                <div class="product-card">
                    <img src="./images/p/p20.jpg" alt="Black and beige hoodie">
                    <p class="stock">In stock</p>
                    <h3>Lorem Ipsum</h3>
                    <p class="price">$124.90</p>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
                </div>

                <div class="hero">
                <p class="hero-text">
                    "Make a bold statement and rule the streets with streetwear that defines your unique style."
                </p>
                <a href="shop.php" style="text-decoration: none;">
                    <button class="shop-now">Shop Now →</button>
                </a>
                </div>
            </div> 


            <div class="about-container">
                <div class="logo-section">
                    <img src="./images/urban.jpg" alt="Glorious Clothing Logo" class="logo">
                </div>
                <div class="text-section">
                    <h2 class="about-title">ABOUT</h2>
                    <img src="./images/download.png" alt="">
                    <p class="about-description">
                        At Glorious Clothing, our mission is to empower individuals to express their unique style through bold, comfortable, and high-quality streetwear. We aim to create a community where fashion meets confidence, helping you stand out on every street corner.
                    </p>
                </div>
            </div>

            <div class="feature-section">
                <div class="feature-container">
                    <div class="feature">
                        <img src="./images/lock.png" alt="Secure Payments Icon" class="feature-icon">
                        <h3 class="feature-title">Secure Payments</h3>
                        <p class="feature-description">
                            Shop with confidence knowing that your transactions are safeguarded.
                        </p>
                    </div>
                    <div class="feature">
                        <img src="./images/free.png" alt="Free Shipping Icon" class="feature-icon">
                        <h3 class="feature-title">Free Shipping</h3>
                        <p class="feature-description">
                            Shopping with no extra charges – savor the liberty of complimentary shipping on every order.
                        </p>
                    </div>
                    <div class="feature">
                        <img src="./images/return.png" alt="Easy Return Icon" class="feature-icon">
                        <h3 class="feature-title">Easy Return</h3>
                        <p class="feature-description">
                            With our hassle-free Easy Returns, changing your mind has never been more convenient.
                        </p>
                    </div>
            </div>
    </div>

    <button id="scrollToTopBtn">
    <i class="fas fa-chevron-circle-up"></i>
        <span>Back to Top</span>
    </button>
        </section>


        <footer class="footer">
            <div class="footer-content">
                <div class="footer-logo">
                    <h2 class="footer-brand">
                        <img src="./images/logo.png" alt="">
                    </h2>
                </div>
                <div class="footer-contact">
                    <h3>Contact Us</h3>
                    <p>+63 928 874 8882</p>
                    <p>Email: <a href="mailto:gloriousc@gmail.com">gloriousc@gmail.com</a></p>
                </div>
                <div class="footer-location">
                    <h3>Store Location</h3>
                    <p>Box 565, Charlestown, Nevis, West Indies, Caribbean</p>
                    <div class="social-icons">
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
                        <a href="https://x.com" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://tiktok.com" target="_blank"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Copyright © 2024 Glorious Clothing. All Rights Reserved.</p>
            </div>
        </footer>

    </body>

    <script>
        const menuIcon = document.querySelector(".menu-icon");
        const overlay = document.querySelector(".overlay");
        const closeBtn = document.querySelector(".close-btn");

        menuIcon.addEventListener("click", () => {
            overlay.classList.add("show");
        }); 

        closeBtn.addEventListener("click", () => {
            overlay.classList.remove("show");
        });

        overlay.addEventListener("click", (e) => {
            if (e.target === overlay) {
                overlay.classList.remove("show");
            }
        });

        window.addEventListener("resize", () => {
            if (overlay.classList.contains("show") && window.innerWidth > 630) {
                overlay.classList.remove("show");
            }
        });
    
        const scrollToTopBtn = document.getElementById("scrollToTopBtn");
        window.onscroll = function () {
            if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
                scrollToTopBtn.style.display = "flex"; 
            } else {
                scrollToTopBtn.style.display = "none"; 
            }
        };
        
        scrollToTopBtn.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });

        document.addEventListener("DOMContentLoaded", () => {
            const searchIcon = document.getElementById("searchIcon");
            const searchBarContainer = document.getElementById("searchBarContainer");

            searchIcon.addEventListener("click", (e) => {
                e.stopPropagation(); 
                if (searchBarContainer.style.display === "none" || !searchBarContainer.style.display) {
                    searchBarContainer.style.display = "block"; 
                } else {
                    searchBarContainer.style.display = "none";
                }
            });

            document.addEventListener("click", (e) => {
                if (!searchBarContainer.contains(e.target) && e.target !== searchIcon) {
                    searchBarContainer.style.display = "none"; 
                }
            });

           
            searchBarContainer.addEventListener("click", (e) => {
                e.stopPropagation();
            });
        });


    </script>
</html>
