<?php
$conn = include 'db.php';

// Get all lessons
$result = $conn->query("SELECT id, title FROM learnhtml ORDER BY id ASC");

// For AJAX requests (when user clicks a button)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM learnhtml WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learn HTML Lessons</title>
<style>
body {
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#3a506b;
  color:#fff;
  display:flex;
  height:100vh;
}
.sidebar {
  width:25%;
  background:#1f2a38;
  padding:20px;
  overflow-y:auto;
  border-right:2px solid #00bfa5;
}
.content {
  width:75%;
  padding:40px;
  background:#3a506b;
  overflow-y:auto;
  position:relative;
}
h2 {
  text-align:center;
  color:#00bfa5;
}

/* 🌟 Stylish Search Bar */
.search-box {
  position: relative;
  width: 100%;
  margin-bottom: 20px;
}
.search-box input {
  width: 100%;
  padding: 12px 40px 12px 15px;
  border: 2px solid #00bfa5;
  border-radius: 30px;
  background: #2b3a4d;
  color: #fff;
  font-size: 1rem;
  outline: none;
  transition: 0.3s ease;
  box-shadow: 0 0 10px rgba(0,191,165,0.1);
}
.search-box input::placeholder {
  color: #aaa;
}
.search-box input:focus {
  border-color: #00e0b0;
  box-shadow: 0 0 15px rgba(0,224,176,0.4);
}
.search-box::after {
  content: "";
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 1.2rem;
  color: #00bfa5;
  pointer-events: none;
}

/* Lesson Buttons */
.lesson-btn {
  width:100%;
  background:#2b3a4d;
  color:#fff;
  border:none;
  border-radius:10px;
  padding:12px;
  margin:8px 0;
  text-align:left;
  cursor:pointer;
  transition:0.3s;
  font-size:1rem;
}
.lesson-btn:hover {
  background:#00bfa5;
  color:#000;
}
.active-btn {
  background:#00bfa5;
  color:#000;
  font-weight:600;
  box-shadow:0 0 10px rgba(0,255,200,0.6);
}

/* Lesson Display Section */
.lesson-details {
  display:none;
}
.lesson-details.active {
  display:block;
  animation:fadeIn 0.5s ease;
}
@keyframes fadeIn {
  from {opacity:0; transform:translateY(10px);}
  to {opacity:1; transform:translateY(0);}
}
.section-card {
  background:#1f2a38;
  padding:20px;
  border-radius:15px;
  margin-top:20px;
  box-shadow:0 0 10px rgba(0,0,0,0.3);
}
.section-card h3 {
  color:#00bfa5;
  margin-bottom:10px;
}
.instruction-list {
  margin:0;
  padding-left:20px;
  line-height:1.8;
}
pre {
  background:#2b3a4d;
  padding:15px;
  border-radius:10px;
  overflow-x:auto;
  color:#00ffb3;
  font-family: 'Courier New', monospace;
}
.copy-btn {
  background:#00bfa5;
  border:none;
  padding:8px 20px;
  border-radius:20px;
  color:#000;
  font-weight:600;
  cursor:pointer;
  transition:0.3s;
  margin-top:10px;
}
.copy-btn:hover {
  background:#00e0b0;
}
.back-btn {
  position:absolute;
  top:15px;
  right:20px;
  background:#333;
  color:#fff;
  border:none;
  border-radius:20px;
  padding:8px 18px;
  cursor:pointer;
}
.back-btn:hover {background:#444;}
</style>
</head>
<body>
<div class="sidebar">
  <h2>HTML Lessons</h2>

  <div class="search-box">
    <input type="text" id="searchInput" placeholder="Search lessons...">
  </div>

  <div id="lessonList">
    <?php while($row = $result->fetch_assoc()): ?>
      <button class="lesson-btn" onclick="loadLesson(<?= $row['id'] ?>, this)">
        <?= htmlspecialchars($row['id']) ?>. <?= htmlspecialchars($row['title']) ?>
      </button>
    <?php endwhile; ?>
  </div>
</div>

<div class="content">
  <button class="back-btn" onclick="window.location.href='learning.php'">Back</button>
  <div id="lesson-container">
    <h2>Select a lesson from the left panel</h2>
  </div>
</div>

<script>
function escapeHTML(str) {
  if (!str) return '';
  return str.replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
}

// Load lesson content
function loadLesson(id, btn) {
  document.querySelectorAll('.lesson-btn').forEach(b => b.classList.remove('active-btn'));
  btn.classList.add('active-btn');

  fetch('learnhtml.php?id=' + id)
  .then(res => res.json())
  .then(data => {
    const container = document.getElementById('lesson-container');
    const instructions = escapeHTML(data.instruction)
                          .split('\n')
                          .filter(line => line.trim() !== '')
                          .map(line => `<li>${line}</li>`)
                          .join('');
    container.innerHTML = `
      <div class="lesson-details active">
        <h2>${escapeHTML(data.title)}</h2>

        <div class="section-card">
          <h3>📘 Description</h3>
          <p>${escapeHTML(data.description).replace(/\n/g, '<br>')}</p>
        </div>

        <div class="section-card">
          <h3>🧩 Instructions</h3>
          <ul class="instruction-list">
            ${instructions || '<li>No instructions available.</li>'}
          </ul>
        </div>

        <div class="section-card">
          <h3>💻 Code Example</h3>
          <pre id="code-block">${escapeHTML(data.code)}</pre>
          <button class="copy-btn" onclick="copyCode()">📋 Copy Code</button>
        </div>
      </div>
    `;
  });
}

// Copy code function
function copyCode() {
  const code = document.getElementById('code-block').innerText;
  navigator.clipboard.writeText(code);
  alert("✅ Code copied to clipboard!");
}

// 🔍 Search filter
document.getElementById('searchInput').addEventListener('input', function() {
  const filter = this.value.toLowerCase();
  const buttons = document.querySelectorAll('.lesson-btn');
  buttons.forEach(btn => {
    const text = btn.textContent.toLowerCase();
    btn.style.display = text.includes(filter) ? 'block' : 'none';
  });
});
</script>
</body>
</html>
