<?php
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}
$cartEmpty = empty($_SESSION["cart"]);
$user_id = $_SESSION['user_id'] ?? null;

// Handle cart updates (quantity, add product, or remove)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);

    if (isset($_POST['update'])) {
        if ($quantity > 0) {
            $_SESSION["cart"][$product_id] = $quantity;
            updateCartTable($pdo, $product_id, $quantity, $user_id);
        } else {
            unset($_SESSION["cart"][$product_id]);
            removeFromCartTable($pdo, $product_id, $user_id);
        }
        header("Location: cart.php");
        exit();
    } elseif (isset($_POST['remove'])) {
        unset($_SESSION["cart"][$product_id]);
        removeFromCartTable($pdo, $product_id, $user_id);
        header("Location: cart.php");
        exit();
    }
}

// Function to update cart in DB
function updateCartTable($pdo, $productId, $quantity, $userId) {
    if (!$userId) return;
    $stmt = $pdo->prepare("SELECT id FROM cart WHERE product_id = ? AND user_id = ?");
    $stmt->execute([$productId, $userId]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->execute([$quantity, $existing['id']]);
    } else {
        $insert = $pdo->prepare("INSERT INTO cart (product_id, quantity, user_id) VALUES (?, ?, ?)");
        $insert->execute([$productId, $quantity, $userId]);
    }
}

// Function to remove from cart in DB
function removeFromCartTable($pdo, $productId, $userId) {
    if (!$userId) return;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE product_id = ? AND user_id = ?");
    $stmt->execute([$productId, $userId]);
}

// Fetch the product details for the items in the cart
$productDetails = [];
$total = 0;
if (!$cartEmpty) {
    $ids = array_keys($_SESSION["cart"]);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price, image_url FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    while ($row = $stmt->fetch()) {
        $productDetails[$row['id']] = $row;
    }
    
    // Calculate total
    foreach ($_SESSION["cart"] as $id => $qty) {
        if(isset($productDetails[$id])) {
            $total += $productDetails[$id]['price'] * $qty;
        }
    }
}

include __DIR__ . '/includes/header.php'; 
?>
<section style="max-width: 900px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="color: var(--main-color, #9F5C44)">Your Shopping Cart</h2>

    <?php if ($cartEmpty): ?>
        <p style="text-align: center; margin-top: 30px; font-size: 18px;">Your cart is currently empty!</p>
        <div style="text-align: center; margin-top: 20px;">
            <a href="shop.php" style="background-color: var(--main-color, #9F5C44); color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Go to Shop</a>
        </div>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background-color: var(--second-color, #644C2C); color: white;">
                    <th style="padding: 12px; border: 1px solid #ccc;">Product</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Price</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Quantity</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Total</th>
                    <th style="padding: 12px; border: 1px solid #ccc;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION["cart"] as $productId => $quantity): 
                    if(!isset($productDetails[$productId])) continue;
                    $product = $productDetails[$productId];
                    $itemTotal = $product['price'] * $quantity;
                ?>
                <tr>
                    <td style="padding: 12px; border: 1px solid #ccc; text-align: center;">
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover; vertical-align: middle; margin-right: 10px;">
                        <?= htmlspecialchars($product['name']) ?>
                    </td>
                    <td style="padding: 12px; border: 1px solid #ccc; text-align: center;"><?= number_format($product['price'], 2) ?> LKR</td>
                    <td style="padding: 12px; border: 1px solid #ccc; text-align: center;">
                        <form method="post" style="display: inline-flex; align-items: center;">
                            <input type="hidden" name="product_id" value="<?= $productId ?>">
                            <input type="number" name="quantity" value="<?= $quantity ?>" min="1" max="10" style="width: 60px; padding: 5px; text-align: center; margin-right: 10px;">
                            <button type="submit" name="update" style="background-color: var(--main-color, #9F5C44); color: white; padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer;">Update</button>
                        </form>
                    </td>
                    <td style="padding: 12px; border: 1px solid #ccc; text-align: center; font-weight: bold;"><?= number_format($itemTotal, 2) ?> LKR</td>
                    <td style="padding: 12px; border: 1px solid #ccc; text-align: center;">
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?= $productId ?>">
                            <button type="submit" name="remove" style="background-color: #d9534f; color: white; padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer;">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 30px; text-align: right;">
            <h3 style="color: var(--main-color, #9F5C44);">Grand Total: <?= number_format($total, 2) ?> LKR</h3>
        </div>

        <div style="margin-top: 30px; display: flex; justify-content: space-between;">
            <a href="shop.php" style="background-color: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Continue Shopping</a>
            <a href="checkout.php" style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>