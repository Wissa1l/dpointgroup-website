<?php
$errors = [];

if (isset($_POST["submit"])) {
    $fullName = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $passwordRepeat = $_POST["repeat_password"] ?? "";

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($fullName === "" || $email === "" || $password === "" || $passwordRepeat === "") {
        $errors[] = "All fields are required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }

    if ($password !== $passwordRepeat) {
        $errors[] = "Password does not match";
    }

    require_once "database.php";

    $sql = "SELECT id FROM usersign WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Email already exists!";
        }
        mysqli_stmt_close($stmt);
    } else {
        $errors[] = "Unable to validate the email right now.";
    }

    if (count($errors) === 0) {
        $sql = "INSERT INTO usersign (full_name, email, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $fullName, $email, $passwordHash);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header('Location: login1.php?st=success');
            exit();
        }

        $errors[] = "Something went wrong";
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
        <?php foreach ($errors as $error) { ?>
            <div class='alert alert-danger'><?= htmlspecialchars($error) ?></div>
        <?php } ?>

        <h1 class="heading-contact"><br>Sign up<br><br></h1>
        <form action="regirstration.php" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="fullname" placeholder="Full Name:" required>
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email:" required>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password:" required>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" placeholder="Repeat Password:" required>
            </div>
            <div class="form-btn">
                <input type="submit" class="contact-btn" value="Register" name="submit">
            </div>
        </form>
        <div>
            <div>
                <p><br><br>....   Already Registered <a href="login1.php"> Login Here</a></p>
            </div>
            <div>
                <p><br><br>....   For Admin <a href="adminlogin.php"> Login Here</a></p>
            </div>
        </div>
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
