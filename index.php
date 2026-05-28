<!DOCTYPE html>
<html lang="en">

<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Globetrot Trails India</title>
 <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
 <link rel="stylesheet" href="styles.css">
 <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body>
<!-- header section starts -->


<header>
   <a href="#" class="logo"><span>G</span>lobetrot <span>T</span>rails <span>I</span>ndia</a>
  
  <nav class="navbar" >
    <a href="#home">home</a>
    <a href="#book">book</a>
    <a href="#packages">packages</a>
    <a href="#services">services</a>
    <a href="#gallery">gallery</a>
    <a href="#review">review</a>
    <a href="#contact">contact</a>
    <a href="view_bookings.php">View My Booking</a>
  </nav>



  <div class="auth-links">
<div class="auth-container">
    <?php
    session_start();
    if (isset($_SESSION['user_id'])) {
        echo '<p class="welcome-msg">Welcome, <span>' . htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') . '</span></p>';
        echo '<div class="auth-links"><a href="logout.php">Logout</a></div>';
    } else {
        echo '<div class="auth-links"><a href="login.php">Login</a><a href="signup.php">Signup</a></div>';
    }
    ?>
</div>

</div>

</header>

<!-- header section ends    -->

<!-- login form container -->

<div class="login-form-container">

  <i class="fas fa-times" id="form-close"></i>

  <form action="">
    <h3>login</h3>
    <input type="email" class="box" placeholder="enter your email">
    <input type="password" class="box" placeholder="enter your password">
    <input type="submit" value="login now" class="btn">
    <input type="checkbox" id="remember">
    <label for="remember">remember me</label>
    <p>forget password? <a href="#">click here</a></p>
    <p>don't have an account? <a href="#">register now</a></p>
  </form>
</div>

<!-- home section starts -->

<section class="home" id="home">
  <div class="content">
    <h3>adventure is worthwhile</h3>
    <p>discover new places with us, adventure awaits</p>
    <a href="#" class="btn">discover more</a>
  </div>

  <div class="controls">
    <span class="vid-btn active" data-src="Images/vid-1.mp4"></span>
    <span class="vid-btn" data-src="Images/vid-2.mp4"></span>
    <span class="vid-btn" data-src="Images/vid-3.mp4"></span>
    <span class="vid-btn" data-src="Images/vid-4.mp4"></span>
    <span class="vid-btn" data-src="Images/vid-5.mp4"></span>
  </div>

  <div class="video-container">
    <video src="Images/vid-1.mp4" id="video-slider" loop autoplay muted></video>
  </div>

</section> -->

<!-- home section ends --> 


