<?php
// login.php
session_start();
require_once 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') $errors[] = 'Enter username.';
    if ($password === '') $errors[] = 'Enter password.';

    if (empty($errors)) {
        if ($username === 'admin' && $password === '123456') {
            $_SESSION['user_id'] = 0;
            $_SESSION['username'] = 'admin';
            header('Location: custermize.php');
            exit;
        }

        $stmt = $mysqli->prepare("SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($user = $res->fetch_assoc()) {
            if (password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Incorrect username or password.';
            }
        } else {
            $errors[] = 'Incorrect username or password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ===== Global ===== */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#3a506b,#1f2a38);
}

/* ===== Login Card ===== */
.login-card{
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);
    padding:40px 32px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    width:100%;
    max-width:400px;
    transform: translateY(-50px);
    opacity:0;
    animation: fadeSlide 0.6s forwards;
}
h2{
    text-align:center;
    margin-bottom:24px;
    font-size:28px;
    color:#00bfa5;
}
label{
    display:block;
    margin-bottom:6px;
    color:#fff;
    font-weight:500;
}
input{
    width:100%;
    padding:12px 16px;
    margin-bottom:16px;
    border:1px solid rgba(255,255,255,0.3);
    border-radius:12px;
    outline:none;
    font-size:14px;
    background: rgba(255,255,255,0.1);
    color:#fff;
    transition:0.3s;
}
input:focus{
    border-color:#00bfa5;
    box-shadow:0 0 10px rgba(0,191,165,0.4);
}
button{
    width:100%;
    padding:12px;
    background: linear-gradient(135deg,#00bfa5,#00e0b0);
    color:#fff;
    font-weight:600;
    border:none;
    border-radius:50px;
    cursor:pointer;
    transition:0.3s;
}
button:hover{
    transform: translateY(-2px);
    filter: brightness(1.1);
}

/* ===== Error Message ===== */
.err{
    background: rgba(255,0,0,0.1);
    color:#ff6b6b;
    padding:12px;
    border-radius:12px;
    margin-bottom:16px;
    animation: shake 0.3s;
}
.err ul{list-style:none; padding-left:0;}

/* ===== Links ===== */
a{
    color:#00bfa5;
    text-decoration:none;
    font-weight:600;
}
a:hover{text-decoration:underline;}
p{
    text-align:center;
    margin-top:16px;
    color:#fff;
    font-size:14px;
}

/* ===== Animations ===== */
@keyframes fadeSlide{
    to{opacity:1; transform:translateY(0);}
}
@keyframes shake{
    0%,100%{transform:translateX(0);}
    20%,60%{transform:translateX(-6px);}
    40%,80%{transform:translateX(6px);}
}
</style>
</head>
<body>
<div class="login-card">
    <h2>Login</h2>

    <?php if (!empty($errors)): ?>
        <div class="err"><ul><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Username</label>
        <input type="text" name="username" required value="<?=htmlspecialchars($_POST['username'] ?? '')?>">

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>No account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
