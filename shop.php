<?php
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Check if the add to cart button is clicked
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_to_cart"])) {
    $product_id = (int)$_POST["product_id"];
    $product_quantity = (int)$_POST["product_quantity"];
    $user_id = $_SESSION['user_id'] ?? null;

    if ($product_quantity > 0) {
        // Add to session cart
        if (isset($_SESSION["cart"][$product_id])) {
            $_SESSION["cart"][$product_id] += $product_quantity;
        } else {
            $_SESSION["cart"][$product_id] = $product_quantity;
        }

        // Add to DB cart if user is logged in
        if ($user_id !== null) {
            $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE product_id = ? AND user_id = ?");
            $stmt->execute([$product_id, $user_id]);
            $existing = $stmt->fetch();

            if ($existing) {
                // Update quantity
                $update = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
                $update->execute([$product_quantity, $existing['id']]);
            } else {
                // Insert new
                $insert = $pdo->prepare("INSERT INTO cart (product_id, quantity, user_id) VALUES (?, ?, ?)");
                $insert->execute([$product_id, $product_quantity, $user_id]);
            }
        }
    }
    header("Location: cart.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();

include __DIR__ . '/includes/header.php'; 
?>
<!-- HERO SECTION -->
<section class="home" id="home">
    <div class="content">
        <h3>Welcome to Cafe Cancer</h3>
        <p><strong>We are open 9:00 AM to 9:00 PM.</strong></p>
        <a href="#products" class="btn text-decoration-none" style="background-color: var(--main-color, #9F5C44); padding: 10px 20px; color: white; display: inline-block; border-radius: 5px;">Order Now!</a>
    </div>
</section>

<!-- ABOUT US SECTION -->
<section class="about" id="about">
    <h1 class="heading"><span>About</span> Us</h1>
    <div class="row g-0" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 20px;">
        <div class="image" style="flex: 1 1 400px; text-align: center;">
            <img src="assets/images/about-img.png" alt="About Us" class="img-fluid" style="max-width: 100%; border-radius: 10px;">
        </div>
        <div class="content" style="flex: 1 1 400px; padding: 20px;">
            <h3 style="color: var(--main-color, #9F5C44);">Welcome to Our Café!</h3>
            <p>
                Welcome to our Café. The largest and the most preferred café chain at your service, brewing happiness across the island. 
                Cafe Cancer is a special cafe that donates 10% of the profits to cancer patient treatments.
            </p>
            <p>
                We provide an exceptional program catered to coffee enthusiasts, offering fantastic perks, exclusive promotions, and special discounts.
            </p>
            <a href="#products" class="btn text-decoration-none" style="background-color: var(--main-color, #9F5C44); padding: 10px 20px; color: white; display: inline-block; border-radius: 5px; margin-top: 10px;">Check Products</a>
        </div>
    </div>
</section>

<!-- PRODUCTS SECTION -->
<section class="products" id="products">
    <h1 class="heading"><span>Our</span> Products</h1>
    <ul style="display: flex; flex-wrap: wrap; justify-content: center; list-style: none; padding: 0; gap: 20px;">
        <?php foreach($products as $product): ?>
        <li style="border: 1px solid #ccc; border-radius: 10px; padding: 20px; background: #fff; text-align: center; width: 300px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            <h3 style="min-height: 50px;"><?= htmlspecialchars($product['name']) ?></h3>
            <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-height: 150px; margin: 15px 0;">
            <p>Type: <?= htmlspecialchars($product['type']) ?></p>
            <p><span style="font-weight: bold; color: var(--main-color, #9F5C44);">LKR <?= number_format($product['price'], 2) ?></span></p>
            
            <form method="post" action="shop.php" style="margin-top: 15px;">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <label for="quantity_<?= $product['id'] ?>" style="display: block; margin-bottom: 5px;">Quantity:</label>
                <input type="number" id="quantity_<?= $product['id'] ?>" name="product_quantity" value="1" min="1" max="10" style="padding: 5px; width: 60px; margin-bottom: 10px; text-align: center;">
                <br>
                <button type="submit" name="add_to_cart" style="background-color: var(--main-color, #9F5C44); color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; width: 100%;">Add to Cart</button>
            </form>
        </li>
        <?php endforeach; ?>
    </ul>
</section>

<!-- CONTACT US SECTION -->
<section class="contact" id="contact">
    <h1 class="heading"><span>Contact</span> Us</h1>
    <div class="row" style="display: flex; justify-content: center;">
        <form name="contact" method="POST" action="https://formspree.io/f/xwpkbrye" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 500px;">
            <h3 style="color: var(--main-color, #9F5C44); margin-bottom: 10px;">Get in touch with us!</h3>
            <p style="margin-bottom: 20px;">Email: info@cafecancer.com</p>
            <div class="inputBox" style="margin-bottom: 15px;">
                <input type="email" name="email" placeholder="Email Address" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
            </div>
            <div class="inputBox" style="margin-bottom: 15px;">
                <textarea name="message" placeholder="Enter your message..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; min-height: 100px;"></textarea>
            </div>
            <button type="submit" class="btn" style="background-color: var(--main-color, #9F5C44); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%;">Contact Now</button>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>