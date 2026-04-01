<?php
session_start();

require_once "database.php";

const ADMIN_EMAILS = ['admin@dpointgroup.com'];

$errorMessage = "";

if (isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!in_array($email, ADMIN_EMAILS, true)) {
        $errorMessage = "This account is not allowed to access the admin area.";
    } else {
        $sql = "SELECT id, full_name, email, password FROM usersign WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($user && password_verify($password, $user["password"])) {
                session_regenerate_id(true);
                $_SESSION['fullname'] = $user['full_name'];
                $_SESSION['id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['is_admin'] = true;

                header("Location: dashboard.php");
                exit();
            }

            $errorMessage = "Invalid email or password.";
        } else {
            $errorMessage = "Login is temporarily unavailable.";
        }
    }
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts-googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="logIN">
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
        <a href="index.php"><i class="bx bx-search"></i></a>
        <div class="bx bx-menu" id="menuIcon"></div>
    </div>
</header>

<section class="Contact" id="Contact">
    <div class="container">
        <?php if (isset($_GET['st']) && trim($_GET['st']) === "success") { ?>
            <div style="text-align:center">You are registered successfully</div>
        <?php } ?>

        <h1 class="heading-contact"><br>Admin Log in<br><br></h1>
        <form action="adminlogin.php" method="post">
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email:" required>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password:" required>
            </div>
            <div class="form-btn">
                <input type="submit" class="contact-btn" value="Login" name="login">
            </div>
        </form>

        <?php if ($errorMessage !== "") { ?>
            <div style="text-align:center; margin-top: 1rem;"><?= htmlspecialchars($errorMessage) ?></div>
        <?php } ?>
    </div>
</section>

<footer>
    <div class="footer-content">
        <h3><br><br><br><br><br><br>DpointGroup</h3>
        <p>The company's goal is to satisfy every different need of its customers so that they would contact only Dpointgroup for any request. <br><br><br><br></p>
        <ul class="socials">
            <li><a href="https://www.instagram.com/dpoint_group/"><i class='bx bxl-instagram-alt'></i></a></li>
            <li><a href="https://www.facebook.com/dpointgroupespana/"><i class='bx bxl-facebook'></i></a></li>
            <li><a href="https://x.com/danielbukin"><i class='bx bxl-twitter'></i></a></li>
            <li><a href="https://www.linkedin.com/company/dpointgroup"><i class='bx bxl-linkedin-square'></i></a></li>
            <li><a href="https://www.youtube.com/user/artisticservices"><i class='bx bxl-youtube'></i></a></li>
        </ul>
    </div>
    <div class="footer-bottom">
        <p>Copyright &copy;2002-2022 Dpointgroup All rights reserved.</p>
    </div>
</footer>

<a href="#" class="scroll">
    <i class='bx bx-up-arrow-alt'></i>
</a>

<script src="https://unpkg.com/scrollreveal"></script>
<script src="js/script.js"></script>
</body>
</html>
