<script>
/* ---- BG IMAGES ---- */
/* PHP mein: images array ko PHP config se lo, ya DB se */
var bgImages = [
  'https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=1600&q=80',
  'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&q=80',
  'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=1600&q=80'
];

var slides = document.querySelectorAll('.bg-slide');
var dots   = document.querySelectorAll('.sdot');
var curBg  = 0;

slides.forEach(function(s, i) {
  s.style.backgroundImage = "url('" + bgImages[i] + "')";
});

function goSlide(n) {
  slides[curBg].classList.remove('active');
  dots[curBg].classList.remove('active');
  curBg = n;
  slides[curBg].classList.add('active');
  dots[curBg].classList.add('active');
}
setInterval(function() { goSlide((curBg + 1) % slides.length); }, 8000);

/* ---- PARTICLES ---- */
var colors = ['rgba(26,115,232,0.7)', 'rgba(244,162,0,0.6)', 'rgba(255,255,255,0.4)'];
var pWrap = document.getElementById('particles');
for (var p = 0; p < 22; p++) {
  var el = document.createElement('div');
  el.className = 'particle';
  var size = Math.random() * 6 + 2;
  el.style.cssText = [
    'width:' + size + 'px',
    'height:' + size + 'px',
    'left:' + Math.random() * 100 + '%',
    'background:' + colors[Math.floor(Math.random() * colors.length)],
    'animation-duration:' + (Math.random() * 12 + 8) + 's',
    'animation-delay:' + (Math.random() * 10) + 's'
  ].join(';');
  pWrap.appendChild(el);
}

/* ---- TABS ---- */
function switchTab(tab) {
  document.getElementById('panelLogin').classList.toggle('active', tab === 'login');
  document.getElementById('panelSignup').classList.toggle('active', tab === 'signup');
  document.getElementById('tabLogin').classList.toggle('active', tab === 'login');
  document.getElementById('tabSignup').classList.toggle('active', tab === 'signup');
}

/* ---- ROLE SELECT ---- */
function setRole(el, role) {
  document.querySelectorAll('.role-btn').forEach(function(b) { b.classList.remove('active'); });
  el.classList.add('active');
}

/* ---- PWD TOGGLE ---- */
function togglePwd(id, icon) {
  var inp = document.getElementById(id);
  if (inp.type === 'password') { inp.type = 'text'; icon.textContent = '🙈'; }
  else { inp.type = 'password'; icon.textContent = '👁'; }
}

/* ---- PASSWORD STRENGTH ---- */
function checkStrength(val) {
  var segs = [document.getElementById('s1'), document.getElementById('s2'),
              document.getElementById('s3'), document.getElementById('s4')];
  segs.forEach(function(s) { s.style.background = 'rgba(255,255,255,0.1)'; });
  var score = 0;
  if (val.length >= 6) score++;
  if (val.length >= 10) score++;
  if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  var clr = ['#ef4444','#f97316','#eab308','#22c55e'];
  for (var i = 0; i < score; i++) segs[i].style.background = clr[score - 1];
}

/* ---- TOAST ---- */
function showToast(msg) {
  var t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  t.classList.add('show');
  setTimeout(function() { t.classList.remove('show'); }, 3500);
}

/* ---- LOGIN ---- */
function doLogin() {
  var email = document.getElementById('loginEmail').value.trim();
  var pwd   = document.getElementById('loginPwd').value;
  if (!email || !pwd) { showToastError('Sab fields bharo!'); return; }
  /* PHP mein: fetch('login.php', { method:'POST', body: formData }) */
  showToast('Login successful! Redirecting...');
  setTimeout(function() { window.location.href = 'fixpro.html'; }, 1800);
}

/* ---- SIGNUP ---- */
function doSignup() {
  var fname = document.getElementById('fname').value.trim();
  var email = document.getElementById('email').value.trim();
  var phone = document.getElementById('phone').value.trim();
  var pwd   = document.getElementById('regPwd').value;
  if (!fname || !email || !phone || !pwd) { showToastError('Sab fields bharo!'); return; }
  if (pwd.length < 8) { showToastError('Password kam se kam 8 characters ka hona chahiye!'); return; }
  /* PHP mein: fetch('register.php', { method:'POST', body: formData }) */
  showToast('Account ban gaya! Welcome to FixPro 🎉');
  setTimeout(function() { switchTab('login'); }, 2000);
}

function showToastError(msg) {
  var t = document.getElementById('toast');
  t.style.background = '#ef4444';
  document.getElementById('toastMsg').textContent = '⚠️ ' + msg;
  t.classList.add('show');
  setTimeout(function() { t.classList.remove('show'); t.style.background = '#22c55e'; }, 3000);
}
</script>