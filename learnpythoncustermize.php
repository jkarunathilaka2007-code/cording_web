<?php
$conn = include 'db.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=$_POST['title'];
  $description=$_POST['description'];
  $code=$_POST['code'];
  $instructions=array_filter($_POST['instruction']);
  $instruction_text=implode("\n",$instructions);

  $stmt=$conn->prepare("INSERT INTO learnpython (title,description,code,instruction) VALUES (?,?,?,?)");
  $stmt->bind_param("ssss",$title,$description,$code,$instruction_text);
  $stmt->execute();

  echo "<script>alert('✅ Python lesson saved!'); window.location.href='learnpythoncustermize.php';</script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Python Lesson</title>
<style>
body {
  font-family:'Poppins',sans-serif;
  background:#2c3e50;
  color:#fff;
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
}
.container {
  background:#1a252f;
  padding:40px;
  border-radius:20px;
  width:90%;
  max-width:600px;
  box-shadow:0 0 20px rgba(0,0,0,0.3);
}
h2 {
  text-align:center;
  color:#f1c40f;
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
  background:#22313f;
  color:#fff;
  font-size:1rem;
}
textarea { min-height:80px; resize:vertical; }
button {
  background:#f1c40f;
  color:#000;
  border:none;
  padding:12px 20px;
  border-radius:10px;
  cursor:pointer;
  margin-top:20px;
  font-weight:600;
  transition:0.3s;
}
button:hover { background:#f9d423; }
.add-btn { background:#d4ac0d; margin-top:10px; }
.add-btn:hover { background:#f1c40f; }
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
  <h2>Add Python Lesson</h2>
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
let count=1;
function addInstruction(){
  count++;
  const div=document.createElement('input');
  div.type='text';
  div.name='instruction[]';
  div.placeholder=`Instruction ${count}`;
  div.style.marginTop='8px';
  document.getElementById('instruction-fields').appendChild(div);
}
</script>
</body>
</html>
