<?php
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? '';
    $password = $_POST["password"] ?? '';

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            session_start();
            $_SESSION["user"] = $user;
            $_SESSION["user_id"] = $user['id']; // Storing standard ID for standard usage

            echo '<script type="text/javascript">
                window.onload = function () {
                    alert("Welcome to Goofy Cafe!");
                    window.location.href = "shop.php"; 
                };
            </script>';
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } catch (PDOException $e) {
        $error = "Connection failed: " . htmlspecialchars($e->getMessage());
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section style="max-width: 400px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="color: var(--main-color, #9F5C44)">Login</h2>
    <?php if($error): ?>
        <p style="color: red; font-weight: bold;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label for="username" style="display:block; margin-bottom: 5px;">Username</label>
        <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">

        <label for="password" style="display:block; margin-bottom: 5px;">Password</label>
        <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">

        <button type="submit" style="width: 100%; padding: 10px; background-color: var(--main-color, #9F5C44); color: white; border: none; border-radius: 5px; cursor: pointer;">Login</button>
    </form>
    <p style="margin-top: 15px; text-align: center;">Don't have an account? <a href="register.php" style="color: var(--main-color, #9F5C44);">Register</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>