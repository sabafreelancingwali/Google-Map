<?php
session_start();
include 'db.php';

if (isset($_SESSION['user_id'])) {
    echo '<script>location.href = "index.php";</script>';
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if (!empty($username) && !empty($pass)) {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hashed_pass);
            $stmt->fetch();

            if (password_verify($pass, $hashed_pass)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $message = "Login successful! Redirecting...";
                echo '<script>setTimeout(() => { location.href = "index.php"; }, 2000);</script>';
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "User not found.";
        }
        $stmt->close();
    } else {
        $message = "Please fill all fields.";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Map Clone</title>
    <style>
        /* Internal CSS - Beautiful, real-looking, amazing with different colors */
        body { font-family: 'Arial', sans-serif; background: linear-gradient(135deg, #f0f4ff, #d9eaff); margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; color: #333; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); width: 400px; text-align: center; border: 2px solid #4a90e2; }
        h1 { color: #4a90e2; font-size: 32px; margin-bottom: 20px; text-shadow: 1px 1px 2px rgba(0,0,0,0.1); }
        form { display: flex; flex-direction: column; }
        input { margin: 10px 0; padding: 15px; border: 1px solid #ccc; border-radius: 8px; font-size: 16px; background: #f9f9f9; transition: border 0.3s; }
        input:focus { border-color: #4a90e2; outline: none; }
        button { background: linear-gradient(135deg, #4a90e2, #007aff); color: white; padding: 15px; border: none; border-radius: 8px; font-size: 18px; cursor: pointer; transition: transform 0.3s, box-shadow 0.3s; }
        button:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(74,144,226,0.5); }
        p { color: #ff3b30; font-size: 14px; margin-top: 10px; }
        a { color: #4a90e2; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
        @media (max-width: 600px) { .container { width: 90%; padding: 20px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p><?php echo $message; ?></p>
        <p>No account? <a href="register.php">Register</a></p>
    </div>
    <script>
        // Internal JS - No separate file
        console.log('Login page loaded');
    </script>
</body>
</html>