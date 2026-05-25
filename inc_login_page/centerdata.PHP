<!-- ====== BACKGROUND SLIDER ====== -->
<div class="bg-wrap" id="bgWrap">
  <div class="bg-slide active"></div>
  <div class="bg-slide"></div>
  <div class="bg-slide"></div>
</div>
<div class="bg-overlay"></div>

<!-- PARTICLES -->
<div class="particles" id="particles"></div>

<!-- BACK TO HOME -->
<a href="index.php" class="back-home">← Back to Home</a>

<!-- SLIDE DOTS -->
<div class="slide-dots">
  <div class="sdot active" onclick="goSlide(0)"></div>
  <div class="sdot" onclick="goSlide(1)"></div>
  <div class="sdot" onclick="goSlide(2)"></div>
</div>

<!-- TOAST -->
<div class="toast" id="toast">✅ <span id="toastMsg">Success!</span></div>

<!-- ====== MAIN CARD ====== -->
<div class="page">
  <div class="card">

    <!-- BRAND -->
    <div class="brand">
      <div class="brand-name">Fix<span>Pro</span></div>
      <div class="brand-sub">Home Services at your doorstep</div>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <button class="tab-btn active" id="tabLogin" onclick="switchTab('login')">Login</button>
      <button class="tab-btn" id="tabSignup" onclick="switchTab('signup')">Sign Up</button>
    </div>

<!-- wrong email password messege  -->
 <?php if(isset($_GET['error']) && $_GET['error'] == 'wrong'): ?>
    <div style="color:red; text-align:center; margin-bottom:10px;">
        ❌ Galat Email ya Password!
    </div>
 <?php endif; ?>

 <?php if(isset($_GET['error']) && $_GET['error'] == 'empty'): ?>
    <div style="color:orange; text-align:center; margin-bottom:10px;">
        ⚠️ Sab fields bharo!
    </div>
 <?php endif; ?>

 <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
    <div style="color:green; text-align:center; margin-bottom:10px;">
        ✅ Account ban gaya! Ab login karo.
    </div>
 <?php endif; ?>







 
<!-- wrong email password messege end here -->

    <!-- ====== LOGIN FORM ====== -->
    <div class="form-panel active" id="panelLogin">
     <form action="" method="POST">

      <div class="input-group">
        <label>Email or Phone</label>
        <span class="icon">📧</span>
        <input type="text" id="loginEmail" placeholder="you@example.com" name="email" required/>
      </div>

      <div class="input-group">
        <label>Password</label>
        <span class="icon">🔒</span>
        <input type="password" id="loginPwd" placeholder="Enter your password" name="password" required/>
        <span class="pwd-toggle" onclick="togglePwd('loginPwd', this)">👁</span>
      </div>

      <div class="forgot-row">
        <a href="#">Forgot Password?</a>
      </div>

      <input  type="submit"  class="submit-btn" onclick="doLogin() "name="Loginbtn" value="Login asif website">

      <div class="divider">or continue with</div>

      <div class="social-btns">
        <a class="social-btn" href="#">
          <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.35-8.16 2.35-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
          Google
        </a>
        <a class="social-btn" href="#">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          Facebook
        </a>
      </div>
      
     </form>
      <div class="switch-link">
        Don't have an account? <a onclick="switchTab('signup')">Sign Up</a>
      </div>

    </div>
    <!-- END LOGIN -->

    <!-- ====== SIGNUP FORM ====== -->
    <div class="form-panel" id="panelSignup">
    <form action="" method="POST">
      <!-- <div style="font-size:12px;color:rgba(255,255,255,0.45);margin-bottom:10px;letter-spacing:0.5px;text-transform:uppercase;">I am a</div>
      <div class="role-select">
        <div class="role-btn active" onclick="setRole(this, 'customer')">👤 Customer</div>
        <div class="role-btn" onclick="setRole(this, 'technician')">🔧 Technician</div>
      </div> -->
      <div class="row">
        <div class="input-group">
          <label>First Name</label>
          <span class="icon">👤</span>
          <input type="text" id="fname" placeholder="First Name" name="name" required/>
        </div>
        <div class="input-group">
          <label>Last Name</label>
          <span class="icon">👤</span>
          <input type="text" id="lname" placeholder="Last Name" name="lastname" required/>
        </div>
      </div>

      <div class="input-group">
        <label>Email Address</label>
        <span class="icon">📧</span>
        <input type="email" id="email" placeholder="you@example.com" name="email" required/>
      </div>

      <div class="input-group">
        <label>Phone Number</label>
        <span class="icon">📞</span>
        <input type="tel" id="phone" placeholder="Phone" name="Phone" required/>
      </div>

      <div class="input-group">
        <label>Password</label>
        <span class="icon">🔒</span>
        <input type="password" id="regPwd" placeholder="Min. 8 characters" oninput="checkStrength(this.value)" name="password" required/>
        <span class="pwd-toggle" onclick="togglePwd('regPwd', this)">👁</span>
        <div class="strength-bar">
          <div class="strength-seg" id="s1"></div>
          <div class="strength-seg" id="s2"></div>
          <div class="strength-seg" id="s3"></div>
          <div class="strength-seg" id="s4"></div>
        </div>
      </div>

      <input class="submit-btn" onclick="doSignup()" type="submit" value="Create Account" name="signin">
      </form>


      <div class="terms">
        By signing up you agree to FixPro's
        <a href="#">Terms of Service</a> &amp; <a href="#">Privacy Policy</a>
      </div>

      <div class="switch-link">
        Already have an account? <a onclick="switchTab('login')">Login</a>
      </div>
   
    </div>
    <!-- END SIGNUP -->

  </div>
</div>