<?php
session_start();
$logged_in = !empty($_SESSION['username']);
$username_first = $logged_in ? strtoupper(substr($_SESSION['username'],0,1)) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Learning - Cording Web</title>
<style>
/* ===================== Global ===================== */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
body { 
  background: radial-gradient(circle at top left, #3a506b, #1f2a38);
  color:#fff; 
  overflow-x:hidden; 
}
a { text-decoration:none; }

/* ===================== Navbar ===================== */
nav {
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 80px;
  background: rgba(40,40,40,0.9);
  position: fixed;
  top:0;
  z-index:100;
  backdrop-filter: blur(12px);
  border-bottom:1px solid rgba(255,255,255,0.1);
}
nav .logo { font-size:1.5rem; font-weight:700; color:#fff; letter-spacing:1px; }
nav ul { display:flex; list-style:none; gap:30px; }
nav ul li a { color:#ddd; font-weight:500; transition:0.3s; }
nav ul li a:hover { color:#00bfa5; text-shadow:0 0 8px #00bfa5; }
nav .nav-right { display:flex; align-items:center; gap:15px; }
.user-circle { width:40px; height:40px; border-radius:50%; background:#00bfa5; color:#fff; display:flex; justify-content:center; align-items:center; font-weight:bold; font-size:1.2rem; box-shadow:0 0 10px rgba(0,191,165,0.6); }
.logout-btn { background:#ff4b5c; color:#fff; border:none; padding:8px 14px; border-radius:20px; cursor:pointer; font-weight:500; transition:0.3s; }
.logout-btn:hover { background:#ff2a3d; }

/* ===================== Learning Section ===================== */
.learning-section {
  min-height:100vh;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  text-align:center;
  padding:120px 20px 60px 20px;
}
.learning-section h1 {
  font-size:2.8rem;
  margin-bottom:50px;
  color:#00e0b0;
  letter-spacing:1px;
  text-shadow:0 0 10px rgba(0,224,176,0.6);
  animation: fadeDown 1s ease forwards;
}

/* Animated Grid */
.tile-container {
  display:grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap:30px;
  width:80%;
  max-width:900px;
  animation: fadeIn 1.2s ease-in-out;
}

/* Individual Tile */
.tile {
  background:linear-gradient(145deg, #1f2a38, #263649);
  border-radius:25px;
  padding:50px 20px;
  color:#fff;
  font-size:1.2rem;
  font-weight:600;
  cursor:pointer;
  transition: all 0.4s ease;
  box-shadow: 0 10px 25px rgba(0,0,0,0.4), inset 0 0 0 rgba(0,191,165,0);
  position:relative;
  overflow:hidden;
  transform: translateY(40px);
  opacity:0;
  animation: slideUp 1s ease forwards;
}
.tile:nth-child(1) { animation-delay: 0.1s; }
.tile:nth-child(2) { animation-delay: 0.2s; }
.tile:nth-child(3) { animation-delay: 0.3s; }
.tile:nth-child(4) { animation-delay: 0.4s; }
.tile:nth-child(5) { animation-delay: 0.5s; }

.tile::before {
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:conic-gradient(#00bfa5 0deg, transparent 60deg, #00e0b0 120deg, transparent 180deg);
  animation: rotateGlow 4s linear infinite;
  opacity:0;
  transition:opacity 0.3s ease;
}
.tile:hover::before { opacity:0.4; }
.tile:hover {
  transform:translateY(-10px) scale(1.05);
  background:linear-gradient(145deg, #00bfa5, #00e0b0);
  color:#000;
  box-shadow:0 15px 30px rgba(0,224,176,0.4);
}
.tile span {
  position:relative;
  z-index:2;
}

/* ===================== Animations ===================== */
@keyframes fadeDown {
  from { opacity:0; transform:translateY(-20px); }
  to { opacity:1; transform:translateY(0); }
}
@keyframes fadeIn {
  from { opacity:0; }
  to { opacity:1; }
}
@keyframes slideUp {
  to { opacity:1; transform:translateY(0); }
}
@keyframes rotateGlow {
  from { transform:rotate(0deg); }
  to { transform:rotate(360deg); }
}

/* Subtle Floating Effect */
.tile-container:hover .tile {
  animation-play-state: paused;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav>
  <div class="logo">Cording Web</div>
  <div class="nav-right">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="#">Tutorials</a></li>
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

<!-- Learning Section -->
<section class="learning-section">
  <h1>Learn Coding Languages</h1>
  <div class="tile-container">
    <div class="tile" onclick="window.location.href='learnhtml.php'"><span>Learn HTML</span></div>
    <div class="tile" onclick="window.location.href='learncss.php'"><span>Learn CSS</span></div>
    <div class="tile" onclick="window.location.href='learnjs.php'"><span>Learn JavaScript</span></div>
    <div class="tile" onclick="window.location.href='learncsharp.php'"><span>Learn C#</span></div>
    <div class="tile" onclick="window.location.href='learnpython.php'"><span>Learn Python</span></div>
  </div>
</section>

</body>
</html>