<!-- book section starts -->
<section class="book" id="book">
  <h1 class="heading">
    <span>b</span>
    <span>o</span>
    <span>o</span>
    <span>k</span>
    <span class="space"></span>
    <span>n</span>
    <span>o</span>
    <span>w</span>
  </h1>

  <div class="row">
    <div class="image">
      <img src="Images/book-img.svg" alt="Book Now">
    </div>
   <form id="bookingForm" action="book.php" method="POST">
    <!-- User Information -->
    <div class="inputBox">
        <h3>Your Name</h3>
        <input type="text" name="name" value="<?php echo $_SESSION['user_name'] ?? ''; ?>" readonly>
    </div>
    <div class="inputBox">
        <h3>Email</h3>
        <input type="email" name="email" value="<?php echo $_SESSION['user_email'] ?? ''; ?>" readonly>
    </div>
    <div class="inputBox">
        <h3>Phone</h3>
        <input type="text" name="phone" id="phone" placeholder="Enter your phone number" required>
    </div>

    <!-- Booking Details -->
    <div class="inputBox">
        <h3>Where To</h3>
        <select name="destination" required onchange="updatePackageDetails(this)">
            <option value="" disabled selected>Select Destination</option>
            <option value="Mumbai" data-price="8000">Mumbai - ₹5000</option>
            <option value="Goa" data-price="7000">Goa - ₹7000</option>
            <option value="Jammu and Kashmir" data-price="10000">Jammu and Kashmir - ₹10000</option>
            <option value="Assam" data-price="8500">Assam - ₹8500</option>
            <option value="Pondicherry" data-price="6000">Pondicherry - ₹6000</option>
            <option value="Kerala" data-price="9000">Kerala - ₹9000</option>
        </select>
    </div>
    <div class="inputBox">
        <h3>Package Amount</h3>
        <input type="text" id="packageAmount" value="₹0" readonly>
    </div>
    <div class="inputBox">
        <h3>How Many</h3>
        <input type="number" name="guests" id="guestCount" placeholder="Number of guests" required min="2" onchange="updateTotalCost()">
    </div>
    <div class="inputBox">
        <h3>Total Cost</h3>
        <input type="text" id="totalCostDisplay" value="₹0" readonly>
        <input type="hidden" name="total_cost" id="totalCost" value="0">
    </div>

    <!-- Dates -->
    <div class="inputBox">
        <h3>Arrivals</h3>
        <input type="date" name="arrival_date" required>
    </div>
    <div class="inputBox">
        <h3>Leaving</h3>
        <input type="date" name="leaving_date" required>
    </div>

    <!-- Separate buttons for Booking and Payment -->
    <button type="submit" class="btn" name="action" value="book">Book Now</button>

    <!-- Razorpay Payment Button -->
    <button type="button" class="btn" onclick="makePayment()">Pay & Book Now</button>

    <!-- Hidden Fields for Payment -->
    <input type="hidden" name="payment_id" id="payment_id">
</form>

  </div>
</section>

<script>
  // Global variable to store the package price
  let currentPrice = 0;

  // Updates package details based on the destination selected
  function updatePackageDetails(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    currentPrice = parseInt(selectedOption.getAttribute("data-price")) || 0;
    document.getElementById("packageAmount").value = `₹${currentPrice}`;
    updateTotalCost();
  }

  // Calculates total cost based on guests and package price
  function updateTotalCost() {
    const guestCount = parseInt(document.getElementById("guestCount").value) || 0;
    const totalCost = currentPrice * guestCount;
    document.getElementById("totalCost").value = `₹${totalCost}`;
  }
</script>

<!-- book section ends -->


<!-- packages section starts -->


