<?php 
include 'connection.php';
session_start();
if (isset($_POST['submit-btn'])){
    $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $email = mysqli_real_escape_string($conn, $filter_email);

    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, name, email, password, user_type FROM `users` WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)){
        if (password_verify($password, $row['password'])){
            session_regenerate_id(true);
            unset($_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_id']);
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['admin_email'] = $row['email'];
            $_SESSION['admin_id'] = $row['id'];
            header('location:admin.php');
            exit;
        } else {
            $message[] = 'Incorrect email or password';
        }
    } else {
        $message[] = 'Incorrect email or password';
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>User Registration Page</title>
</head>
<body>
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
<section class="form-container">
    <form action="" method="POST">
        <h3>Login Now</h3>            
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <input type="submit" name="submit-btn" class="btn" value="Login Now">
        <p>Don't have an account? <a href="register.php">Register Now</a></p>
    </form>
</section>
</body>
</html>
