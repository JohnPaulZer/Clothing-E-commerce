<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" href="./images/logo.png" type="image/x-icon">
        <link rel="stylesheet" href="style2.css" />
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
                <img src=".\images\blogo.png" alt="" />
            </div>

            <div class="rightside">
            <div class="icon search" id="searchIcon">
                <img src="./images/bsearch.png" alt="Search"/>
            </div>
            <div class="search-bar-container" id="searchBarContainer">
                <input type="text" class="search-bar" placeholder="Search here..." />
            </div>
                <a href="cart.php">
                    <div class="icon bag">
                        <img src="./images/bcart.png" alt="Cart" />
                    </div>
                </a>

                <div class="icon profile">
                    <img src="./images/bpeople.png" alt="Profile" />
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
            <div class="breadcrumb-section">
                <div class="bg3">
                    <p>Home > Shop > Cart > Checkout</p>
                </div>
            </div>

        <button id="scrollToTopBtn">
            <i class="fas fa-chevron-circle-up"></i>
            <span>Back to Top</span>
        </button>

        <div class="checkout-section">
            <div class="checkout-form">
                <h2>Checkout</h2>

                <form>
                    <div class="section">
                        <h3>Contact Information</h3>
                        <div class="form-group">
                            <label for="full-name">Full Name <span>*</span></label>
                            <input type="text" id="full-name" required />
                        </div>
                        <div class="form-group">
                            <label for="contact-number">Contact Number <span>*</span></label>
                            <input type="text" id="contact-number" required />
                        </div>
                    </div>
                    <div class="section">
                        <h3>Address Information</h3>
                        <div class="form-group">
                            <label for="country">Country/Region <span>*</span></label>
                            <input type="text" id="country" required />
                        </div>
                        <div class="form-group">
                            <label for="street-address">Street Address <span>*</span></label>
                            <input type="text" id="street-address" required />
                        </div>
                        <div class="form-group">
                            <label for="town-city">Town/City <span>*</span></label>
                            <input type="text" id="town-city" required />
                        </div>
                        <div class="form-group">
                            <label for="state-country">State/Country <span>*</span></label>
                            <input type="text" id="state-country" required />
                        </div>
                        <div class="form-group">
                            <label for="postcode">Postcode/Zip <span>*</span></label>
                            <input type="text" id="postcode" required />
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span>*</span></label>
                            <input type="email" id="email" required />
                        </div>
                    </div>
                    <div class="section">
                        <h3>Additional Information</h3>
                        <textarea placeholder="Additional notes"></textarea>
                    </div>
                </form>
            </div>

            <div class="order-summary">
                <h3>Your Order</h3>
                <ul class="order-items">
                    <li>
                        <img src="./images/p/p1.jpg" alt="Product 1" />
                        <div class="item-details">
                            <p>Lorem ipsum x1</p>
                            <p>Category: Jacket</p>
                            <p>Size: Medium</p>
                        </div>
                        <p class="price">₱200.00</p>
                    </li>
                    <li>
                        <img src="./images/p/p2.jpg" alt="Product 2" />
                        <div class="item-details">
                            <p>Lorem ipsum x1</p>
                            <p>Category: Jacket</p>
                            <p>Size: Medium</p>
                        </div>
                        <p class="price">₱200.00</p>
                    </li>
                    <li>
                        <img src="./images/p/p3.jpg" alt="Product 2" />
                        <div class="item-details">
                            <p>Lorem ipsum x1</p>
                            <p>Category: Jacket</p>
                            <p>Size: Medium</p>
                        </div>
                        <p class="price">₱200.00</p>
                    </li>
                </ul>
                <div class="totals">
                    <p>Subtotal: <span>₱2000.00</span></p>
                    <p>Shipping: <span>₱50.00</span></p>
                    <p class="total">Total: <span>₱2000.00</span></p>
                </div>
                <button class="place-order">Place Order</button>
            </div>
        <div>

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