<section class="packages" id="packages">

  <h1 class="heading">
    <span>p</span>
    <span>a</span>
    <span>c</span>
    <span>k</span>
    <span>a</span>
    <span>g</span>
    <span>e</span>
    <span>s</span>
  </h1>

  <div class="box-container">

    <div class="box">
      <img src="images/p1.jpg" alt="">
      <div class="content">
        <h3> <i class="fas fa-map-marker-alt"></i> mumbai </h3>
        <p>A 1-day tour in Mumbai costs around ₹2,000 to ₹3,500 per person, covering attractions like the Gateway of India, Marine Drive, and Elephanta Caves. The package often includes transport, sightseeing, and a guided experience of the city's vibrant culture.</p>
        <div class="stars">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="far fa-star"></i>
        </div>
        <div class="price"> ₹8,000 <span>₹12,500</span> </div>
        <a href="#book" class="btn">book now</a>
      </div>
    </div>

    <div class="box">
      <img src="images/p2.jpg" alt="">
      <div class="content">
        <h3> <i class="fas fa-map-marker-alt"></i> Goa </h3>
        <p>Discover the Portuguese heritage at Fort Aguada, admire the stunning Basilica of Bom Jesus, enjoy panoramic views from Chapora Fort, witness the cascading Dudhsagar Waterfalls, and unwind at the lively Baga Beach.</p>
        <div class="stars">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="far fa-star"></i>
        </div>
        <div class="price"> ₹7,000  <span>₹10,000</span> </div>
        <a href="#book" class="btn">book now</a>
      </div>
    </div>

    <div class="box">
      <img src="images/p3.jpg" alt="">
      <div class="content">
        <h3> <i class="fas fa-map-marker-alt"></i> Kerala </h3>
        <p>Explore the serene Alleppey Backwaters, lush Munnar Tea Gardens, scenic Kovalam Beach, and the majestic Athirappilly Waterfalls.</p>
        <div class="stars">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="far fa-star"></i>
        </div>
        <div class="price"> ₹9,000 <span>₹15,000</span> </div>
        <a href="#book" class="btn">book now</a>
      </div>
    </div>

    <div class="box">
      <img src="images/p4.jpg" alt="">
      <div class="content">
        <h3> <i class="fas fa-map-marker-alt"></i> Assam </h3>
        <p>Spot wildlife at Kaziranga National Park, cruise along the mighty Brahmaputra River, seek blessings at Kamakhya Temple, and witness the cultural richness of Majuli Island.</p>
        <div class="stars">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="far fa-star"></i>
        </div>
        <div class="price"> ₹8,500 <span>₹10,000</span> </div>
        <a href="#book" class="btn">book now</a>
      </div>
    </div>

    <div class="box">
      <img src="images/p5.jpg" alt="">
      <div class="content">
        <h3> <i class="fas fa-map-marker-alt"></i> Jammu and Kashmir </h3>
        <p>Witness the breathtaking beauty of Dal Lake with its floating shikaras, marvel at the snow-capped peaks of Gulmarg, experience the lush meadows of Pahalgam, soak in the serenity of Sonmarg’s glaciers, and admire the mesmerizing views of the Kashmir Valley from the Mughal Gardens.</p>
        <div class="stars">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="far fa-star"></i>
        </div>
        <div class="price"> ₹10,000 <span>₹17,000</span> </div>
        <a href="#book" class="btn">book now</a>
      </div>
    </div>

    <div class="box">
      <img src="images/p6.jpg" alt="">
      <div class="content">
        <h3> <i class="fas fa-map-marker-alt"></i> Pondicherry </h3>
        <p>Wander through the charming French Quarter, experience spiritual peace at Auroville, relax on Paradise Beach, and stroll along Promenade Beach.</p>
        <div class="stars">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="far fa-star"></i>
        </div>
        <div class="price">₹6,000<span>₹8,500</span> </div>
        <a href="book.php" class="btn" onclick="return checkLogin();">Book Now</a>

      </div>
    </div>

  </div>

</section>


<!-- packages section ends -->


<!-- services section starts -->
<section class="services" id="services">

  <h1 class="heading">
    <span>s</span>
    <span>e</span>
    <span>r</span>
    <span>v</span>
    <span>i</span>
    <span>c</span>
    <span>e</span>
    <span>s</span>
  </h1>

  <div class="box-container">

    <div class="box">
      <i class="fas fa-hotel"></i>
      <h3>Affordable Hotels</h3>
      <p>Find the best budget-friendly hotels that offer comfort, quality services, and great locations. Whether you're traveling solo or with family, we have options to suit your needs.</p>
    </div>

    <div class="box">
      <i class="fas fa-utensils"></i>
      <h3>Food and Drinks</h3>
      <p>Explore delicious cuisines and local specialties from around the world. From street food to fine dining, we guide you to the best places to eat and drink on your journey.</p>
    </div>

    <div class="box">
      <i class="fas fa-bullhorn"></i>
      <h3>Safety Guide</h3>
      <p>Stay informed with essential safety tips for travelers. Learn about local customs, emergency contacts, and how to navigate new destinations securely.</p>
    </div>

    <div class="box">
      <i class="fas fa-globe-asia"></i>
      <h3>Around the World</h3>
      <p>Discover breathtaking destinations across continents. Whether it’s serene beaches, historic landmarks, or vibrant cities, we help you plan your perfect adventure.</p>
    </div>

    <div class="box">
      <i class="fas fa-plane"></i>
      <h3>Fastest Travel</h3>
      <p>Get the latest tips on the quickest and most efficient ways to travel. From flights to high-speed trains, we help you save time and reach your destination faster.</p>
    </div>

    <div class="box">
      <i class="fas fa-hiking"></i>
      <h3>Adventures</h3>
      <p>Experience the thrill of adventure with exciting activities like hiking, scuba diving, skydiving, and more. Explore nature’s wonders and challenge yourself with unforgettable experiences.</p>
    </div>

