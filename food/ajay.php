<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
   
    <header>
        <div class="logo">
            <img src="logo.png" >
             
     </div>
        <nav>
     
            <ul>
                <div class="head">

                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="reservations.php">Reservations</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="contact.php">Contact</a></li>
        </div>
            </ul>
        </nav>
        <div class="login">
                 <button>Login</button>
        </div>
    </header>

    <section class="hero">
        <img src="img2.jpg" alt="Restaurant Interior">
        
        <div class="hero-text">
            
        <h2>Welcome to </h2>
        <h1>Tasty Fast Food</h1>
        <div class="b2">
            <button>view menu</button>
        </div>
        </div>
    </section>
  <div class="bg">
    <section class="about">
        <h2>About Us</h2>
        <p>At Tasty Fast Food  we pride ourselves on serving delicious meals made from the freshest ingredients. Our chefs are dedicated to providing an unforgettable dining experience.</p>
        <img src="img3.png" alt="Restaurant Interior">
    </section>

    <section class="specialties">
        <h2>Our Specialties</h2>
        <div class="dishes">
          <!-- php code -->
            <?php
            $dishes = [
                ["name" => "Dish 1", "description" => "ALL IN ONE PIZZA", "price" => "299Rs", "image" => "img4.jpg"],
                ["name" => "Dish 2", "description" => "GARLIC SANDWICH", "price" => "149Rs", "image" => "img5.jpg"],
                ["name" => "Dish 3", "description" => "SPICY BURGER", "price" => "219Rs", "image" => "img6.jpg"],
            ];

            foreach ($dishes as $dish) {
                echo '<div class="dish">';
                echo '<img src="' . $dish["image"] . '" alt="' . $dish["name"] . '" width="300" height="200">';
                echo '<h3>' . $dish["name"] . '</h3>';
                echo '<p>' . $dish["description"] . '</p>';
                echo '<p class="price">' . $dish["price"] . '</p>';
                echo '</div>';
            }
            ?>
        </div>
        <a href="menu.php" class="button">See Full Menu</a>
    </section>

    <section class="testimonials">
        <h2>REVIEWS</h2>
        <blockquote>
            <p>"The food was amazing! I can't wait to come back!"</p>
            <cite>- Happy Customer</cite>
        </blockquote>
    </section>

    <section class="newsletter">
        <h2>Stay Updated!</h2>
        <p>Sign up for our newsletter to receive the latest news and exclusive offers.</p>
        <form action="subscribe.php" method="post">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit">Subscribe</button>
        </form>
    </section>
          </div>
    <!-- footer section -->
    <footer class="footer">
    <div class="footer-content">
      <div class="footer-logo">
        <img src="logo.png" alt="Agriculture Logo">
        <p>Fast Food Solutions</p>
      </div>
      
      <div class="footer-links">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="#">Home</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Menu</a></li>

          <li><a href="#">Contact</a></li>
        </ul>
      </div>

      <div class="footer-social">
        <h3>Follow Us</h3>
        <ul>
          <li><a href="#" target="_blank">Facebook</a></li>
          <li><a href="#" target="_blank">Twitter</a></li>
          <li><a href="#" target="_blank">Instagram</a></li>
          <li><a href="#" target="_blank">LinkedIn</a></li>
        </ul>
      </div>
      
      <div class="footer-contact">
        <h3>Contact Us</h3>
        <p>Email: info@fastfoodsolutions.com</p>
        <p>Phone: +123 456 789</p>
        <p>Address: KADI HOSTEL</p>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 Fast Food Solutions. All Rights Reserved.</p>
    </div>
  </footer>
</body>
</html>