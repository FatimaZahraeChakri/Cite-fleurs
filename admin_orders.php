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
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    mysqli_query($conn, "DELETE FROM `orders` WHERE id = '$delete_id'") or die('query failed'); 
    header('location:admin_orders.php');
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
    background-image: url('images/img6.jpg');
    background-size: cover; 
    background-position: center; 
    background-repeat: no-repeat; 
}
/*--------------------------order container----------------*/
.order-container{
    padding: 3% 7%;
}
.order-container .box-container{
    grid-template-columns: repeat(auto-fit,minmax(20rem,1fr));
    justify-content: center;
    align-items: flex-start;
}
.order-container .box{
    text-align: left;
    padding: 1rem 2rem;
}
.order-container .box p{
    margin-bottom: 5rem;
    text-transform: capitalize;
    color: purple;
}
.order-container .box span{
    color: black;
}
.order-container form{
    text-align: center;
}
.order-container form select  {
    width: 100%;
    margin: 1rem 0;
    padding: .5rem 0;
    cursor: pointer;
}
.order-container form input {
    box-shadow: none;
    width: 45%;
    text-transform: capitalize;
}
.box-container .delete{
    padding: .6rem 12%;
    background-color: var(--pink);
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
    </style>
</head>
<body>
    <?php include 'admin_header.php'; ?>
    <?php 
if(isset($message)){
    foreach($message as $msg){
        echo '
        <div class="message">
            <span>'.$msg.'</span>
            <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
        </div>
        ';
    }
}
?>
<section class="order-container">
    <h1 class="title">total placed orders</h1>
    <div class="box-container">
        <?php
            $select_orders=mysqli_query($conn,"SELECT *FROM `orders`") or die('query failed');
            if(mysqli_num_rows($select_orders)>0){
                while($fetch_orders=mysqli_fetch_assoc($select_orders)){


                
        ?>
        <div class="box">
            <p>user name: <span><?php echo $fetch_orders['name']; ?></span></p>
            <p>user user id: <span><?php echo $fetch_orders['user_id']; ?></span></p>
            <p>placed on: <span><?php echo $fetch_orders['placed_on']; ?></span></p>
            <p>number: <span><?php echo $fetch_orders['number']; ?></span></p>
            <p>email: <span><?php echo $fetch_orders['email']; ?></span></p>
            <p>total price: <span><?php echo $fetch_orders['total_price']; ?></span></p>
            <p>method: <span><?php echo $fetch_orders['methode']; ?></span></p>
            <p>adresse: <span><?php echo $fetch_orders['adresse']; ?></span></p>
            <p>total products: <span><?php echo $fetch_orders['total_products']; ?></span></p>
            <form action="" method="POST">
                <input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
                <select name="update_payment" id="">
                    <option disabled selected><?php echo $fetch_orders['payment_status']; ?></option>
                    <option value="pending">pending</option>
                    <option value="completed">completed</option>
                </select>
                
                <a href="admin_orders.php?delete=<?php echo $fetch_orders['id'];?>" class="delete" onclick="return confirm('delete this')">Delete</a>
            </form>
        </div>
        <?php
        }
    }  
        ?>
    </div>

</section>
    <script type="text/javascript" src="scripts.js"></script>
</body>
</html>