</div>


<!-- services section ends -->

<!-- gallery section starts -->

<section class="gallery" id="gallery">

  <h1 class="heading">
    <span>g</span>
    <span>a</span>
    <span>l</span>
    <span>l</span>
    <span>e</span>
    <span>r</span>
    <span>y</span>
  </h1>

  <div class="box-container">

    <div class="box">
      <img src="images/p1.jpg" alt="">
      <div class="content">
        <h3>Gateway of India</h3>
        <p>The Gateway of India is a historic monument in Mumbai, built in 1924 to commemorate King George V’s visit. Overlooking the Arabian Sea, it is a major tourist attraction and a symbol of India's colonial</p>
              </div>
    </div>
    <div class="box">
      <img src="images/p2.jpg" alt="">
      <div class="content">
        <h3>Beaches of Goa</h3>
        <p>Goa is famous for its stunning beaches, offering a mix of relaxation, nightlife, and water sports. Popular beaches include Baga Beach, Calangute Beach , Anjuna Beach , Palolem Beach , and Colva Beach . Whether you're seeking adventure or tranquility, Goa’s beaches have something for everyone!
</p>
             </div>
    </div>
    <div class="box">
      <img src="images/p3.jpg" alt="">
      <div class="content">
        <h3>backwaters of Kerala</h3>
        <p>The backwaters of Kerala are a network of serene lakes, canals, and rivers, offering breathtaking landscapes and houseboat cruises. Popular backwater destinations include Alleppey, Kumarakom (bird sanctuary), Kollam (Ashtamudi Lake), and Kuttanad. </p>
             </div>
    </div>
    <div class="box">
      <img src="images/p4.jpg" alt="">
      <div class="content">
        <h3>Tea Hills</h3>
        <p>The tea hills of Assam are renowned for their vast, lush green tea plantations, producing some of the world’s finest Assam tea. Located mainly in Dibrugarh, Jorhat, and Tinsukia, these rolling hills offer scenic beauty, refreshing air, and tea estate tours.  </p>
             </div>
    </div>
    <div class="box">
      <img src="images/p5.jpg" alt="">
      <div class="content">
        <h3>Jammu and Kashmir</h3>
        <p>Jammu and Kashmir is known as "Paradise on Earth", offering breathtaking landscapes, snow-capped mountains, and serene valleys. Major attractions include Srinagar’s Dal Lake, Gulmarg’s ski resorts, Pahalgam’s lush meadows, and Vaishno Devi Temple in Jammu. </p>
             </div>
    </div>
    <div class="box">
      <img src="images/p6.jpg" alt="">
      <div class="content">
        <h3>Pondicherry</h3>
        <p>Pondicherry, also known as Puducherry, is a charming coastal town blending French colonial heritage with Indian culture.  The city is known for its vibrant cafés, colorful architecture, and spiritual ambiance, making it a perfect getaway for relaxation and exploration. </p>
              </div>
    </div>
    <div class="box">
      <img src="images/g1.jpg" alt="">
      <div class="content">
        <h3>Athirapally Waterfalls</h3>
        <p>Athirapally Waterfalls, often called the "Niagara of India," is Kerala's largest waterfall, cascading from 80 feet amidst lush greenery. Located in Thrissur district, it is a breathtaking sight, especially during the monsoon. Surrounded by the Sholayar forests.</p>
             </div>
    </div>
    <div class="box">
      <img src="images/g2.jpg" alt="">
      <div class="content">
        <h3>ajanta caves</h3>
        <p>Ajanta Caves, a UNESCO World Heritage Site in Maharashtra, India, are a collection of rock-cut Buddhist caves dating back to the 2nd century BCE to 6th century CE. Known for their exquisite paintings, sculptures, and murals, these caves depict Jataka tales, Buddhist teachings, and intricate carvings.  </p>
            </div>
    </div>
    <div class="box">
      <img src="images/g3.jpg" alt="">
      <div class="content">
        <h3>kaziranga national park</h3>
        <p>Kaziranga National Park, a UNESCO World Heritage Site in Assam, India, is famous for its one-horned rhinoceros, hosting the world's largest population of this species. Spanning over 430 sq. km, the park is home to diverse wildlifeand with its vast grasslands, wetlands, and safaris, Kaziranga offers an unforgettable experience for wildlife enthusiasts.</p>
              </div>
    </div>

  </div>

