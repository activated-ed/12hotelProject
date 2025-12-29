<?php
session_start();
include "db.php";

function safe($v) {
    return htmlspecialchars($v ?? "", ENT_QUOTES, "UTF-8");
}

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $msg = "All fields are required.";
        $msgClass = "error";
    } else {

        $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $user = $res->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["fullname"] = $user["fullname"];

                header("Location: index.php");
                exit;

            } else {
                $msg = "Invalid email or password.";
                $msgClass = "error";
            }
        } else {
            $msg = "Invalid email or password.";
            $msgClass = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}
.box{
    width:360px;
    margin:80px auto;
    background:#fff;
    padding:24px;
    border-radius:10px;
}
input,button{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    background:#2563eb;
    color:white;
    border:none;
    cursor:pointer;
}
.error{background:#fee2e2;color:#991b1b;padding:10px}
.success{background:#dcfce7;color:#166534;padding:10px}
</style>
</head>
<body>

<div class="box">
<h2>Login</h2>

<?php if ($msg): ?>
<div class="<?= safe($msgClass) ?>"><?= safe($msg) ?></div>
<?php endif; ?>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>

<p>Don't have an account? <a href="signup.php">Sign up</a></p>
</div>

</body>
</html>
