<?php
$conn = include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $code = $_POST['code'];

    // Join all instruction fields into one string (with new lines)
    $instructions = array_filter($_POST['instruction']);
    $instruction_text = implode("\n", $instructions);

    $stmt = $conn->prepare("INSERT INTO learnhtml (title, description, code, instruction) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $code, $instruction_text);
    $stmt->execute();

    echo "<script>alert('✅ Lesson saved successfully!'); window.location.href='learnhtmlcustermize.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add HTML Lesson</title>
<style>
body {
  font-family:'Poppins',sans-serif;
  background:#3a506b;
  color:#fff;
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
}
.container {
  background:#1f2a38;
  padding:40px;
  border-radius:20px;
  width:90%;
  max-width:600px;
  box-shadow:0 0 20px rgba(0,0,0,0.3);
}
h2 {
  text-align:center;
  color:#00bfa5;
  margin-bottom:25px;
}
label {
  display:block;
  margin-top:15px;
  margin-bottom:5px;
  font-weight:600;
}
input[type="text"], textarea {
  width:100%;
  padding:10px;
  border:none;
  border-radius:8px;
  background:#2b3a4d;
  color:#fff;
  font-size:1rem;
}
textarea {
  resize:vertical;
  min-height:80px;
}
button {
  background:#00bfa5;
  color:#000;
  border:none;
  padding:12px 20px;
  border-radius:10px;
  cursor:pointer;
  margin-top:20px;
  font-weight:600;
  transition:0.3s;
}
button:hover { background:#00e0b0; }
.add-btn {
  background:#009b85;
  margin-top:10px;
}
.add-btn:hover { background:#00bfa5; }
.back-btn {
  background:#ff4b5c;
  color:#fff;
  float:right;
  margin-top:10px;
}
.back-btn:hover { background:#ff2a3d; }
</style>
</head>
<body>
<div class="container">
  <h2>Add HTML Lesson</h2>
  <form method="POST">
    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Description:</label>
    <textarea name="description" required></textarea>

    <label>Code:</label>
    <textarea name="code" required></textarea>

    <label>Instructions:</label>
    <div id="instruction-fields">
      <input type="text" name="instruction[]" placeholder="Instruction 1" required>
    </div>
    <button type="button" class="add-btn" onclick="addInstruction()">➕ Add Instruction</button>

    <button type="submit">💾 Save</button>
    <button type="button" class="back-btn" onclick="window.location.href='index.php'">⬅ Back</button>
  </form>
</div>

<script>
let instructionCount = 1;

function addInstruction() {
  instructionCount++;
  const container = document.getElementById('instruction-fields');
  const newInput = document.createElement('input');
  newInput.type = 'text';
  newInput.name = 'instruction[]';
  newInput.placeholder = `Instruction ${instructionCount}`;
  newInput.style.marginTop = '8px';
  container.appendChild(newInput);
}
</script>
</body>
</html>