</section>


<!-- gallery section ends -->


<!-- review section starts  -->

<section class="review" id="review">

  <h1 class="heading">
    <span>r</span>
    <span>e</span>
    <span>v</span>
    <span>i</span>
    <span>e</span>
    <span>w</span>
  </h1>

  <div class="swiper-container review-slider">

    <div class="swiper-wrapper">

      <div class="swiper-slide">
        <div class="box">
          <img src="images/pr3.jpg" alt="">
          <h3>Rohan Sharma</h3>
          <p>I had an incredible experience traveling to Mumbai with Globetrot Trail India! 🌆 The trip was well-planned, covering iconic places like the Gateway of India, Marine Drive, and Juhu Beach. The hotel stay was comfortable, and the guide was knowledgeable. Mumbai’s street food was a delight, especially at Chowpatty and Mohammad Ali Road. Highly recommended for a smooth and memorable trip! ✈️</p>
          <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>  <!-- 5 stars -->
          </div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="box">
          <img src="images/pr2.jpg" alt="">
          <h3>Priya Iyer</h3>
          <p>Had a wonderful trip to Goa with Globetrot Trails India! 🏖️ From stunning beaches to vibrant nightlife, the itinerary was fantastic. The hotel was cozy, and transportation was smooth. I absolutely loved the water sports and authentic Goan seafood. However, I wish the tour included more offbeat places. Still, a great experience overall! 🌊</p>
          <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="far fa-star"></i>  <!-- 4 stars -->
          </div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="box">
          <img src="images/pr4.jpg" alt="">
          <h3>Amit Patel</h3>
          <p>The trip to Pondicherry was refreshing! 🌊✨ I loved exploring Auroville, the French Quarter, and Paradise Beach. The itinerary was decent, but I felt the schedule was a bit rushed. The stay was comfortable, and local food was delicious. Would love to explore more hidden gems next time! 💛</p>
          <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="far fa-star"></i>
            <i class="far fa-star"></i>  <!-- 3 stars -->
          </div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="box">
          <img src="images/pr1.jpg" alt="">
          <h3>Neha Desai</h3>
          <p>Assam was breathtaking with Globetrot Trails India! 🌿✨ I visited Kaziranga National Park, Majuli Island, and took a beautiful Brahmaputra cruise. The accommodations were clean, and the guide was very helpful. I only wish we had more time to explore local markets and culture. A must-visit for nature lovers! 🌍</p>
          <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="far fa-star"></i>  <!-- 4 stars -->
          </div>
        </div>
      </div>

    </div>

    <div class="swiper-pagination"></div>
</div>
</section>


<!-- review section ends -->

<!-- contact section starts -->
<section class="contact" id="contact">
  <h1 class="heading">
    <span>c</span>
    <span>o</span>
    <span>n</span>
    <span>t</span>
    <span>a</span>
    <span>c</span>
    <span>t</span>
  </h1>

  <div class="row">

    <div class="image">
      <img src="images/contact-img.svg" alt="">
    </div>

    <form action="contact_process.php" method="POST">
    <div class="inputBox">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
    </div>
    <div class="inputBox">
        <input type="text" name="phone" placeholder="Your Phone" required>
        <input type="text" name="subject" placeholder="Subject" required>
    </div>
    <textarea name="message" placeholder="Your Message" cols="30" rows="10" required></textarea>
    <input type="submit" class="btn" value="Send Message">
</form>
</div>

</section>

<!-- contact section ends -->

<!-- Floating Chatbot Icon -->
<div id="chatbot-icon" onclick="toggleChatbot()">
    💬
</div>

<!-- Chatbot Container -->
<div id="chatbot-container">
    <iframe src="chatbot.html" style="border:none; width:100%; height:100%;"></iframe>
