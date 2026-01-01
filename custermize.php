<?php
// customize.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customize Page</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#1f2a38;
  --card:#3a506b;
  --accent:#00bfa5;
  --muted:#94a3b8;
  --glass: rgba(255,255,255,0.05);
}

*{box-sizing:border-box; margin:0; padding:0;}
body{
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg,#071024 0%, #0f1724 60%);
  color:#e6eef6;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:flex-start;
  min-height:100vh;
  padding:20px;
}

h1{
  font-size:2.2em;
  margin-bottom:10px;
  text-align:center;
  color:var(--accent);
}
p.sub{
  color:var(--muted);
  font-size:0.95em;
  text-align:center;
  margin-bottom:30px;
}

.grid{
  display:grid;
  grid-template-columns: repeat(auto-fit,minmax(160px,1fr));
  gap:20px;
  width:100%;
  max-width:900px;
}

.card{
  position:relative;
  background: var(--glass);
  border-radius:18px;
  padding:20px;
  cursor:pointer;
  overflow:hidden;
  transition: transform .25s ease, box-shadow .25s ease, background 0.3s;
  text-align:left;
  border:1px solid rgba(255,255,255,0.08);
}
.card:hover{
  transform: translateY(-6px);
  box-shadow:0 12px 28px rgba(0,0,0,0.6);
  background: rgba(255,255,255,0.08);
}

.icon{
  font-size:28px;
  margin-bottom:10px;
  background:rgba(255,255,255,0.1);
  display:inline-grid;
  place-items:center;
  width:50px;
  height:50px;
  border-radius:12px;
  box-shadow: inset 0 -6px 12px rgba(0,0,0,0.25);
}

.title{
  font-weight:600;
  font-size:1.15em;
  margin-bottom:4px;
}
.desc{
  color:var(--muted);
  font-size:0.85em;
}

.important{
  border:1px solid rgba(0,191,165,0.2);
  background: linear-gradient(180deg, rgba(0,191,165,0.05), rgba(0,191,165,0.02));
}

/* Ripple effect */
.ripple{
  position:absolute;
  border-radius:50%;
  transform:scale(0);
  animation:ripple .6s linear;
  background: rgba(255,255,255,0.1);
  pointer-events:none;
}
@keyframes ripple{
  to{ transform:scale(4); opacity:0; }
}

footer{
  text-align:center;
  margin-top:40px;
  color:var(--muted);
  font-size:0.9em;
}

@media (max-width:600px){
  h1{font-size:1.5em;}
}
</style>
</head>
<body>
<h1>Choose a Template</h1>
<p class="sub">Click any card to open the related page</p>

<section class="grid">
  <div class="card" data-link="webdewcustermize.php">
    <div class="icon">🟧</div>
    <div class="title">HTML</div>
    <div class="desc">Markup template</div>
  </div>

  <div class="card" data-link="csscustermize.php">
    <div class="icon">🎨</div>
    <div class="title">CSS</div>
    <div class="desc">Stylesheet templates</div>
  </div>

  <div class="card" data-link="javascriptcustermize.php">
    <div class="icon">⚡</div>
    <div class="title">JavaScript</div>
    <div class="desc">Client-side logic</div>
  </div>

  <div class="card" data-link="pythoncustermize.php">
    <div class="icon">🐍</div>
    <div class="title">Python</div>
    <div class="desc">Backend or scripting</div>
  </div>

  <div class="card" data-link="csharpcustermize.php">
    <div class="icon">💠</div>
    <div class="title">C#</div>
    <div class="desc">.NET / desktop apps</div>
  </div>

  <div class="card important" data-link="fullprojectscustermize.php">
    <div class="icon">🚀</div>
    <div class="title">Full Project</div>
    <div class="desc">Complete project package</div>
  </div>

  <div class="card important" data-link="learningcustermize.php">
    <div class="icon">📒</div>
    <div class="title">Tutorial</div>
    <div class="desc">Help for Beginners</div>
  </div>

  <div class="card" data-link="userdetail.php">
    <div class="icon">👤</div>
    <div class="title">User Details</div>
    <div class="desc">View all users</div>
  </div>
</section>

<footer>Made with ❤ Customize Page</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.card');
  cards.forEach(card => {
    card.addEventListener('click', (e) => {
      const rect = card.getBoundingClientRect();
      const ripple = document.createElement('span');
      ripple.className = 'ripple';
      const size = Math.max(rect.width, rect.height) * 0.6;
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = e.clientX - rect.left - size/2 + 'px';
      ripple.style.top = e.clientY - rect.top - size/2 + 'px';
      card.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);

      setTimeout(() => {
        window.location.href = card.dataset.link;
      }, 180);
    });
  });
});
</script>
</body>
</html>
