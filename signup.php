<?php
session_start();
include "db.php";

function safe($v) {
    return htmlspecialchars($v ?? "", ENT_QUOTES, "UTF-8");
}

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm_password"] ?? "";

    // ======================
    // VALIDATION
    // ======================
    if ($fullname === "" || $email === "" || $password === "" || $confirm === "") {
        $msg = "All fields are required.";
        $msgClass = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email format.";
        $msgClass = "error";

    } elseif (strlen($password) < 8) {
        $msg = "Password must be at least 8 characters.";
        $msgClass = "error";

    } elseif ($password !== $confirm) {
        $msg = "Passwords do not match.";
        $msgClass = "error";

    } else {

        // ======================
        // CHECK EMAIL EXISTS
        // ======================
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $msg = "Email already registered. Please login.";
            $msgClass = "error";
        } else {

            // ======================
            // INSERT USER
            // ======================
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $fullname, $email, $hashed);

            if ($stmt->execute()) {
                $msg = "Account created successfully. You can login now.";
                $msgClass = "success";
            } else {
                $msg = "Something went wrong. Please try again.";
                $msgClass = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>

<style>
*{box-sizing:border-box}
body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:0;
}
.box{
    width:360px;
    max-width:92%;
    margin:80px auto;
    background:#fff;
    padding:24px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}
h2{margin:0 0 14px}
input{
    width:100%;
    padding:10px 12px;
    margin:10px 0;
    border:1px solid #d1d5db;
    border-radius:8px;
    outline:none;
}
input:focus{border-color:#2563eb}
button{
    width:100%;
    padding:10px 12px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}
button:hover{opacity:.95}
.msg{
    margin:10px 0;
    padding:10px 12px;
    border-radius:8px;
    font-size:14px;
}
.error{background:#fee2e2;color:#991b1b}
.success{background:#dcfce7;color:#166534}
.small{
    font-size:13px;
    color:#6b7280;
    margin-top:10px
}
a{color:#2563eb;text-decoration:none}
a:hover{text-decoration:underline}
</style>
</head>

<body>

<div class="box">
    <h2>Create Account</h2>

    <?php if ($msg): ?>
        <div class="msg <?= safe($msgClass) ?>">
            <?= safe($msg) ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <input type="text" name="fullname" placeholder="Full Name"
               value="<?= safe($_POST['fullname'] ?? '') ?>" required>

        <input type="email" name="email" placeholder="Email"
               value="<?= safe($_POST['email'] ?? '') ?>" required>

        <input type="password" name="password"
               placeholder="Password (min 8 chars)" required>

        <input type="password" name="confirm_password"
               placeholder="Confirm Password" required>

        <button type="submit">Sign Up</button>
    </form>

    <p class="small">
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
