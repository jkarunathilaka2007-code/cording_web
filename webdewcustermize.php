<?php
$db = require 'db.php';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $basic_code = $_POST['basic_code'] ?? '';
    $css_codes = $_POST['css_code'] ?? [];
    $css_links = $_POST['css_link'] ?? [];

    if ($name === '') $errors[] = "Name required.";

    // Build JSON array for CSS + images
    $css_entries = [];
    for ($i = 0; $i < count($css_codes); $i++) {
        $c = trim($css_codes[$i] ?? '');
        $l = trim($css_links[$i] ?? '');
        $img_paths = [];

        // Handle multiple image upload for this CSS entry
        if (!empty($_FILES['css_images']['name'][$i])) {
            foreach ($_FILES['css_images']['name'][$i] as $key => $filename) {
                if ($_FILES['css_images']['error'][$i][$key] === 0) {
                    $tmp_name = $_FILES['css_images']['tmp_name'][$i][$key];
                    $target_dir = "uploads/webdev_images/";
                    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

                    // Keep original name (safe)
                    $safe_name = preg_replace("/[^a-zA-Z0-9_\.-]/","_", $filename);
                    $target_file = $target_dir . $safe_name;

                    // Avoid overwrite by appending number if needed
                    $count = 1;
                    $file_info = pathinfo($target_file);
                    while(file_exists($target_file)){
                        $target_file = $file_info['dirname'] . '/' . $file_info['filename'] . "_$count." . $file_info['extension'];
                        $count++;
                    }

                    if (move_uploaded_file($tmp_name, $target_file)) {
                        $img_paths[] = $target_file;
                    }
                }
            }
        }

        if ($c !== '' || $l !== '' || !empty($img_paths)) {
            $css_entries[] = ['code'=>$c,'link'=>$l,'images'=>$img_paths];
        }
    }

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO webdev (name, basic_code, css_entries) VALUES (?, ?, ?)");
        if (!$stmt) die("Prepare failed: " . $db->error);
        $css_json = json_encode($css_entries, JSON_UNESCAPED_UNICODE);
        $stmt->bind_param("sss", $name, $basic_code, $css_json);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            $success = "Saved successfully.";
            $name = $basic_code = '';
        } else $errors[] = "Failed to save data.";
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>WebDev Customize</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background: linear-gradient(135deg,#001f3f,#002955);color:#f5f5f5;padding:20px;}
.to-home{position:fixed;top:20px;left:20px;background: linear-gradient(135deg,#00bcd4,#8e24aa);color:#fff;border:none;border-radius:12px;padding:10px 16px;font-weight:700;cursor:pointer;text-decoration:none;z-index:100;}
.to-home:hover{filter: brightness(1.1);transform: translateY(-2px);}
form{background: rgba(255,255,255,0.05);padding:25px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.4);max-width:900px;margin:auto;}
label{display:block;margin-top:15px;font-weight:600;}
input[type=text], textarea{width:100%;padding:12px;border-radius:12px;border:none;outline:none;margin-top:6px;font-family:'Roboto Mono',monospace;background: rgba(255,255,255,0.1);color:#fff;transition:0.3s;}
input[type=text]:focus, textarea:focus{background: rgba(0,188,212,0.15);box-shadow:0 0 8px rgba(0,188,212,0.3);}
textarea{min-height:150px; resize:vertical;}
hr{border:none;height:1px;background: rgba(255,255,255,0.2);margin:20px 0;border-radius:4px;}
.btn{background: linear-gradient(135deg,#00bcd4,#8e24aa);color:#fff;border:none;border-radius:12px;padding:8px 16px;font-weight:600;cursor:pointer;transition:0.3s;margin-top:10px;}
.btn:hover{filter: brightness(1.15);transform: translateY(-2px);}
.small-preview{white-space:pre-wrap;max-height:120px;overflow:hidden;border-radius:12px;border:1px solid rgba(0,188,212,0.5);padding:10px;margin-top:6px;background: rgba(0,0,0,0.2);box-shadow:0 2px 10px rgba(0,188,212,0.2);font-family:'Roboto Mono',monospace;}
.pair{display:flex;gap:10px;margin-top:8px;}
.pair input{flex:1;background: rgba(255,255,255,0.1);color:#fff;}
.remove-btn{background:#ff5252;font-weight:700;}
.remove-btn:hover{filter: brightness(1.1);}
h1{text-align:center; margin-bottom:25px; color:#00ff66; text-shadow:0 0 8px rgba(0,255,100,0.3);}
h3{margin-top:20px;color:#00bcd4;text-shadow:0 0 4px rgba(0,188,212,0.3);}
</style>
</head>
<body>
<a href="index.php" class="to-home">To Home</a>
<h1>අලුත් WebDev Entry එකක් එක් කරන්න</h1>

<?php if($errors): ?>
<div style="color:#ff6b6b; margin-bottom:15px"><?=implode('<br>', $errors)?></div>
<?php endif; ?>
<?php if($success): ?>
<div style="color:#00ff66; margin-bottom:15px"><?=$success?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
<label>Name</label>
<input type="text" name="name" value="<?=htmlspecialchars($name ?? '')?>" required>

<label>Basic Code</label>
<textarea name="basic_code" id="basic_code"><?=htmlspecialchars($basic_code ?? '')?></textarea>

<div style="margin-top:12px">
    <strong>Preview (small):</strong>
    <div id="preview" class="small-preview"></div>
    <button type="button" id="read_more" class="btn">Read more</button>
</div>

<hr>
<h3>CSS codes + links + images</h3>
<div id="css_container">
    <div class="pair">
        <input name="css_code[]" placeholder="CSS code or description">
        <input name="css_link[]" placeholder="link (optional)">
        <input type="file" name="css_images[0][]" multiple>
        <button type="button" class="remove-btn btn" onclick="this.parentNode.remove()">-</button>
    </div>
</div>
<button type="button" id="add_css" class="btn">+ Add CSS</button>

<hr>
<button type="submit" class="btn">Save</button>
</form>

<script>
const preview = document.getElementById('preview');
const basic = document.getElementById('basic_code');
const readMoreBtn = document.getElementById('read_more');

function updatePreview(){
    const text = basic.value || '';
    if(text.length <=300){
        preview.textContent = text;
        readMoreBtn.style.display='none';
    } else {
        preview.textContent = text.slice(0,300)+'...';
        readMoreBtn.style.display='inline-block';
    }
}
basic.addEventListener('input', updatePreview);
updatePreview();

readMoreBtn.addEventListener('click', ()=>{
    const w = window.open("", "_blank", "width=800,height=600,scrollbars=1");
    w.document.write("<pre style='white-space:pre-wrap;font-family:monospace;padding:12px;'>"+ (basic.value || '') +"</pre>");
});

document.getElementById('add_css').addEventListener('click', ()=>{
    const index = document.querySelectorAll('#css_container .pair').length;
    const c = document.createElement('div');
    c.className='pair';
    c.innerHTML=`<input name="css_code[]" placeholder="CSS code or description">
                 <input name="css_link[]" placeholder="link (optional)">
                 <input type="file" name="css_images[${index}][]" multiple>
                 <button type="button" class="remove-btn btn" onclick="this.parentNode.remove()">-</button>`;
    document.getElementById('css_container').appendChild(c);
});
</script>
</body>
</html>
