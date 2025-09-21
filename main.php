<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Pancit Canton</title>
</head>
<body>

    <form action="logout.php" method="post" style="display:none" id="logoutForm">
    </form>

    <div class="main-container">

        <div class="sidenav">.
            <div class="side-links">
                
                <div class="profile-icon">
                        <img src="assets/profile.png" alt="">
                </div>
                <div class="out">
                <a class="nav-links" href="#" onclick="document.getElementById('logoutForm').submit(); return false;    ">Log Out</a>
                <a class="nav-links" href="logs.php">History Log</a>
                </div>
          
            </div>
        </div>

        <div class="main">

            <h1>
            <img id="logo" src="assets/logo.png" alt="">    
            FRAG HEADS</h1>

            <div class="header">
            <div class="links">
            <a class="nav-links" href="#">Blog</a>
            <a class="nav-links" href="#">Best Sellers</a>
            <a class="nav-links" href="#">Promos</a>
            <a id="checkout-bloom" class="nav-links" href="your_cart.php">Your Cart / Checkout</a>
            </div>
            </div>

            <div class="display-container">

            <div class="product">
             <div class="p-image">
                <img src="assets/CreedAv.png" alt="">
            </div>
                <div class="description">
                    <h3>Creed Aventus</h3>
                    <div class="buy-section">
                    <h2><b>PHP 1000</b></h2>
                    <span>

                        <form action="test_cart.php" method="get">

                        <input type="hidden" name="form_id" value="Scent01">
                        <input type="hidden" name="product_id" value="1">
                        <input type="hidden" name="product_name" value="Creed Aventus">
                        <input type="hidden" name="product_price" value="1000">
                        <button type="submit">Add to Cart</button>

                         </form>

                    </span>
                    </div>
                </div>
            </div>

             <div class="product">
            <div class="p-image">
                <img src="assets/DiorS.jpg" alt="">
            </div>
            <h3>Dior Sauvage</h3>
            <div class="buy-section">
                    <h2><b>PHP 2000</b></h2>
                    <span>
                    
                    <form action="test_cart.php" method="get">

                    <input type="hidden" name="form_id" value="Scent02">
                    <input type="hidden" name="product_id" value="1">
                    <input type="hidden" name="product_name" value="Dior Sauvage">
                    <input type="hidden" name="product_price" value="2000">
                    <button type="submit">Add to Cart</button>
                    </form>


                    </span>
                    </div>
             </div>

             <div class="product">
            <div class="p-image">
            <img src="assets/1M.jpg" alt="">
            </div>
            <h3>1 Million</h3>
            <div class="buy-section">
                    <h2><b>PHP 3000</b></h2>
                    <span>
                    <span>
                    
                    <form action="test_cart.php" method="get">
                    <input type="hidden" name="form_id" value="Scent03">
                    <input type="hidden" name="product_name" value="1 Million">
                    <input type="hidden" name="product_price" value="3000">
                    <button type="submit">Add to Cart</button>
                    </form>


                    </span>
                    </span>
                    </div>
            </div>
        
        <div class="product">
            <div class="p-image">
                <img src="assets/DolceOne.jpg" alt="">
            </div>
            <h3>Dolce Gabbana The One</h3>
            <div class="buy-section">
                        <h2><b>PHP 4000</b></h2>
                        <span>
                    
                    <form action="test_cart.php" method="get">
                    <input type="hidden" name="form_id" value="Scent04">
                    <input type="hidden" name="product_name" value="Dolce Gabbana The One">
                    <input type="hidden" name="product_price" value="4000">
                    <button type="submit">Add to Cart</button>
                    </form>


                    </span>
                    </div>
        </div>

        <div class="product">
            <div class="p-image">
                <img src="assets/Eros.jpg" alt="">
            </div>
            <h3>Versace Eros</h3>
            <div class="buy-section">
                    <h2><b>PHP 5000</b></h2>
                    <span>
                    
                    <form action="test_cart.php" method="get">
                    <input type="hidden" name="form_id" value="Scent05">
                    <input type="hidden" name="product_name" value="Versace Eros">
                    <input type="hidden" name="product_price" value="5000">
                    <button type="submit">Add to Cart</button>
                    </form>


                    </span>
                    </div>
             </div>

             <div class="product">
            <div class="p-image">
                <img src="assets/ysl.jpg" alt="">
            </div>
            <h3>Yves Saint Laurent Y</h3>
            <div class="buy-section">
                    <h2><b>PHP 6000</b></h2>
                    <span>
                    
                    <form action="test_cart.php" method="get">
                    <input type="hidden" name="form_id" value="Scent06">
                    <input type="hidden" name="product_name" value="Yves Saint Laurent Y">
                    <input type="hidden" name="product_price" value="6000">
                    <button type="submit">Add to Cart</button>
                    </form>


                    </span>
                    </div>
             </div>
          </div>

           

        </div>

        <footer>

        <div class="footer-main">

        <div class="company-name">
            <h2>FRAG HEADS</h2>
            <p>per·fume
                <br>
                [ˈpərˌfyo͞om, ˌpərˈfyo͞om]
                <br> 
                a fragrant liquid typically made from essential oils extracted from flowers 
                <br>
                and spices, used to impart a pleasant smell to one's body or clothes:</p>
        </div>

       

        <div class="contact">
            <h4>CONTACT</h4>
            <p>Address: SM bacolod North Wing</p>
            <p>FragHeads101@gamil.com</p>
            <p>+63 985838554 </p>

        </div>

    

        </div>

        <div class="footer-last">
            <p>© 2024 Frag Heads</p>
        </div>

        </footer>
    </div>
</body>
</html>

