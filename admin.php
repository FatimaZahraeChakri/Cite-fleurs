<?php 
include 'connection.php';
session_start();

// Vérification de la session
$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:login.php');
    exit;
}
if(isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Admin Panel</title>
    <style>
.title{
    text-align: center;
    text-transform: uppercase;
    margin: 2rem 0;
    color: #545bba;
}
.box-container{
    padding: 2% 8%;
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(18rem,1fr));
    justify-content: center;
    align-items: center;
}
.box-container .box{
    box-shadow: var(--box-shadow);
    border-radius: 15px;
    background: var(--white-alpha-25);
    border: 2px solid var(--white-alpha-40);
    margin: 1rem;
    text-align: center;
    border-radius: 5px;
}
.box-container .box h3{
    font-size: 3rem;
    color: #545bba;
}
.box-container .box p{
    font-size: 18px;
    text-transform: capitalize;
    margin: 1rem 0;
}
body {
    background-image: url('images/img7.jpg');
    background-size: cover; 
    background-position: center; 
    background-repeat: no-repeat; 
}
    </style>
</head>
<body>
    <?php include 'admin_header.php'; ?>
    <section class="dashboard">
        <h1 class="title">Dashboard</h1>
        <div class="box-container">
            <div class="box">
                <?php 
                    $total_pendings = 0;
                    $stmt = mysqli_prepare($conn, "SELECT total_price FROM `orders` WHERE payment_status = ?");
                    $status = 'pending';
                    mysqli_stmt_bind_param($stmt, 's', $status);
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    while ($fetch_pendings = mysqli_fetch_assoc($res)) {
                        $total_pendings += (float)$fetch_pendings['total_price'];
                    }
                    mysqli_stmt_close($stmt);
                ?>
                <h3><?php echo $total_pendings; ?></h3>
                <p>Total Pendings</p>
            </div>
            <div class="box">
                <?php 
                    $total_completed = 0;
                    $stmt = mysqli_prepare($conn, "SELECT total_price FROM `orders` WHERE payment_status = ?");
                    $status = 'completed';
                    mysqli_stmt_bind_param($stmt, 's', $status);
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    while ($fetch_completed = mysqli_fetch_assoc($res)) {
                        $total_completed += (float)$fetch_completed['total_price'];
                    }
                    mysqli_stmt_close($stmt);
                ?>
                <h3><?php echo $total_completed; ?></h3>
                <p>Total completed</p>
            </div>
            <div class="box">
                <?php 
                    $num_of_orders = 0;
                    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM `orders`");
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    if ($r = mysqli_fetch_assoc($res)) $num_of_orders = (int)$r['cnt'];
                    mysqli_stmt_close($stmt);
                ?>
                <h3><?php echo $num_of_orders; ?></h3>
                <p>order placed</p>
            </div>
            <div class="box">
                <?php 
                    $num_of_products = 0;
                    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM `products`");
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    if ($r = mysqli_fetch_assoc($res)) $num_of_products = (int)$r['cnt'];
                    mysqli_stmt_close($stmt);
                ?>
                <h3><?php echo $num_of_products; ?></h3>
                <p>product added</p>
            </div>
            <div class="box">
                <?php 
                    $num_of_users = 0;
                    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM `users` WHERE user_type = ?");
                    $type = 'user';
                    mysqli_stmt_bind_param($stmt, 's', $type);
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    if ($r = mysqli_fetch_assoc($res)) $num_of_users = (int)$r['cnt'];
                    mysqli_stmt_close($stmt);
                ?>
                <h3><?php echo $num_of_users; ?></h3>
                <p>registered user</p>
            </div>
            <div class="box">
                <?php 
                    $num_of_admins = 0;
                    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM `users` WHERE user_type = ?");
                    $type = 'admin';
                    mysqli_stmt_bind_param($stmt, 's', $type);
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    if ($r = mysqli_fetch_assoc($res)) $num_of_admins = (int)$r['cnt'];
                    mysqli_stmt_close($stmt);
                ?>
                <h3><?php echo $num_of_admins; ?></h3>
                <p>total admin</p>
            </div>
            <div class="box">
                <?php 
                    $num_of_totaluser = 0;
                    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM `users`");
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    if ($r = mysqli_fetch_assoc($res)) $num_of_totaluser = (int)$r['cnt'];
                    mysqli_stmt_close($stmt);
                ?>
                <h3><?php echo $num_of_totaluser; ?></h3>
                <p>total users</p>
            </div>
            
        </div>
    </section>
    <script type="text/javascript" src="scripts.js"></script>
</body>
</html>
