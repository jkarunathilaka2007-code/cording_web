<?php
// webdev.php
require 'db.php';

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Query
$query = "SELECT id, name FROM webdev";
if ($search !== '') {
    $search_safe = $mysqli->real_escape_string($search);
    $query .= " WHERE name LIKE '%$search_safe%'";
}
$query .= " ORDER BY id ASC";

$result = $mysqli->query($query);
if (!$result) die("Query failed: " . $mysqli->error);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>WebDev Projects</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ================== Global ================== */
*{margin:0;padding:0;box-sizing:border-box;}
body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#3a506b,#1f2a38);
    color:#fff;
    min-height:100vh;
}

/* ================== Navbar ================== */
.navbar{
    background: rgba(30,30,40,0.7);
    backdrop-filter: blur(15px);
    padding: 16px 32px;
    display:flex;
    justify-content: space-between;
    align-items:center;
    flex-wrap:wrap;
    box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    border-radius:12px;
    margin:20px auto;
    max-width:1200px;
}
.nav-left h2{
    font-size:28px;
    font-weight:700;
    color:#00bfa5;
}
.nav-right{
    display:flex;
    align-items:center;
    gap:16px;
    flex-wrap:wrap;
}
.nav-right a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    font-size:16px;
    padding:6px 12px;
    border-radius:8px;
    transition:0.3s;
}
.nav-right a:hover{
    background: rgba(255,255,255,0.1);
    color:#00bfa5;
}

/* ================== Header & Search ================== */
.projects-header{
    text-align:center;
    margin:40px 0 20px 0;
}
.projects-header h1{
    font-size:40px;
    color:#00ffcc;
    text-shadow:0 0 12px rgba(0,255,180,0.4);
    margin-bottom:12px;
}
.projects-header h1 span{
    background: rgba(0,191,165,0.2);
    color: #00bfa5;
    padding:4px 12px;
    border-radius:12px;
    font-size:18px;
    font-weight:600;
    margin-left:12px;
}

/* Search Bar */
.projects-search form{
    display:flex;
    justify-content:center;
    margin-bottom:40px;
    gap:10px;
    flex-wrap:wrap;
}
.projects-search input[type="text"]{
    padding:12px 18px;
    border-radius:12px;
    border:none;
    outline:none;
    font-size:16px;
    width:250px;
    background: rgba(255,255,255,0.1);
    color:#fff;
}
.projects-search input[type="text"]::placeholder{
    color:#ccc;
}
.projects-search button{
    background: linear-gradient(135deg,#00bfa5,#00e0b0);
    color:#fff;
    border:none;
    border-radius:12px;
    padding:10px 20px;
    cursor:pointer;
    font-weight:700;
    font-size:16px;
    transition:0.3s;
}
.projects-search button:hover{
    filter:brightness(1.1);
}

/* ================== Container & Project Cards ================== */
.container{
    max-width: 1200px;
    margin:auto;
    display:grid;
    grid-template-columns: repeat(auto-fill,minmax(260px,1fr));
    gap:25px;
    padding:0 20px 60px 20px;
}

.project-card{
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 25px 20px;
    text-align:center;
    color: #fff;
    text-decoration:none;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
.project-card:hover{
    background: #00bfa5;
    transform: translateY(-10px) scale(1.05);
    box-shadow:0 15px 40px rgba(0,255,180,0.5);
}

.project-icon{
    font-size:3rem;
    margin-bottom:15px;
    transition: transform 0.3s ease;
}
.project-card:hover .project-icon{
    animation: bounce 0.6s ease forwards;
}

@keyframes bounce {
    0% { transform: scale(1); }
    25% { transform: scale(1.2) translateY(-5px); }
    50% { transform: scale(1.1) translateY(0); }
    75% { transform: scale(1.15) translateY(-3px); }
    100% { transform: scale(1.1) translateY(0); }
}

.project-name{
    font-size:1.2rem;
    font-weight:600;
    margin-bottom:12px;
}

.project-button{
    margin-top:15px;
    padding:12px 0;
    border-radius:50px;
    background: linear-gradient(135deg,#00bfa5,#00e0b0);
    color:#fff;
    font-weight:600;
    transition: all 0.3s;
}
.project-card:hover .project-button{
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,255,180,0.4);
    filter: brightness(1.15);
}

/* Responsive */
@media(max-width:600px){
    .container{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="nav-left">
        <h2>WebDev Projects</h2>
    </div>
    <div class="nav-right">
        <a href="index.php">Home</a>
        <a href="privacy.php">Privacy</a>
        <a href="about.php">About Us</a>
    </div>
</div>

<!-- Projects Section -->
<div class="projects-header">
    <h1>
        Available Projects
        <span><?= $result->num_rows ?></span>
    </h1>
</div>

<div class="projects-search">
    <form method="get" action="">
        <input type="text" name="search" placeholder="Search projects..." value="<?=htmlspecialchars($search)?>">
        <button type="submit">Search</button>
    </form>
</div>

<div class="container">
<?php if($result->num_rows>0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <a href="webdevdetails.php?id=<?= htmlspecialchars($row['id']) ?>" class="project-card">
        <div class="project-icon">💻</div>
        <div class="project-name"><?= htmlspecialchars($row['name']) ?></div>
        <div class="project-button">View Project</div>
    </a>
    <?php endwhile; ?>
<?php else: ?>
    <p style="grid-column:1/-1; text-align:center; font-size:18px; color:#ff6b6b;">No projects found.</p>
<?php endif; ?>
</div>

</body>
</html>
