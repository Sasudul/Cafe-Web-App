<?php
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

// Clear the cart
$_SESSION['cart'] = [];
// Optionally clear the cart for the user in the database too
if(isset($_SESSION['user_id'])){
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

include __DIR__ . '/includes/header.php'; 
?>
<section style="max-width: 600px; margin: 40px auto; padding: 40px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center;">
    <h2 style="color: var(--main-color, #9F5C44); font-size: 32px; margin-bottom: 20px;">Order Placed Successfully!</h2>
    <p style="font-size: 18px; margin-bottom: 30px;">Thank you for your purchase. 10% of the profits from your order goes towards cancer patient treatments.</p>
    
    <div style="background-color: #f9f9f9; padding: 20px; border-radius: 5px; margin-bottom: 30px;">
        <p style="margin-bottom: 10px;">Your order will be processed shortly.</p>
        <p>A confirmation email has been sent to your provided address (mock).</p>
    </div>

    <a href="shop.php" style="background-color: var(--main-color, #9F5C44); color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;">Return to Shop</a>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>