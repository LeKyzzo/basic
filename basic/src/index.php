<?php
require __DIR__.'/utils.php';
start_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        global $USERS;
        $user = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';

        if (isset($USERS[$user]) && password_verify($pass, $USERS[$user])) {
            session_regenerate_id(true); // prevent session fixation
            $_SESSION['user'] = $user;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid credentials';
        }
    }
}
?>
<!doctype html>
<html>
<head><title>Login – Basic</title></head>
<body>
<h2>Login (basic)</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
    Username: <input name="username" autocomplete="username"><br>
    Password: <input type="password" name="password" autocomplete="current-password"><br>
    <button type="submit">Log in</button>
</form>
</body>
</html>