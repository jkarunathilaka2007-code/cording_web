<?php
session_start();
$logged_in = false;
$username_first = '';

if (!empty($_SESSION['username'])) {
    $logged_in = true;
    $username_first = strtoupper(substr($_SESSION['username'],0,1));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Coding Web</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ===================== Global ===================== */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
body { background:#3a506b; color:#fff; overflow-x:hidden; }
a { text-decoration:none; }

/* ===================== Navbar ===================== */
nav {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 80px;
    background: rgba(30,30,40,0.7);
    backdrop-filter: blur(15px);
    position: fixed;
    top:0;
    z-index:100;
    border-bottom:1px solid rgba(255,255,255,0.1);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
nav .logo { font-size:1.5rem; font-weight:700; color:#fff; letter-spacing:1px; }
nav ul { display:flex; list-style:none; gap:30px; }
nav ul li a { color:#ddd; font-weight:500; position:relative; transition:0.3s; }
nav ul li a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    background: #00bfa5;
    bottom: -5px;
    left: 0;
    transition: width 0.3s;
}
nav ul li a:hover::after { width: 100%; }
nav ul li a:hover { color:#00bfa5; }
nav .nav-right { display:flex; align-items:center; gap:15px; }

/* Hamburger menu */
.menu-toggle {
    display: none;
    cursor: pointer;
    font-size: 2rem;
    color: #fff;
}

/* User + Logout */
.user-circle {
    width:40px; height:40px; border-radius:50%;
    background: linear-gradient(135deg,#00bfa5,#00e0b0);
    color:#fff; display:flex; justify-content:center; align-items:center;
    font-weight:bold; font-size:1.2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}
.logout-btn {
    background:#ff4b5c; color:#fff; border:none; padding:8px 14px;
    border-radius:20px; cursor:pointer; font-weight:500; transition:0.3s;
}
.logout-btn:hover { background:#ff2a3d; }

/* ===================== Hero Section ===================== */
.hero {
    min-height:100vh; display:flex; flex-direction:column;
    justify-content:center; align-items:center; text-align:center;
    padding:120px 20px 100px 20px; background:#3a506b;
    position:relative; overflow:hidden;
}
.hero-text h1 {
    font-size:4rem; line-height:1.2; margin-bottom:20px;
    background:linear-gradient(90deg, #ffffff, #d0e0e3);
    -webkit-background-clip:text; -webkit-text-fill-color:transparent;
    text-shadow: 0 4px 15px rgba(0,0,0,0.4);
}
.hero-text p { font-size:1.2rem; margin-bottom:40px; }
.hero-buttons { display:flex; flex-wrap:wrap; gap:20px; justify-content:center; }
.btn-primary, .btn-outline {
    border-radius:50px; font-size:1.1rem; font-weight:600;
    padding:15px 35px; cursor:pointer; transition: all 0.3s ease;
    border:none; text-align:center; display:inline-block;
}
.btn-primary {
    background: linear-gradient(135deg,#00bfa5,#00e0b0); color:#fff;
}
.btn-primary:hover {
    transform: scale(1.1) translateY(-3px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}
.btn-outline { background:transparent; border:2px solid #fff; color:#fff; }
.btn-outline:hover { background:#fff; color:#1a1a1a; transform:scale(1.05); }
.hero-image {
    width:600px; height:600px; border-radius:20px;
    background: rgba(255,255,255,0.2); backdrop-filter: blur(8px);
    box-shadow: 0 0 50px rgba(0,0,0,0.2); display:flex;
    justify-content:center; align-items:center; margin-top:50px;
    animation: float 5s ease-in-out infinite;
}
.hero-image img { width:100%; height:100%; object-fit:cover; border-radius:20px; }
@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* ===================== Languages Section ===================== */
.languages-section {
    position: relative;
    padding:100px 20px;
    text-align:center;
    overflow:hidden;
}
.languages-bg {
    position: absolute;
    top:0; left:0; width:100%; height:100%;
    background: linear-gradient(270deg, #00bfa5, #3a506b, #00e0b0, #1f2a38);
    background-size: 800% 800%;
    filter: blur(50px);
    opacity: 0.3;
    z-index:0;
    animation: gradientShift 20s ease infinite;
}
@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.main-learn-btn {
    padding: 25px 60px;
    border-radius: 50px;
    font-size: 1.2rem;
    display: inline-block;
    margin-bottom: 40px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: all 0.4s ease;
    position: relative;
    z-index:1;
}
.main-learn-btn:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 12px 25px rgba(0,0,0,0.4);
}
.languages-section h2 {
    font-size:2.5rem; margin-bottom:50px; color:#00bfa5;
    position: relative; z-index:1;
}
.languages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    justify-items: center;
    position: relative; z-index:1;
}
.language-card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px 20px;
    width: 220px;
    text-align: center;
    color: #fff;
    text-decoration: none;
    transition: all 0.4s ease;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}
.language-card:hover {
    background: #00bfa5;
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.5);
}
.lang-icon { font-size: 3rem; margin-bottom: 15px; transition: transform 0.3s ease; }
.lang-name { font-size: 1.2rem; font-weight: 600; margin-bottom: 8px; }
.lang-desc { font-size: 0.9rem; color: #e0f7f4; }

/* ===================== Modal ===================== */
#loginModal { display: none; position: fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.6); z-index:9999; justify-content:center; align-items:center;
    opacity:0; transition: opacity 0.3s ease;
}
#loginModal.show { display: flex; opacity:1; }
#loginModal .modal-content {
    background:#fff; color:#333; padding:30px 40px; border-radius:15px;
    max-width:400px; width:90%; text-align:center;
    transform: scale(0.9); transition: transform 0.4s ease;
}
#loginModal.show .modal-content { transform: scale(1); }
#loginModal h2 { margin-bottom:20px; font-size:1.5rem; }
#loginModal button { padding:10px 20px; background:#00bfa5; color:#fff; border:none;
    border-radius:10px; cursor:pointer; font-weight:600; transition:0.3s; }
#loginModal button:hover { background:#00e0b0; }

/* ===================== Responsive Design ===================== */
@media (max-width: 900px) {
  nav { padding: 15px 30px; }
  nav ul {
    display: none;
    flex-direction: column;
    position: absolute;
    top: 70px;
    right: 20px;
    background: rgba(30,30,40,0.95);
    padding: 20px;
    border-radius: 15px;
    gap: 15px;
  }
  nav ul.show { display: flex; }
  .menu-toggle { display: block; }
}
@media (max-width: 768px) {
  .hero-text h1 { font-size: 2.3rem; }
  .hero-text p { font-size: 1rem; padding: 0 10px; }
  .hero-buttons { flex-direction: column; gap: 15px; }
  .hero-image { width: 90%; height: auto; margin-top: 40px; }
}
@media (max-width: 600px) {
  .languages-section { padding: 70px 15px; }
  .languages-section h2 { font-size: 1.8rem; }
  .language-card { width: 90%; }
  .main-learn-btn { padding: 18px 35px; font-size: 1rem; }
}
@media (max-width: 480px) {
  #loginModal .modal-content { padding: 20px; width: 90%; }
}
</style>
</head>
<body>
<!-- Navbar -->
<nav>
  <div class="logo">Coding Web</div>
  <div class="menu-toggle">&#9776;</div>
  <div class="nav-right">
    <ul>
      <li><a href="#">Home</a></li>
      <li><a href="learning.php">Tutorials</a></li>
      <li><a href="#">Projects</a></li>
      <li><a href="#">About</a></li>
    </ul>
    <?php if($logged_in): ?>
      <div class="user-circle"><?= htmlspecialchars($username_first) ?></div>
      <form action="logout.php" method="post" style="margin-left:10px;">
        <button type="submit" class="logout-btn">Logout</button>
      </form>
    <?php endif; ?>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-text">
    <h1>Empower Your Digital Journey</h1>
    <p>Discover tutorials, projects, and insights to master web technologies and bring your ideas to life.</p>
    <div class="hero-buttons">
      <a href="login.php" class="btn-primary">Login</a>
      <a href="register.php" class="btn-outline">Register</a>
    </div>
  </div>
  <div class="hero-image">
    <img src="bg7.jpg" alt="Hero Image">
  </div>
</section>

<!-- Explore Languages Section -->
<section class="languages-section">
  <div class="languages-bg"></div>
  <a href="learning.php" class="btn-primary main-learn-btn">Learn Coding Languages</a>
  <h2>Explore Languages</h2>
  <div class="languages-grid">
    <a href="webdev.php" class="language-card">
      <div class="lang-icon">💻</div>
      <div class="lang-name">Web Development</div>
      <div class="lang-desc">HTML, CSS, JavaScript & frameworks</div>
    </a>
    <a href="python.php" class="language-card">
      <div class="lang-icon">🐍</div>
      <div class="lang-name">Python</div>
      <div class="lang-desc">Python programming & automation</div>
    </a>
    <a href="csharp.php" class="language-card">
      <div class="lang-icon">🎯</div>
      <div class="lang-name">C#</div>
      <div class="lang-desc">C# & .NET development</div>
    </a>
    <a href="fullprojects.php" class="language-card">
      <div class="lang-icon">📦</div>
      <div class="lang-name">Full Projects</div>
      <div class="lang-desc">Complete projects with real-world examples</div>
    </a>
    <a href="Games.php" class="language-card">
      <div class="lang-icon">🎮</div>
      <div class="lang-name">Mini Games</div>
      <div class="lang-desc">Completed games with source code</div>
    </a>
  </div>
</section>

<!-- Modal HTML -->
<div id="loginModal">
  <div class="modal-content">
    <h2>Please login to the page</h2>
    <button id="closeModal">OK</button>
  </div>
</div>

<script>
// Mobile menu toggle
const menuToggle = document.querySelector('.menu-toggle');
const navMenu = document.querySelector('nav ul');
menuToggle.addEventListener('click', () => {
  navMenu.classList.toggle('show');
});

// Modal login check
const loggedIn = <?= $logged_in ? 'true' : 'false' ?>;
const modal = document.getElementById('loginModal');
const closeBtn = document.getElementById('closeModal');

document.querySelectorAll('.languages-grid .language-card').forEach(card => {
    card.addEventListener('click', e => {
        if (!loggedIn) {
            e.preventDefault();
            modal.classList.add('show');
        }
    });
});

// Close modal
closeBtn.addEventListener('click', () => {
    modal.classList.remove('show');
});
</script>
</body>
</html>
