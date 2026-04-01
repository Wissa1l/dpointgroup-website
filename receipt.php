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
$type = $_GET['type'] ?? '';
$service = $_GET['service'] ?? '';
$price = $_GET['price'] ?? '';
$date = $_GET['date'] ?? '';
$email = $_GET['email'] ?? '';
$fullName = $_GET['fullname'] ?? '';
?>

<div style="margin-top: 8em;"></div>
<section class="payment2">
    <div class="container-paym2">
        <div class="payment-wrap2">
            <div class="payment-right">
                <form action="test.php" method="post" class="payment-form">
                    <h1 class="payment-title">Your Receipt</h1>

                    <div class="payment-form-group">
                        <input disabled type="text" value="<?= htmlspecialchars($fullName) ?>" name="fullname" class="payment-form-control" id="fullname">
                        <label for="fullname" class="payment-form-label payment-form-label-require">Full Name</label>
                    </div>

                    <div class="payment-form-group">
                        <input disabled type="email" value="<?= htmlspecialchars($email) ?>" name="email" class="payment-form-control" id="email">
                        <label for="email" class="payment-form-label payment-form-label-require">Email Address</label>
                    </div>

                    <div class="payment-form-group">
                        <input disabled type="text" value="<?= htmlspecialchars($service) ?>" name="type" class="payment-form-control" id="type">
                        <label for="type" class="payment-form-label payment-form-label-require">Service</label>
                    </div>

                    <div class="payment-form-group">
                        <input disabled type="text" value="<?= htmlspecialchars($type) ?>" name="title" class="payment-form-control" id="title">
                        <label for="title" class="payment-form-label payment-form-label-require">Type</label>
                    </div>

                    <div class="payment-form-group">
                        <input disabled type="text" value="<?= htmlspecialchars($price) ?>" name="price" class="payment-form-control" id="price">
                        <label for="price" class="payment-form-label payment-form-label-require">Price</label>
                    </div>

                    <div class="payment-form-group-flex">
                        <div class="payment-form-group">
                            <input disabled type="text" value="<?= htmlspecialchars($date) ?>" class="payment-form-control" id="date">
                            <label for="date" class="payment-form-label payment-form-label-require">Date</label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

</body>
</html>
