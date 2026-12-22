<?php
session_start();
if (!isset($_SESSION["role"])) {
    $_SESSION["redirect_after_login"] = "../Sparsha/Payment/index.php";
    header("Location: ../../Rafi/signin.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Threaded Stories Checkout</title>
    <link rel="stylesheet" href="express.css">
</head>
<body>

    <div class="top-bar">
        EXPRESS BANGLADESH CHECKOUT (COD / BKASH / Nagad)
    </div>

    <header>
        <div class="logo">
            <div class="logo-icon">TS</div>
            <h2>THREADED STORIES</h2>
        </div>
    </header>

    <nav>
        <a href="../../Rafi/dashboard.php#products"><button type="button">🔥 All Jerseys</button></a>
        <a href="../../Abrar/custom_jersey_php_validation/index.php"><button type="button" class="studio">✨ Custom Print Studio</button></a>
    </nav>

    <main>
        <div class="checkout-container">

            <div class="checkout-header">
                <h3>EXPRESS BANGLADESH CHECKOUT</h3>
            </div>

            <div class="checkout-content">

                <div class="delivery-progress">
                    🎉 Welcome! Please complete your order details.
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                </div>

                <form id="checkoutForm" action="process.php" method="POST">

                    <h4>Customer Delivery Details:</h4>

                    <input type="text" id="name" name="name"
                        placeholder="👤 Full Name" required>

                    <input type="tel" id="mobile" name="mobile"
                        placeholder="📞 Mobile Number" required>

                    <input type="text" id="address" name="address"
                        placeholder="📍 Full Address" required>

                    <h4>Select Delivery Zone:</h4>

                    <input type="hidden" id="delivery_zone" name="delivery_zone" value="Inside Dhaka">

                    <div class="delivery-options">
                        <button type="button" class="zone-btn active"
                            onclick="selectZone(this, 'Inside Dhaka')">
                            Inside Dhaka
                        </button>

                        <button type="button" class="zone-btn"
                            onclick="selectZone(this, 'Outside Dhaka')">
                            Outside Dhaka
                        </button>
                    </div>

                    <h4>Payment Method:</h4>

                    <input type="hidden" id="payment_method" name="payment_method" value="Cash COD">

                    <div class="payment-options">
                        <button type="button" class="payment-btn active"
                            onclick="selectPayment(this, 'Cash COD')">
                            💵 Cash COD
                        </button>

                        <button type="button" class="payment-btn bkash"
                            onclick="selectPayment(this, 'bKash')">
                            bKash
                        </button>

                        <button type="button" class="payment-btn nagad"
                            onclick="selectPayment(this, 'Nagad')">
                            Nagad
                        </button>
                    </div>

                    <button type="submit" class="confirm-btn">
                        ✔ CONFIRM ORDER
                    </button>

                </form>

            </div>
        </div>
    </main>

    <script src="express.js"></script>

    <script>
        function selectZone(button, zone) {
            document.querySelectorAll(".zone-btn").forEach(function(btn) {
                btn.classList.remove("active");
            });

            button.classList.add("active");
            document.getElementById("delivery_zone").value = zone;
        }

        function selectPayment(button, payment) {
            document.querySelectorAll(".payment-btn").forEach(function(btn) {
                btn.classList.remove("active");
            });

            button.classList.add("active");
            document.getElementById("payment_method").value = payment;
        }
    </script>

</body>
</html>
