<?php
session_start();

include_once 'database.php';

if (empty($_SESSION['is_admin'])) {
    header("Location: adminlogin.php");
    exit();
}

$sql = "SELECT type, title, price, email, date_order, user_fullname FROM orders";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DpointGroup</title>
    <link rel="stylesheet" type="text/css" href="css/styleadmin.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<div class="side-menu">
    <div class="brand-name">
        <h1><br><br></h1>
    </div>
    <ul>
        <li><a href="#" class="search-btn"><i class='bx bxs-dashboard'></i></a>&nbsp; <span>Dashboard</span></li>
        <li><a href="#" class="search-btn"><i class='bx bx-customize'></i></a>&nbsp;<span>Orders</span></li>
        <li><a href="#" class="search-btn"><i class='bx bx-group'></i></a>&nbsp;<span>Customer</span></li>
        <li><a href="#" class="search-btn"><i class='bx bxs-spreadsheet'></i></a>&nbsp;<span>Services</span></li>
        <li><a href="#" class="search-btn"><i class='bx bxs-bar-chart-alt-2'></i></a>&nbsp;<span>Income</span></li>
        <li><a href="#" class="search-btn"><i class='bx bxs-help-circle'></i></a>&nbsp; <span>Help</span></li>
        <li><a href="#" class="search-btn"><i class='bx bxs-cog'></i></a>&nbsp;<span>Settings</span></li>
    </ul>
</div>

<div class="container">
    <div class="header">
        <div class="nav">
            <div class="search">
                <input type="text" placeholder="Search..">
                <button type="submit"><a href="#" class="search-btn"><i class='bx bx-search-alt-2'></i></a></button>
            </div>
            <div class="user">
                <a href="#" class="search-btn"><i class='bx bxs-bell-ring'></i></a>
                <div>
                    <a href="#" class="search-btn"><i class='bx bx-user'></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="cards">
            <div class="card">
                <div class="box">
                    <h1>2194</h1>
                    <h3>Customer</h3>
                </div>
                <div class="icon-case">
                    <a href="#" class="search-btn1"><i class='bx bx-group'></i></a>
                </div>
            </div>
            <div class="card">
                <div class="box">
                    <h1>805057</h1>
                    <h3>Visitors</h3>
                </div>
                <div class="icon-case">
                    <a href="#" class="search-btn1"><i class='bx bxs-user-plus'></i></a>
                </div>
            </div>
            <div class="card">
                <div class="box">
                    <h1>450000</h1>
                    <h3>Income</h3>
                </div>
                <div class="icon-case">
                    <a href="#" class="search-btn1"><i class='bx bxs-bar-chart-alt-2'></i></a>
                </div>
            </div>
        </div>

        <div class="content-2">
            <div class="recent-payments">
                <div class="title">
                    <h2>Orders</h2>
                    <a href="#" class="btnv">View All</a>
                </div>

                <form action="test.php" method="post" class="payment-form">
                    <table>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Service</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Date</th>
                            <th></th>
                        </tr>

                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row["user_fullname"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["type"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["price"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["date_order"]) . "</td>";
                                echo "<td><a href='#' class='btn'>Edit</a> <a href='#' class='btn'>Remove</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>Aucun resultat trouve.</td></tr>";
                        }
                        ?>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php
mysqli_close($conn);
?>
