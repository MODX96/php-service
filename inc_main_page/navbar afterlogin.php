<div class="navbar">
  <div class="logo">Fix<span>Pro </span></div>
  <div class="nav-links">
    <a href="index after_login.php">Home</a>
    <a href="#">Services</a>
    <a href="#">Bookings</a>
   

    <a href="logout.php"><button class="nav-btn">Logout</button> </a>
  </div>
</div>

<!-- LOCATION BAR -->
<div class="location-bar">
  📍 Delivering to: <span class="loc-text">New Delhi, 110001 ▾</span>
</div>

<!-- ===== HERO WITH BACKGROUND SLIDER ===== -->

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
    <div class="search-bar">
      <input type="text" placeholder="Search for AC repair, TV service..." id="searchInput" />
      <button onclick="doSearch()">Search</button>
    </div>
  </div>

  <!-- Dots Navigation -->
  <div class="hero-dots">
    <div class="dot active" onclick="goToSlide(0)"></div>
    <div class="dot" onclick="goToSlide(1)"></div>
    <div class="dot" onclick="goToSlide(2)"></div>
  </div>

</div>