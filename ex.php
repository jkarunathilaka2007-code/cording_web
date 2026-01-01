<?php
require 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) die("Invalid ID");

$stmt = $mysqli->prepare("SELECT * FROM webdev WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
if (!$data) die("Entry not found.");

$css_entries = json_decode($data['css_entries'], true) ?? [];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($data['name'])?></title>
<style>
:root{
  --bg1:#001f3f;   /* Dark navy blue */
  --bg2:#002955;   /* Slightly lighter dark blue */
  --accent1:#00bcd4;
  --accent2:#8e24aa;
  --text:#f5f5f5;
  --muted:#b0bec5;
  --radius:12px;
  --neon-color:#00ff66; /* soft green neon accent */
}
*{box-sizing:border-box}
body{
  margin:0;padding:24px;
  font-family:'Poppins',sans-serif;
  background:linear-gradient(135deg,var(--bg1),var(--bg2));
  color:var(--text);
  display:flex;justify-content:center;
}
.container{width:min(1100px,96%);display:flex;flex-direction:column;gap:24px}
.header{display:flex;align-items:center;gap:16px;animation:fadeIn 1s ease}
.logo{width:60px;height:60px;border-radius:var(--radius);background:linear-gradient(135deg,var(--accent1),var(--accent2));display:flex;align-items:center;justify-content:center;box-shadow:0 6px 25px rgba(0,0,0,0.4);animation:float 3s ease-in-out infinite alternate}
.logo svg{width:30px;height:30px;fill:#fff}
.title{font-size:24px;font-weight:700;color:#fff}
.subtitle{font-size:14px;color:var(--muted)}
.card{
  background:rgba(255,255,255,0.05);
  border-radius:var(--radius);
  padding:20px;
  box-shadow:0 8px 30px rgba(0,0,0,0.4);
  backdrop-filter:blur(6px);
  animation:fadeInUp 0.8s ease;
}

/* ✅ CODE BOX — soft neon green with green text */
.code-box{
  white-space:pre-wrap;
  background:rgba(0,0,0,0.45);
  border-radius:10px;
  padding:14px;
  font-family:'Roboto Mono',monospace;
  font-size:13px;
  color:#b8ffb8; /* subtle green code text */
  overflow:auto;
  max-height:400px;
  border:1px solid rgba(0,255,100,0.35);
  box-shadow:0 0 10px rgba(0,255,100,0.2);
  transition:all .4s ease;
}
.code-box:hover{
  box-shadow:0 0 16px rgba(0,255,100,0.3);
}

/* ✅ Tables inside code — centered & styled */
.code-box table {
  margin: 0 auto;
  border-collapse: collapse;
  width: 90%;
  background: rgba(255,255,255,0.05);
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,255,100,0.2);
}
.code-box th, 
.code-box td {
  border: 1px solid rgba(255,255,255,0.1);
  padding: 8px 12px;
  text-align: center;
  color: #b8ffb8;
}
.code-box th {
  background: linear-gradient(90deg, var(--accent1), var(--accent2));
  color: #fff;
  font-weight: 600;
}

/* ✅ Buttons — clean, minimal */
.btn{
  background:linear-gradient(90deg,var(--accent1),var(--accent2));
  border:none;
  padding:10px 16px;
  border-radius:8px;
  color:#fff;
  font-weight:600;
  cursor:pointer;
  transition:all .3s ease;
  box-shadow:0 3px 10px rgba(0,0,0,0.4);
}
.btn:hover{
  transform:translateY(-3px);
  filter:brightness(1.08);
}
.btn.secondary{background:linear-gradient(90deg,#43a047,#00e676)}
.btn.small{padding:8px 12px;font-size:13px}

/* ✅ Card title with subtle neon */
.card h1 {
  text-align:center;
  color:var(--neon-color);
  text-shadow:0 0 5px rgba(0,255,100,0.4);
  letter-spacing:1px;
  font-weight:700;
  margin-bottom:16px;
}

.details-summary{font-weight:700;font-size:17px;cursor:pointer;display:flex;align-items:center;gap:10px}
.preview-pair{display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:start;margin-top:10px}
.iframe-preview{
  width:100%;
  height:400px;
  border-radius:10px;
  border:1px solid rgba(0,255,100,0.25);
  background:#001f3f;
  opacity:0;
  transform:translateY(20px);
  transition:all .6s ease, box-shadow .4s ease;
}
.iframe-preview.active{
  opacity:1;
  transform:translateY(0);
  box-shadow:0 0 12px rgba(0,255,100,0.2);
}
.hidden{display:none}
.list-buttons{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
.sep{height:1px;background:rgba(255,255,255,0.1);margin:10px 0;border-radius:4px}

@keyframes fadeIn{from{opacity:0;}to{opacity:1;}}
@keyframes fadeInUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
@keyframes float{from{transform:translateY(0);}to{transform:translateY(-8px);}}

@media(max-width:800px){.preview-pair{grid-template-columns:1fr;}}
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 1 18 0a9 9 0 0 1-18 0z"/></svg></div>
    <div>
      <div class="title"><?=htmlspecialchars($data['name'])?></div>
      <div class="subtitle">Enhanced Professional Design</div>
    </div>
  </div>

  <!-- Basic Code Section -->
  <div class="card">
    <h1>Basic Code</h1>
    <div class="preview-pair">
      <div class="code-box" id="basic_code"><?=htmlspecialchars($data['basic_code'])?></div>
      <iframe class="iframe-preview active" id="basic_preview" srcdoc="<?=htmlspecialchars($data['basic_code'], ENT_QUOTES)?>"></iframe>
    </div>
    <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;justify-content:center">
      <button class="btn" onclick="copyCode('basic_code')">Copy Basic Code</button>
    </div>
  </div>

  <!-- CSS Section -->
  <div class="card">
    <details open>
      <summary class="details-summary">With CSS</summary>
      <div class="sep"></div>
      <?php if ($css_entries): ?>
        <div class="list-buttons">
          <?php foreach($css_entries as $i => $entry): ?>
            <button class="btn small" style="background:linear-gradient(90deg,#2196f3,#3f51b5)" data-index="<?=$i?>" onclick="showCss(<?=$i?>)">CSS Page <?=($i+1)?></button>
          <?php endforeach; ?>
        </div>
        <div id="css-panel" class="hidden">
          <div class="preview-pair">
            <div class="code-box" id="css-code"></div>
            <iframe class="iframe-preview" id="css-preview"></iframe>
          </div>
          <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;justify-content:center">
            <button class="btn" onclick="copyCode('css-code')">Copy Code</button>
            <button class="btn secondary" id="hide-css">Hide Preview</button>
          </div>
        </div>
      <?php else: ?>
        <p>No CSS entries found.</p>
      <?php endif; ?>
    </details>
  </div>

</div>

<script>
const cssEntries = <?=json_encode($css_entries, JSON_UNESCAPED_UNICODE)?>;
function $(id){return document.getElementById(id);} 
function copyCode(id){navigator.clipboard.writeText($(id).textContent);alert('✅ Code copied!');}
function activatePreview(frame){frame.classList.remove('active');setTimeout(()=>frame.classList.add('active'),50);}
function showCss(i){const e=cssEntries[i];$('css-panel').classList.remove('hidden');$('css-code').textContent=e.code;$('css-preview').srcdoc=e.code;activatePreview($('css-preview'));}
$('hide-css')?.addEventListener('click',()=> $('css-panel').classList.add('hidden'));
</script>
</body>
</html>
