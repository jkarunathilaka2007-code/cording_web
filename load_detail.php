<?php
$conn = new mysqli("localhost", "root", "", "cordingweb_db");
if ($conn->connect_error) { die("DB Error"); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM html WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    echo "<p style='color:red;'>No record found!</p>";
    exit;
}

$row = $result->fetch_assoc();
$code = $row['code'];
?>

<style>
.viewer-container {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
iframe {
  width: 100%;
  height: 400px;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-top: 10px;
}
pre {
  background: #f4f4f4;
  padding: 10px;
  border-radius: 8px;
  white-space: pre-wrap;
  word-wrap: break-word;
  display: none;
}
button {
  margin: 5px;
  padding: 8px 16px;
  border: none;
  background: #007bff;
  color: white;
  border-radius: 5px;
  cursor: pointer;
}
button:hover { background: #0056b3; }
</style>

<div class="viewer-container">
  <div>
    <button id="showCodeBtn">Code</button>
    <button id="previewBtn">Preview</button>
    <button id="hideBtn">Hide</button>
    <button id="copyBtn">Copy</button>
  </div>

  <pre id="codeBlock"><?php echo htmlspecialchars($code); ?></pre>
  <iframe id="previewFrame"></iframe>
</div>

<script>
const codeBlock = document.getElementById("codeBlock");
const previewFrame = document.getElementById("previewFrame");
const showCodeBtn = document.getElementById("showCodeBtn");
const previewBtn = document.getElementById("previewBtn");
const hideBtn = document.getElementById("hideBtn");
const copyBtn = document.getElementById("copyBtn");

// AUTO preview on load
previewFrame.srcdoc = <?php echo $code; ?>;
previewFrame.style.display = "block";

showCodeBtn.onclick = () => {
  previewFrame.style.display = "none";
  codeBlock.style.display = "block";
};

previewBtn.onclick = () => {
  codeBlock.style.display = "none";
  previewFrame.style.display = "block";
  previewFrame.srcdoc = <?php echo $code; ?>;
};

hideBtn.onclick = () => {
  codeBlock.style.display = "none";
  previewFrame.style.display = "none";
};

copyBtn.onclick = () => {
  navigator.clipboard.writeText(codeBlock.innerText)
    .then(() => alert("Code copied to clipboard!"))
    .catch(() => alert("Copy failed!"));
};
</script>