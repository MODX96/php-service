<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Service — FixPro</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assetcss/booking_css.css">
<style>

</style>
</head>
<body>

<?php
 session_start();
 require('phpquery/phpconn.php');
 require('phpquery/booking_input.php');
 
 ?>


<?php 


if(isset($_GET["booking"])){                                      
$book=$_GET["booking"];
$sql="SELECT * FROM services WHERE id='$book' ";
// Execute the SQL query
$result = mysqli_query($conn, $sql);
// Process the result set
if (mysqli_num_rows($result) > 0) {
  // Output data of each row
 while($row = mysqli_fetch_assoc($result)) {?>

  <!-- NAVBAR  -->
 <div class="navbar">
  <a href="index after_login.php" class="logo">Fix<span>Pro </span></a>
  <a href="logout.php" class="back-btn">Logout</a>
  <a href="index after_login.php" class="back-btn">← Wapas Jaao</a>


 </div>
<!-- NAVBAR BOOKING END HERE -->

<!-- HERO STRIP -->

<!-- PHP say service name, icon, price yahan aayega -->
 <div class="hero-strip">
  <div class="hero-inner">
    <div class="service-badge"> <img src="images/<?php echo $row['Icon'];?>" style="width:50px; height:50px "> </div>
    <div class="hero-text">
      <h1><?php echo $row['Name'];?></h1>
      <p>Professional technicians • Same day service • Warranty included</p>
    </div>
    <div class="price-tag">
      <div class="amount"><?php echo $row['base_price'];?></div>
      <small>onwards</small>
    </div>
  </div>
 </div>
<!-- yaha name icon wagera end hora hai  -->
<!-- MAIN -->

<!--  MAIN data yaha hai  -->
 <div class="main">

  <!-- LEFT — FORM -->
  <div class="form-card">
    <div class="card-title">Booking Details</div>

  
    <form action="" method="POST">

      <!-- DATE -->
      <div class="input-group">
        <label>📅 Service Date *</label>
        <input type="date" name="booking_date" required />
      </div>

      <!-- TIME SLOTS -->
      <div class="input-group">
        <label>🕐 Time Slot *</label>
        <div class="time-slots">
          <div class="time-slot" onclick="selectTime(this, 'Morning (8AM-12PM)')">
            <span class="slot-icon">🌅</span>
            Morning<br><small>8AM – 12PM</small>
          </div>
          <div class="time-slot" onclick="selectTime(this, 'Afternoon (12PM-4PM)')">
            <span class="slot-icon">☀️</span>
            Afternoon<br><small>12PM – 4PM</small>
          </div>
          <div class="time-slot" onclick="selectTime(this, 'Evening (4PM-8PM)')">
            <span class="slot-icon">🌆</span>
            Evening<br><small>4PM – 8PM</small>
          </div>
        </div>
        <!-- PHP: is hidden input ki value DB mein jaayegi -->
        <input type="hidden" name="booking_time" id="timeHidden" />
       
      </div>

      <!-- ADDRESS -->
      <div class="input-group">
        <label>📍 Service Address *</label>
        <textarea name="address" placeholder="Ghar ya office ka pura address likho..." required></textarea>
      </div>

      <!-- NOTE -->
      <div class="input-group">
        <label>📝 Special Note (Optional)</label>
        <input type="text" name="note" placeholder="Koi khaas baat jo technician ko batani ho..." />
      </div>

      <!-- PHP: name="book_now" submit button ko PHP mein isset() se pakdega -->
      <button type="submit" name="book_now" class="submit-btn" onclick="return validateForm()">
        🔒 Booking Confirm 
      </button>
        
    </form>
  </div>

  <!-- RIGHT — SIDEBAR -->
  <div class="sidebar">

    <!-- USER INFO -->
    <!-- php session bana k naam aur etc -->
  
    <div class="info-card">
      <div class="card-title">User Details </div>
      <div class="user-info">
        <div class="user-avatar">A</div>
        <div>
          <div class="user-name"><?php echo $_SESSION['login'];?></div>
          <div class="user-email"><?php echo $_SESSION['Name'];?></div>
        </div>
      </div>
    </div>

    <!-- SERVICE INCLUDES -->
    <div class="info-card">
      <div class="card-title">Service Includes</div>
      <div class="feature-item"><div class="feature-icon">✅</div> Professional technician</div>
      <div class="feature-item"><div class="feature-icon">🛡️</div> 30-day service warranty</div>
      <div class="feature-item"><div class="feature-icon">⚡</div> Same day service available</div>
      <div class="feature-item"><div class="feature-icon">💳</div> Pay after service</div>
    </div>

    <!-- PRICE SUMMARY -->
   
    <div class="info-card">
      <div class="card-title">Price Summary</div>
      <div class="summary-row">
        <span>Service Charge</span>
        <span><?php echo $row['base_price'];?></span>
      </div>
      <div class="summary-row">
        <span>Visit Charge</span>
        <span>FREE</span>
      </div>
      <div class="summary-row">
        <span>GST (18%)</span>
        <span>₹90</span>
      </div>
      <div class="summary-total">
        <span>Total</span>
        <span>₹589 onwards</span>
      </div>
    </div>

  </div>
 </div>
 <!-- MAIN data yaha khatam hora hai   -->
<?php }
 } 
else{
  echo "0 results";
}

}
?>
<script>
 // Time slot select
 function selectTime(el, time) {
  document.querySelectorAll('.time-slot').forEach(function(s){
    s.classList.remove('selected');
  });
  el.classList.add('selected');
  document.getElementById('timeHidden').value = time;
 }

 // Validate before submit
 function validateForm() {
  var time = document.getElementById('timeHidden').value;
  if(!time){
    alert('⚠️ Select your time slot!');
    return false;
  }
  return true;
 }
</script>

</body>
</html>