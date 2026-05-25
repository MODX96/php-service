<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FixPro - Home Services</title>
  <link rel="stylesheet" href="assetcss/style.css">
</head>

<body>

  <!-- navbar -->
  <?php
  session_start();
  include 'inc_main_page/navbar afterlogin.php';
  include 'phpquery/phpconn.php';
  include'phpquery/checker.php';
// print_r($_SESSION);  

  ?>

  <!-- navbar end here -->


  <!-- CENTER CONTENT START HERE  -->
  <?php include 'inc_main_page/centercon_afterlogin.php';  ?>
  <!-- CENTER CONTENT END HERE -->

  <!-- FOOTER -->
  <?php include 'inc_main_page/footer.php' ?>
  <!-- FOOTER END HERE -->





  <!-- ===================== JAVASCRIPT ===================== -->
  <script>
    /* ---- HERO SLIDER ---- */
    /*
      PHP mein convert karna ho toh:
      - Ye images array PHP config ya database se aayega
      - JS code same rahega, sirf images array change hoga
    */
    var slides = document.querySelectorAll('.hero-slide');
    var dots = document.querySelectorAll('.dot');
    var current = 0;
    var timer;

    // Image URLs — apni khud ki photos se replace karo PHP project mein
    // Folder structure: /images/hero1.jpg, hero2.jpg, hero3.jpg
    var heroImages = [
      'https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=1400&q=80',
      'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1400&q=80',
      'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=1400&q=80'
    ];

    // Set background images via JS (easier to manage)
    slides.forEach(function(slide, i) {
      slide.style.backgroundImage = "url('" + heroImages[i] + "')";
    });

    function goToSlide(n) {
      slides[current].classList.remove('active');
      dots[current].classList.remove('active');
      current = n;
      slides[current].classList.add('active');
      dots[current].classList.add('active');
      resetTimer();
    }

    function nextSlide() {
      goToSlide((current + 1) % slides.length);
    }

    function resetTimer() {
      clearInterval(timer);
      timer = setInterval(nextSlide, 8000); // 8 seconds
    }

    // Auto-start
    timer = setInterval(nextSlide, 8000);

    /* ---- FILTER ---- */
    function filterCards(cat, tabEl) {
      var cards = document.querySelectorAll('.booking-card');
      var label = document.getElementById('filterLabel');
      cards.forEach(function(c) {
        c.style.display = (cat === 'all' || c.dataset.cat === cat) ? 'block' : 'none';
      });
      label.textContent = cat === 'all' ? 'Sabhi services dekh rahe hain' : cat + ' services filter kiye gaye';
      document.querySelectorAll('.tab').forEach(function(t) {
        t.classList.remove('active');
      });
      if (tabEl) tabEl.classList.add('active');
    }

    /* ---- SEARCH ---- */
    function doSearch() {
      var q = document.getElementById('searchInput').value.trim();
      if (!q) return;
      alert('Search: ' + q + '\n\nPHP mein: search.php?q=' + encodeURIComponent(q));
    }

    /* ---- BOOK ---- */
    function bookService(name) {
      alert('Booking: ' + name + '\n\nPHP mein: booking.php?service=' + encodeURIComponent(name));
    }
  </script>




</body>

</html>