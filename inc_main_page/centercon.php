<?php 
include 'phpquery/phpconn.php';
?>

<!-- TRUST STRIP -->

 <div class="trust-strip">
  <div class="trust-item"><div class="trust-num">50K+</div><div class="trust-label">Happy Customers</div></div>
  <div class="trust-item"><div class="trust-num">1200+</div><div class="trust-label">Expert Technicians</div></div>
  <div class="trust-item"><div class="trust-num">4.8★</div><div class="trust-label">Average Rating</div></div>
  <div class="trust-item"><div class="trust-num">30 Min</div><div class="trust-label">Avg Response Time</div></div>
 </div>

<!-- TRUST STRIP END HERE -->

<!-- SERVICES ICONS -->

<div class="section">
  <div class="section-title">Our Services</div>
  <div class="section-sub">Tap karo aur book karo — wahi din service</div>
  <div class="services-grid">
    <div class="service-card" onclick="filterCards('AC')">
      <div class="service-icon" style="background:#e3f0ff;">❄️</div>
      <h3>AC Service</h3><p>Repair &amp; Cleaning</p>
    </div>
    <div class="service-card" onclick="filterCards('TV')">
      <div class="service-icon" style="background:#fff3e0;">📺</div>
      <h3>TV Repair</h3><p>LED, OLED, Smart TV</p>
    </div>
    <div class="service-card" onclick="filterCards('Geyser')">
      <div class="service-icon" style="background:#fce4ec;">🚿</div>
      <h3>Geyser</h3><p>Repair &amp; Installation</p>
    </div>
    <div class="service-card" onclick="filterCards('Microwave')">
      <div class="service-icon" style="background:#f3e5f5;">📡</div>
      <h3>Microwave</h3><p>All Brands</p>
    </div>
    <div class="service-card" onclick="filterCards('Oven')">
      <div class="service-icon" style="background:#e8f5e9;">🍞</div>
      <h3>Oven / OTG</h3><p>Repair &amp; Service</p>
    </div>
    <div class="service-card" onclick="filterCards('Washing')">
      <div class="service-icon" style="background:#e0f7fa;">🧺</div>
      <h3>Washing Machine</h3><p>Fully / Semi Auto</p>
    </div>
  </div>
</div>

<!-- SERVICE ICONS END HERE -->
 



<!-- BOOKING SECTION -->



<div class="section" style="background:#f5f6fa; padding-top: 8px;">
  <div class="section-title">Book a Service</div>
  <div class="section-sub" id="filterLabel">Sabhi services dekh rahe hain</div>

 <div class="booking-grid" id="bookingGrid">
  <?php 
  $sql=" SELECT * FROM  services";
// Execute the SQL query
$result = mysqli_query($conn, $sql);

// Process the result set
if (mysqli_num_rows($result) > 0) {
  // <!-- // Output data of each row -->
   while($row = mysqli_fetch_assoc($result)) {?>

  <!--   AC SERVICE  -->
    <div class="booking-card" data-cat="<?php echo $row['category'];?>">
      <div class="booking-header">
        <div class="bk-icon"><img src="images/<?php echo $row['Icon'];?>" style="height: 50px; width: 50px;"></div>
        <div class="bk-info">
          <h4><?php echo $row['Name'];?></h4><p><?php echo $row['category'];?></p>
          <div class="bk-rating">4.8 ★ <span>(2.3k reviews)</span></div>
        </div>
      </div>
      <div class="booking-body">
        <div class="features">
          <div class="feature">Deep cleaning + gas check</div>
          <div class="feature">45-min service</div>
          <div class="feature">30-day warranty</div>
        </div>
        <div class="price-row">
          <div class="price"><?php echo $row["base_price"];?> <small>onwards</small></div>
          <button class="book-btn" onclick="window.location.href='login.php', alert('Login first') " id="bookbtn">Book Now</button>
        </div>
      </div>
    </div>
  <!--   AC service  CARD YAHA KHATAM HAI  -->


  
 <?php }
 }
  else {
  echo "0 results";
}
   
 ?>


</div>

</div>

<!-- BOOKING SECTION END HERE -->

