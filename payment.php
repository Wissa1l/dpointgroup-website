<?php
session_start();

if (empty($_SESSION['id'])) {
    header("Location: login1.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DpointGroup</title>
    <link rel="stylesheet" type="text/css" href="css/style1.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts-googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <a href="#" class="logo1"><i><img src="images/logoDp.png" class="logo-img"></i></a>
    <ul class="Main-navlist">
        <li><a href="index.php#home">Home</a></li>
        <li><a href="index.php#about">About Us</a></li>
        <li><a href="index.php#Services">Our Services</a></li>
        <li><a href="index.php#Reviews">Our Customer</a></li>
        <li><a href="index.php#Contact">Contact Us</a></li>
    </ul>
    <div class="navlist-icon">
        <a href="regirstration.php"><i class="ri-contacts-fill"></i></a>
        <div class="bx bx-menu" id="menuIcon"></div>
    </div>
</header>

<?php
$type = $_POST['type'] ?? '';
$title = $_POST['title'] ?? '';
$price = $_POST['price'] ?? '';
?>

<section class="payment-section">
    <div class="container-pay">
        <div class="payment-wrapper">
            <div class="payment-left">
                <div class="payment-header">
                    <div class="payment-header-icon"><i class="ri-flashlight-fill"></i></div>
                    <div class="payment-header-title">Order Summary</div>
                    <p class="payment-header-description"></p>
                </div>
                <div class="payment-content">
                    <div class="payment-body">
                        <div class="payment-plan">
                            <div class="payment-plan-type">Pro</div>
                            <div class="payment-plan-info">
                                <div class="payment-plan-info-name">Professional Plan</div>
                                <div class="payment-plan-info-price">$49 per month</div>
                            </div>
                            <a href="#" class="payment-plan-change"></a>
                        </div>
                        <div class="payment-summary">
                            <div class="payment-summary-item">
                                <div class="payment-summary-name">Additional fee</div>
                                <div class="payment-summary-item-price">$10</div>
                            </div>
                            <div class="payment-summary-item">
                                <div class="payment-summary-name">Discount 20%</div>
                                <div class="payment-summary-item-price">-$10</div>
                            </div>
                            <div class="payment-summary-item-divider"></div>
                            <div class="payment-summary-item payment-summary-item-total">
                                <div class="payment-summary-name">Total</div>
                                <div class="payment-summary-item-price">-$10</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="payment-right">
                <form action="test.php" method="post" class="payment-form">
                    <h1 class="payment-title">Payment Details</h1>
                    <div class="payment-method">
                        <input value="VISA" type="radio" name="paymentmethod" id="method-1" required>
                        <label for="method-1" class="payment-method-item"><img src="images/visa.png" alt=""></label>
                        <input value="MASTERCARD" type="radio" name="paymentmethod" id="method-2">
                        <label for="method-2" class="payment-method-item"><img src="images/mastercard.png" alt=""></label>
                        <input value="PAYPAL" type="radio" name="paymentmethod" id="method-3">
                        <label for="method-3" class="payment-method-item"><img src="images/paypal.png" alt=""></label>
                        <input value="STRIPE" type="radio" name="paymentmethod" id="method-4">
                        <label for="method-4" class="payment-method-item"><img src="images/Stripe.png" alt=""></label>
                    </div>

                    <div class="payment-form-group">
                        <input disabled type="text" value="<?= htmlspecialchars($type) ?>" class="payment-form-control" id="type">
                        <input hidden type="text" value="<?= htmlspecialchars($type) ?>" name="type" class="payment-form-control">
                        <label for="type" class="payment-form-label payment-form-label-required">Service</label>
                    </div>

                    <div class="payment-form-group">
                        <input disabled type="text" value="<?= htmlspecialchars($title) ?>" class="payment-form-control" id="title">
                        <input hidden type="text" value="<?= htmlspecialchars($title) ?>" name="title" class="payment-form-control">
                        <label for="title" class="payment-form-label payment-form-label-required">Type</label>
                    </div>

                    <div class="payment-form-group">
                        <input disabled type="text" value="<?= htmlspecialchars($price) ?>" class="payment-form-control" id="price">
                        <input hidden type="text" value="<?= htmlspecialchars($price) ?>" name="price" class="payment-form-control">
                        <label for="price" class="payment-form-label payment-form-label-required">Price</label>
                    </div>

                    <div class="payment-form-group">
                        <input type="email" placeholder=" " name="email" class="payment-form-control" id="email" required>
                        <label for="email" class="payment-form-label payment-form-label-required">Email Address</label>
                    </div>

                    <div class="payment-form-group">
                        <input type="text" placeholder=" " name="cardnumber" class="payment-form-control" id="card-number" required>
                        <label for="card-number" class="payment-form-label payment-form-label-required">Card Number</label>
                    </div>

                    <div class="payment-form-group-flex">
                        <div class="payment-form-group">
                            <input type="date" name="expiredate" placeholder=" " class="payment-form-control" id="expiry-date" required>
                            <label for="expiry-date" class="payment-form-label payment-form-label-required">Expiry Date</label>
                        </div>
                        <div class="payment-form-group">
                            <input type="text" name="cvv" placeholder=" " class="payment-form-control" id="cvv" required>
                            <label for="cvv" class="payment-form-label payment-form-label-required">CVV</label>
                        </div>
                    </div>

                    <button name="pay" type="submit" class="payment-form-submit"><i class="ri-wallet-line"></i> Pay</button>
                </form>
            </div>
        </div>
    </div>
</section>

</body>
</html>
