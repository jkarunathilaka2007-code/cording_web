<?php
// register.php
session_start();
require_once 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $nickname = trim($_POST['nickname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $birthday = trim($_POST['birthday'] ?? '');
    $job = trim($_POST['job'] ?? '');

    if (strlen($username) < 3) $errors[] = 'Username at least 3 characters.';
    if ($nickname === '') $errors[] = 'Nickname is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $password_confirm) $errors[] = 'Passwords do not match.';
    if ($birthday === '') $errors[] = 'Birthday is required.';
    if ($job === '') $errors[] = 'Job is required.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) $errors[] = 'Username or email already exists.';
        $stmt->close();
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("INSERT INTO users (username, nickname, email, password_hash, birthday, job) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $username, $nickname, $email, $password_hash, $birthday, $job);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['username'] = $username;
            header('Location: login.php');
            exit;
        } else {
            $errors[] = 'Database error: could not create account.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ===== Global ===== */
* {box-sizing:border-box; margin:0; padding:0; font-family:'Poppins',sans-serif;}
body {
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#3a506b,#1f2a38);
    padding:20px;
}

/* ===== Form Card ===== */
.form-card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);
    padding:40px 32px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    width:100%;
    max-width:500px;
    animation: fadeIn 0.8s ease forwards;
}

/* Heading */
.form-card h2 {text-align:center; margin-bottom:24px; color:#00bfa5;}

/* Error message */
.err {background: rgba(255,0,0,0.1); color:#ff6b6b; padding:12px; border-radius:12px; margin-bottom:16px; animation: shake 0.3s;}
.err ul {list-style:none; padding-left:0;}

/* Labels & Inputs */
.form-card label {display:block; margin-top:15px; color:#fff; font-weight:500;}
.form-card input {
    width:100%;
    padding:12px 16px;
    margin-top:6px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.1);
    color:#fff;
    font-size:14px;
    outline:none;
    transition:0.3s;
}
.form-card input:focus {border-color:#00bfa5; box-shadow:0 0 10px rgba(0,191,165,0.4);}

/* Submit button */
.form-card button {
    margin-top:20px;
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
.form-card button:hover {
    transform:translateY(-2px);
    filter: brightness(1.1);
    box-shadow:0 5px 15px rgba(0,191,165,0.3);
}

/* Links */
.form-card p {text-align:center; margin-top:16px; color:#fff; font-size:14px;}
.form-card a {color:#00bfa5; font-weight:500; text-decoration:none; transition:0.3s;}
.form-card a:hover {color:#00e0b0;}

/* Animations */
@keyframes fadeIn {0%{opacity:0; transform:translateY(-20px);} 100%{opacity:1; transform:translateY(0);}}
@keyframes shake {0%,100%{transform:translateX(0);} 20%,60%{transform:translateX(-6px);} 40%,80%{transform:translateX(6px);}}
</style>
</head>
<body>

<div class="form-card">
    <h2>Create Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="err"><ul><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Username</label>
        <input type="text" name="username" required value="<?=htmlspecialchars($_POST['username'] ?? '')?>">

        <label>Nickname</label>
        <input type="text" name="nickname" required value="<?=htmlspecialchars($_POST['nickname'] ?? '')?>">

        <label>Email</label>
        <input type="email" name="email" required value="<?=htmlspecialchars($_POST['email'] ?? '')?>">

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="password_confirm" required>

        <label>Birthday</label>
        <input type="date" name="birthday" required value="<?=htmlspecialchars($_POST['birthday'] ?? '')?>">

        <label>Job</label>
        <input type="text" name="job" required value="<?=htmlspecialchars($_POST['job'] ?? '')?>">

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>
