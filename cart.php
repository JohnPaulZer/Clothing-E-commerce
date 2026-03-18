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
                    <p>Home > Shop > Cart</p>
                </div>
            </div>

            <div class="cart-container">
        <div class="cart-items">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="./images/p/p1.jpg" alt="Product">
                                <div>
                                    <p class="product-title">Lorem Ipsum</p>
                                    <p class="product-cate">Category: Jacket</p>
                                    <p class="product-size">Size: Medium</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn">-</button>
                                <input type="number" value="1" min="1">
                                <button class="quantity-btn">+</button>
                            </div>
                        </td>
                        <td class="price">₱200.00</td>
                        <td>
                        <button class="delete-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="./images/p/p2.jpg" alt="Product">
                                <div>
                                    <p class="product-title">Lorem Ipsum</p>
                                    <p class="product-cate">Category: Jacket</p>
                                    <p class="product-size">Size: Medium</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn">-</button>
                                <input type="number" value="1" min="1">
                                <button class="quantity-btn">+</button>
                            </div>
                        </td>
                        <td class="price">₱200.00</td>
                        <td>
                        <button class="delete-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="./images/p/p3.jpg" alt="Product">
                                <div>
                                    <p class="product-title">Lorem Ipsum</p>
                                    <p class="product-cate">Category: Jacket</p>
                                    <p class="product-size">Size: Medium</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn">-</button>
                                <input type="number" value="1" min="1">
                                <button class="quantity-btn">+</button>
                            </div>
                        </td>
                        <td class="price">₱200.00</td>
                        <td>
                        <button class="delete-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="cart-summary">
            <h3>Summary</h3>
            <table>
                <tr>
                    <td>3 items</td>
                    <td>₱2000.00</td>
                </tr>
                <tr>
                    <td>Shipping</td>
                    <td>₱50.00</td>
                </tr>
                <tr>
                    <td>Subtotal</td>
                    <td>₱2000.00</td>
                </tr>
                <tr>
                    <td><strong>Total</strong></td>
                    <td><strong class="total-price">₱2000.00</strong></td>
                </tr>
            </table>
            <a href="check.php" style="text-decoration: none;">
                <button class="checkout-btn">Proceed to Checkout</button>
            </a>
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
