<?php
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

if (empty($_SESSION["cart"])) {
    header("Location: shop.php");
    exit();
}

include __DIR__ . '/includes/header.php'; 
?>
<section style="max-width: 700px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="color: var(--main-color, #9F5C44); margin-bottom: 20px;">Checkout</h2>
    <form action="thanks.php" method="post" style="display: flex; flex-direction: column; gap: 15px;">
        <h3 style="color: #333; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Billing Information</h3>
        
        <div>
            <label for="name" style="display: block; font-weight: bold; margin-bottom: 5px;">Full Name:</label>
            <input type="text" id="name" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div>
            <label for="email" style="display: block; font-weight: bold; margin-bottom: 5px;">Email:</label>
            <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div>
            <label for="address" style="display: block; font-weight: bold; margin-bottom: 5px;">Address:</label>
            <input type="text" id="address" name="address" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div style="display: flex; gap: 15px;">
            <div style="flex: 1;">
                <label for="city" style="display: block; font-weight: bold; margin-bottom: 5px;">City:</label>
                <input type="text" id="city" name="city" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
            </div>
            <div style="flex: 1;">
                <label for="state" style="display: block; font-weight: bold; margin-bottom: 5px;">State:</label>
                <input type="text" id="state" name="state" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
            </div>
            <div style="flex: 1;">
                <label for="zip" style="display: block; font-weight: bold; margin-bottom: 5px;">Zip Code:</label>
                <input type="text" id="zip" name="zip" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
            </div>
        </div>

        <h3 style="color: #333; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-top: 20px;">Payment Information</h3>
        
        <div>
            <label for="cardholder" style="display: block; font-weight: bold; margin-bottom: 5px;">Name on Card:</label>
            <input type="text" id="cardholder" name="cardholder" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div>
            <label for="cardnumber" style="display: block; font-weight: bold; margin-bottom: 5px;">Card Number:</label>
            <input type="text" id="cardnumber" name="cardnumber" pattern="\d{4}-?\d{4}-?\d{4}-?\d{4}" title="Format: XXXX-XXXX-XXXX-XXXX" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div style="display: flex; gap: 15px;">
            <div style="flex: 1;">
                <label for="expmonth" style="display: block; font-weight: bold; margin-bottom: 5px;">Expiration Month:</label>
                <input type="text" id="expmonth" name="expmonth" placeholder="MM" pattern="(0[1-9]|1[0-2])" title="01 to 12" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
            </div>
            <div style="flex: 1;">
                <label for="expyear" style="display: block; font-weight: bold; margin-bottom: 5px;">Expiration Year:</label>
                <input type="text" id="expyear" name="expyear" placeholder="YY" pattern="\d{2}" title="Two digit year" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
            </div>
            <div style="flex: 1;">
                <label for="cvv" style="display: block; font-weight: bold; margin-bottom: 5px;">CVV:</label>
                <input type="text" id="cvv" name="cvv" pattern="\d{3,4}" title="3 or 4 digit CVV" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
            </div>
        </div>

        <button type="submit" style="width: 100%; padding: 15px; margin-top: 20px; background-color: var(--main-color, #9F5C44); color: white; border: none; border-radius: 5px; font-weight: bold; font-size: 16px; cursor: pointer;">Place Order</button>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>