</div>

<!-- footer section starts -->

<section class="footer">

  <div class="box-container">

    <div class="box">
      <h3>about us</h3>
      <p>Globetrot Trails India is a travel agency that specializes in organizing domestic tours, offering a variety of travel packages to cater to diverse preferences. Their domestic tours cover destinations such as Kerala, Goa, Assam and Kashmir, among others allowing travelers to experience the rich cultural and natural beauty of India. The agency emphasizes personalized services, aiming to create memorable journeys tailored to individual interests and budgets. </p>
    </div>
   
    <div class="box">
      <h3>quick links</h3>
      <a href="#home">home</a>
      <a href="#book">book</a>
      <a href="#packages">packages</a>
      <a href="#services">services</a>
      <a href="#gallery">gallery</a>
      <a href="#review">review</a>
      <a href="#contact">contact</a>
    </div>
    <div class="box">
      <h3>follow us</h3>
      <a href="#">facebook</a>
      <a href="#">instagram</a>
      <a href="#">twitter</a>
      <a href="#">linkedin</a>
    </div>
  </div>
  <h1 class="credit"> created by <span> Globetrot Trails India</span> | all rights reserved! </h1>
</section>
<!-- footer section ends -->

<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<!-- custom js file link -->
<script src="script.js"></script>
<script>
document.getElementById("bookNavLink").addEventListener("click", function(event) {
    event.preventDefault(); // Prevent default link behavior

    fetch("check_login.php") // Call PHP script to check session
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "not_logged_in") {
            alert("You must be logged in to book a trip!"); // Show alert
            window.location.href = "login.php"; // Redirect to login
        } else {
            window.location.href = "#book"; // Scroll to the booking section
        }
    })
    .catch(error => console.error('Error:', error));
});
</script>
<script>
var swiper = new Swiper(".review-slider", {
    loop: true,  // Enables continuous loop mode
    grabCursor: true, 
    spaceBetween: 20,
    autoplay: {
        delay: 3000, // Change slide every 3 seconds
        disableOnInteraction: false, // Keep autoplay even when user interacts
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});

// JavaScript to toggle the chatbot container visibility
function toggleChatbot() {
    const chatbotContainer = document.getElementById('chatbot-container');
    if (chatbotContainer.style.display === 'none' || chatbotContainer.style.display === '') {
        chatbotContainer.style.display = 'block'; // Show the chatbot container
    } else {
        chatbotContainer.style.display = 'none'; // Hide the chatbot container
    }
}


function updatePackageDetails(select) {
    let price = select.options[select.selectedIndex].getAttribute("data-price");
    document.getElementById("packageAmount").value = "₹" + price;
    updateTotalCost();
}

function updateTotalCost() {
    let price = parseInt(document.querySelector("select[name='destination']").selectedOptions[0].getAttribute("data-price")) || 0;
    let guests = parseInt(document.getElementById("guestCount").value) || 0;
    let total = price * guests;
    document.getElementById("totalCostDisplay").value = "₹" + total;
    document.getElementById("totalCost").value = total;
}

function makePayment() {
    let name = document.querySelector("input[name='name']").value;
    let email = document.querySelector("input[name='email']").value;
    let phone = document.getElementById("phone").value;
    let amount = parseInt(document.getElementById("totalCost").value) * 100; // Convert to paisa

    if (!phone || amount <= 0) {
        alert("Please fill all required fields and select a valid destination.");
        return;
    }

    var options = {
        "key": "rzp_test_S4soq8zyHQbOgI", // Replace with your Razorpay Key ID
        "amount": amount,
        "currency": "INR",
        "name": "Globetrot Trails India",
        "description": "Travel Booking Payment",
        "prefill": {
            "name": name,
            "email": email,
            "contact": phone
        },
        "handler": function (response) {
            document.getElementById("payment_id").value = response.razorpay_payment_id;
            document.getElementById("bookingForm").submit();
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp = new Razorpay(options);
    rzp.open();
}
</script>
</body>
</html>