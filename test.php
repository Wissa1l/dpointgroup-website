<?php
session_start();

include_once 'database.php';

if (empty($_SESSION['id']) || empty($_SESSION['fullname'])) {
    header("Location: login1.php");
    exit();
}

if (isset($_POST['pay'])) {
    $type = trim($_POST['type'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $expiredate = $_POST['expiredate'] ?? '';
    $paymentmethod = $_POST['paymentmethod'] ?? '';

    date_default_timezone_set('Africa/Casablanca');
    $date_order = date("d/M/Y h:i:s");

    $fullname = $_SESSION['fullname'];
    $id = (int) $_SESSION['id'];

    if ($type === '' || $title === '' || $price === '' || $email === '' || $expiredate === '' || $paymentmethod === '') {
        echo "Please fill in all required payment fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address.";
    } else {
        $insert = "INSERT INTO orders (type, title, price, email, expiredate, paymentmethod, date_order, id_user, user_fullname) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssssis", $type, $title, $price, $email, $expiredate, $paymentmethod, $date_order, $id, $fullname);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                $query = http_build_query([
                    'email' => $email,
                    'price' => $price,
                    'service' => $type,
                    'type' => $title,
                    'date' => $date_order,
                    'fullname' => $fullname,
                ]);

                header("Location: receipt.php?" . $query);
                exit();
            }

            echo "Erreur : " . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        } else {
            echo "Unable to save the order right now.";
        }
    }

    mysqli_close($conn);
}
?>
