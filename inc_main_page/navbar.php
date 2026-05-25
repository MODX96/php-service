<div class="navbar">
  <div class="logo">Fix<span>Pro</span></div>
  <div class="nav-links">
    <a href="#">Home</a>
    <a href="#">Services</a>
    <a href="#">Bookings</a>

    <a href="login.php"><button class="nav-btn">Login / Sign Up</button> </a>
  </div>
</div>

<!-- LOCATION BAR -->
<div class="location-bar">
  📍 Delivering to: <span class="loc-text">New Delhi, 110001 ▾</span>
</div>

<!-- ===== HERO WITH BACKGROUND SLIDER ===== -->
<!-- 
  PHP mein convert karna ho toh:
  - Slide images ko database ya config file mein store karo
  - foreach loop se slides generate karo
  - Ya simply images folder mein rakho aur src badlo
-->
<div class="hero" id="hero">

  <!-- 3 Background Slides -->
  <div class="hero-slide active"></div>
  <div class="hero-slide"></div>
  <div class="hero-slide"></div>

  <!-- Blue overlay -->
  <div class="hero-overlay"></div>

  <!-- Text Content -->
  <div class="hero-content">
    <h1>Home Services, Made Simple</h1>
    <p>AC, TV, Geyser, Microwave, Oven &amp; more — Expert technicians at your door</p>
    
     <form action="" method="POST" class="search-bar">
      <input type="text" placeholder="Search for AC repair, TV service..." id="searchInput" name="search" />
      <button type="submit" name="search">Search</button>
      </form>
  </div>
  
</div>


  
  <!-- Dots Navigation -->
  <div class="hero-dots">
    <div class="dot active" onclick="goToSlide(0)"></div>
    <div class="dot" onclick="goToSlide(1)"></div>
    <div class="dot" onclick="goToSlide(2)"></div>
  </div>

</div>