<!-- booking section orginal data jo first time banaya tha hardcode  -->
   <!--  AC REPAIR CARD YAHA SAY START HAI   -->
    <!-- <div class="booking-card" data-cat="AC">
      <div class="booking-header">
        <div class="bk-icon" style="background:#e3f0ff;">🔧</div>
        <div class="bk-info">
          <h4>AC Repair</h4><p>All brands supported</p>
          <div class="bk-rating">4.7 ★ <span>(1.8k reviews)</span></div>
        </div>
      </div>
      <div class="booking-body">
        <div class="features">
          <div class="feature">Diagnosis + repair</div>
          <div class="feature">Gas refilling if needed</div>
          <div class="feature">60-day warranty</div>
        </div>
        <div class="price-row">
          <div class="price">₹399 <small>onwards</small></div>
          <button class="book-btn" onclick="bookService('AC Repair')">Book Now</button>
        </div>
      </div>
    </div> -->
  <!-- AC REPAIR CARD YAHA KHATAM HAI  -->

  <!--  TV REPAIR CARD YAHA SAY START HAI   -->
    <!-- <div class="booking-card" data-cat="TV">
      <div class="booking-header">
        <div class="bk-icon" style="background:#fff3e0;">📺</div>
        <div class="bk-info">
          <h4>TV Repair</h4><p>LED, OLED, Smart TV</p>
          <div class="bk-rating">4.6 ★ <span>(980 reviews)</span></div>
        </div>
      </div>
      <div class="booking-body">
        <div class="features">
          <div class="feature">Panel &amp; motherboard repair</div>
          <div class="feature">Same-day service</div>
          <div class="feature">30-day warranty</div>
        </div>
        <div class="price-row">
          <div class="price">₹299 <small>onwards</small></div>
          <button class="book-btn" onclick="bookService('TV Repair')">Book Now</button>
        </div>
      </div>
    </div> -->
  <!--   TV REPAIR CARD YAHA KHATAM HAI  -->

  <!--  GEYSER REPAIR CARD YAHA SAY START HAI   -->

    <!-- <div class="booking-card" data-cat="Geyser">
      <div class="booking-header">
        <div class="bk-icon" style="background:#fce4ec;">🚿</div>
        <div class="bk-info">
          <h4>Geyser Repair</h4><p>All brands &amp; types</p>
          <div class="bk-rating">4.7 ★ <span>(1.1k reviews)</span></div>
        </div>
      </div>
      <div class="booking-body">
        <div class="features">
          <div class="feature">Heating element check</div>
          <div class="feature">Thermostat repair</div>
          <div class="feature">45-day warranty</div>
        </div>
        <div class="price-row">
          <div class="price">₹349 <small>onwards</small></div>
          <button class="book-btn" onclick="bookService('Geyser Repair')">Book Now</button>
        </div>
      </div>
    </div> -->
  <!--  GEYSER REPAIR CARD YAHA SAY KHATAM HAI   -->

  <!--  MICROWAVE CARD YAHA SAY HAI  -->
    <!-- <div class="booking-card" data-cat="Microwave">
      <div class="booking-header">
        <div class="bk-icon" style="background:#f3e5f5;">📡</div>
        <div class="bk-info">
          <h4>Microwave Repair</h4><p>Solo, Grill &amp; Convection</p>
          <div class="bk-rating">4.5 ★ <span>(640 reviews)</span></div>
        </div>
      </div>
      <div class="booking-body">
        <div class="features">
          <div class="feature">All brands supported</div>
          <div class="feature">Magnetron replacement</div>
          <div class="feature">30-day warranty</div>
        </div>
        <div class="price-row">
          <div class="price">₹279 <small>onwards</small></div>
          <button class="book-btn" onclick="bookService('Microwave Repair')">Book Now</button>
        </div>
      </div>
    </div> -->
  <!--  MICROWAVE CARD YAHA SAY END HAI  -->

  <!--  OVEN  REPAIR YAHA SAY  -->
    <!-- <div class="booking-card" data-cat="Oven">
      <div class="booking-header">
        <div class="bk-icon" style="background:#e8f5e9;">🍞</div>
        <div class="bk-info">
          <h4>Oven / OTG Repair</h4><p>All sizes &amp; brands</p>
          <div class="bk-rating">4.6 ★ <span>(430 reviews)</span></div>
        </div>
      </div>
      <div class="booking-body">
        <div class="features">
          <div class="feature">Heating coil replacement</div>
          <div class="feature">Timer &amp; thermostat fix</div>
          <div class="feature">30-day warranty</div>
        </div>
        <div class="price-row">
          <div class="price">₹249 <small>onwards</small></div>
          <button class="book-btn" onclick="bookService('Oven Repair')">Book Now</button>
        </div>
      </div>
    </div> -->

  <!-- OVEN REPAIR SAYHA END HAI  -->

  <!--  WASHING MACHINE YAHA END HAI  -->
    <!-- <div class="booking-card" data-cat="Washing">
      <div class="booking-header">
        <div class="bk-icon" style="background:#e0f7fa;">🧺</div>
        <div class="bk-info">
          <h4>Washing Machine Repair</h4><p>Fully &amp; Semi-Automatic</p>
          <div class="bk-rating">4.7 ★ <span>(1.5k reviews)</span></div>
        </div>
      </div>
      <div class="booking-body">
        <div class="features">
          <div class="feature">Motor &amp; drum repair</div>
          <div class="feature">PCB troubleshooting</div>
          <div class="feature">45-day warranty</div>
        </div>
        <div class="price-row">
          <div class="price">₹399 <small>onwards</small></div>
          <button class="book-btn" onclick="bookService('Washing Machine Repair')">Book Now</button>
        </div>
      </div>
    </div> -->
  <!--  WASHING MACHINE REPAIR YAHA END HAI  -->

<!-- <!-hard code data end here-  --> 