<?php 
include 'connection.php';

if (isset($_POST['submit-btn'])){
    $filter_name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $name = mysqli_real_escape_string($conn, $filter_name);

    $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $email = mysqli_real_escape_string($conn, $filter_email);

    $password_raw = $_POST['password'] ?? '';
    $cpassword_raw = $_POST['cpassword'] ?? '';

    if ($password_raw !== $cpassword_raw) {
        $message[] = 'Le mot de passe et la confirmation ne correspondent pas';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM `users` WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $message[] = 'user already exist';
        } else {
            $hash = password_hash($password_raw, PASSWORD_DEFAULT);
            $user_type = 'admin';
            $insert = mysqli_prepare($conn, "INSERT INTO `users`(`name`,`email`,`password`,`user_type`) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($insert, 'ssss', $name, $email, $hash, $user_type);
            if (mysqli_stmt_execute($insert)) {
                header('location:login.php');
                exit;
            } else {
                $message[] = 'Registration failed';
            }
        }
        mysqli_stmt_close($stmt);
    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>user registration page</title>
    
    
</head>
<body>
<?php 
        if(isset($message)){
            foreach($message as $message){
                echo '
                <div class="message">
                <span> '.$message.'</span>
                <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
                 </div>
                
                ';
            }
        }
    
    
    ?>
    
    <section class="form-container">
    
        <form action="" method="POST">
            <h3>register now</h3>
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" placeholder="Entrez votre nom" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Entrez votre email" required>

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>

            <label for="cpassword">Confirmer le mot de passe</label>
            <input type="password" id="cpassword" name="cpassword" placeholder="Confirmez votre mot de passe" required>

            <input type="submit" name="submit-btn" class="btn" value="register now" >
            <p>Already have an account ? <a href="login.php">login now</a></p>
        </form>

    </section>
</body>
</html>