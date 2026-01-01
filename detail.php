<?php
$conn = new mysqli("localhost", "root", "", "cordingweb_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM html";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Code Preview | CordingWeb</title>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e0eafc, #cfdef3);
      margin: 0;
      padding: 30px;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }
    .container {
      max-width: 900px;
      margin: auto;
    }
    .item {
      background: #fff;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .item:hover {
      transform: translateY(-3px);
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }
    .header h3 {
      margin: 0;
      font-size: 1.1rem;
      color: #222;
    }
    .buttons {
      margin-top: 10px;
    }
    button {
      margin-right: 5px;
      padding: 8px 14px;
      border: none;
      background: #007bff;
      color: white;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    button:hover {
      background: #0056b3;
      transform: scale(1.05);
    }
    .code-box {
      display: none;
      background: #1e1e1e;
      color: #dcdcdc;
      padding: 15px;
      border-radius: 10px;
      margin-top: 15px;
      font-family: "Consolas", monospace;
      overflow-x: auto;
      white-space: pre-wrap;
      animation: fadeIn 0.3s ease;
    }
    .preview {
      display: none;
      margin-top: 15px;
      animation: fadeIn 0.3s ease;
    }
    iframe {
      width: 100%;
      height: 300px;
      border: none;
      border-radius: 10px;
      background: #fff;
    }
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>✨ Code Gallery - CordingWeb</h2>

    <?php if ($result->num_rows > 0): ?>
      <?php $count = 1; while($row = $result->fetch_assoc()): ?>
        <div class="item">
          <div class="header">
            <h3>ID: <?= $row['id'] ?> | Type: <?= htmlspecialchars($row['type']) ?></h3>
          </div>

          <div class="buttons">
            <button onclick="toggleCode('code<?= $count ?>', 'preview<?= $count ?>')">Code</button>
            <button onclick="togglePreview('code<?= $count ?>', 'preview<?= $count ?>')">Preview</button>
            <button onclick="hideBoth('code<?= $count ?>', 'preview<?= $count ?>')">Hide</button>
            <button onclick="copyCode('code<?= $count ?>')">Copy</button>
          </div>

          <div id="code<?= $count ?>" class="code-box"><?= htmlspecialchars($row['code']) ?></div>
          <div id="preview<?= $count ?>" class="preview">
            <iframe srcdoc="<?= htmlspecialchars($row['code']) ?>"></iframe>
          </div>
        </div>
      <?php $count++; endwhile; ?>
    <?php else: ?>
      <p>No data found in the database.</p>
    <?php endif; ?>

  </div>

  <script>
    function toggleCode(codeId, previewId) {
      const codeBox = document.getElementById(codeId);
      const previewBox = document.getElementById(previewId);
      const isVisible = codeBox.style.display === "block";
      codeBox.style.display = isVisible ? "none" : "block";
      previewBox.style.display = "none";
    }

    function togglePreview(codeId, previewId) {
      const previewBox = document.getElementById(previewId);
      const codeBox = document.getElementById(codeId);
      const isVisible = previewBox.style.display === "block";
      previewBox.style.display = isVisible ? "none" : "block";
      codeBox.style.display = "none";
    }

    function hideBoth(codeId, previewId) {
      document.getElementById(codeId).style.display = "none";
      document.getElementById(previewId).style.display = "none";
    }

    function copyCode(codeId) {
      const text = document.getElementById(codeId).innerText;
      navigator.clipboard.writeText(text).then(() => {
        alert("✅ Code copied to clipboard!");
      });
    }
  </script>
</body>
</html>