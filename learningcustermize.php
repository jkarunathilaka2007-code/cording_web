<?php
// dashboard.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learning Dashboard</title>
<style>
:root{
  --bg:#0f1724;
  --card:#0b1220;
  --accent:#6ee7b7;
  --muted:#94a3b8;
  --glass: rgba(255,255,255,0.03);
}

*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg,#071024 0%, #0f1724 70%);
  color:#e6eef6;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  min-height:100vh;
  padding:20px;
}

h1{
  font-size:2.5em;
  margin-bottom:10px;
  text-align:center;
  color:var(--accent);
}

p.sub{
  color:var(--muted);
  font-size:1em;
  text-align:center;
  margin-bottom:30px;
}

.grid{
  display:grid;
  grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
  gap:25px;
  width:100%;
  max-width:1000px;
}

.card{
  position:relative;
  background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
  border:1px solid rgba(255,255,255,0.05);
  border-radius:18px;
  padding:30px;
  cursor:pointer;
  overflow:hidden;
  transition: transform .25s ease, box-shadow .25s ease;
  text-align:center;
}

.card:hover{
  transform:translateY(-8px) scale(1.05);
  box-shadow: 0 15px 35px rgba(0,0,0,0.6);
}

.icon{
  font-size:40px;
  margin-bottom:15px;
  background:var(--glass);
  display:inline-grid;
  place-items:center;
  width:70px;
  height:70px;
  border-radius:15px;
  box-shadow: inset 0 -8px 16px rgba(0,0,0,0.25);
}

.title{
  font-weight:700;
  font-size:1.3em;
  margin-bottom:6px;
}

.desc{
  color:var(--muted);
  font-size:0.95em;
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
  font-size:0.85em;
}

@media (max-width:768px){
  h1{font-size:2em;}
  .card{padding:25px;}
}
@media (max-width:480px){
  .grid{grid-template-columns:1fr;}
  h1{font-size:1.8em;}
}
</style>
</head>
<body>

<h1>Learning Dashboard</h1>
<p class="sub">Click any card to go to the related tutorial</p>

<section class="grid">
  <div class="card" data-link="learnhtmlcustermize.php">
    <div class="icon">🟧</div>
    <div class="title">HTML</div>
    <div class="desc">Markup Language</div>
  </div>

  <div class="card" data-link="learncsscustermize.php">
    <div class="icon">🎨</div>
    <div class="title">CSS</div>
    <div class="desc">Stylesheet Templates</div>
  </div>

  <div class="card" data-link="learnjscustermize.php">
    <div class="icon">⚡</div>
    <div class="title">JavaScript</div>
    <div class="desc">Client-side Logic</div>
  </div>

  <div class="card" data-link="learnpythoncustermize.php">
    <div class="icon">🐍</div>
    <div class="title">Python</div>
    <div class="desc">Backend/Scripting</div>
  </div>

  <div class="card" data-link="learncsharpcustermize.php">
    <div class="icon">💠</div>
    <div class="title">C#</div>
    <div class="desc">Desktop / .NET Apps</div>
  </div>
</section>

<footer>Made with ❤ in Customize Dashboard</footer>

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
