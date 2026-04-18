<?php
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

$msg = '';
$msgColor = 'red';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? '';
    $username = $_POST["username"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';
  
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    try {
        // Check if username or email exists
        $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username OR email = :email");
        $check->execute([':username' => $username, ':email' => $email]);
        if ($check->fetchColumn() > 0) {
            $msg = "Username or Email already exists.";
        } else {
            // Insert the user into the database
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, username, email, password) 
                 VALUES (:name, :username, :email, :password)"
            );
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":password", $hashed_password);
            $stmt->execute();
            
            $msg = "Registration Successful! Redirecting to login...";
            $msgColor = 'green';
            echo '<script>setTimeout(function() { window.location.href = "login.php"; }, 2000);</script>';
        }
    } catch(PDOException $e) {
        $msg = "Registration failed: " . htmlspecialchars($e->getMessage());
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section style="max-width: 400px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="color: var(--main-color, #9F5C44)">Register</h2>
    <?php if($msg): ?>
        <p style="color: <?= $msgColor ?>; font-weight: bold; text-align: center;"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <form method="post" action="register.php">
        <label for="name" style="display:block; margin-bottom: 5px;">Full Name</label>
        <input type="text" id="name" name="name" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">

        <label for="username" style="display:block; margin-bottom: 5px;">Username</label>
        <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        
        <label for="email" style="display:block; margin-bottom: 5px;">Email</label>
        <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">

        <label for="password" style="display:block; margin-bottom: 5px;">Password</label>
        <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">

        <button type="submit" style="width: 100%; padding: 10px; background-color: var(--main-color, #9F5C44); color: white; border: none; border-radius: 5px; cursor: pointer;">Register</button>
    </form>
    <p style="margin-top: 15px; text-align: center;">Already have an account? <a href="login.php" style="color: var(--main-color, #9F5C44);">Login</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>