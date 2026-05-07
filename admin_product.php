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
/*----------------adding products to database-----------------*/
if (isset($_POST['add_product'])){
    $product_name = trim(mysqli_real_escape_string($conn, $_POST['name'] ?? ''));
    $product_price = trim(mysqli_real_escape_string($conn, $_POST['price'] ?? ''));
    $product_detail = trim(mysqli_real_escape_string($conn, $_POST['detail'] ?? ''));
    $image = $_FILES['image']['name'] ?? '';
    $image_tmp_name = $_FILES['image']['tmp_name'] ?? '';

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $file_extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    if (!in_array($file_extension, $allowed_extensions)) {
        $message[] = 'invalid file type';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM `products` WHERE name = ?");
        mysqli_stmt_bind_param($stmt, 's', $product_name);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $message[] = 'product name already exist';
        } else {
            $clean_image = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($image));
            $insert = mysqli_prepare($conn, "INSERT INTO `products`(`name`, `price`,`product_detail`,`image`) VALUES(?,?,?,?)");
            mysqli_stmt_bind_param($insert, 'ssss', $product_name, $product_price, $product_detail, $clean_image);
            if (mysqli_stmt_execute($insert)) {
                if (getimagesize($image_tmp_name) !== false && move_uploaded_file($image_tmp_name, 'images/' . $clean_image)) {
                    $message[] = 'product added successfully';
                } else {
                    $message[] = 'failed to upload image';
                }
            } else {
                $message[] = 'insert failed';
            }
            mysqli_stmt_close($insert);
        }
        mysqli_stmt_close($stmt);
    }
}
/*----------------deleting products from database-----------------*/
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "SELECT image FROM `products` WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $delete_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $fetch_delete_image = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!empty($fetch_delete_image['image'])) {
        $image_path = 'images/' . $fetch_delete_image['image'];
        if (file_exists($image_path)) {
            @unlink($image_path);
        }
    }

    $del = mysqli_prepare($conn, "DELETE FROM `products` WHERE id = ?");
    mysqli_stmt_bind_param($del, 'i', $delete_id);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);

    $del2 = mysqli_prepare($conn, "DELETE FROM `cart` WHERE pid = ?");
    mysqli_stmt_bind_param($del2, 'i', $delete_id);
    mysqli_stmt_execute($del2);
    mysqli_stmt_close($del2);

    $del3 = mysqli_prepare($conn, "DELETE FROM `wishlist` WHERE pid = ?");
    mysqli_stmt_bind_param($del3, 'i', $delete_id);
    mysqli_stmt_execute($del3);
    mysqli_stmt_close($del3);
}
/*-------------------------update_product-------------------*/
if (isset($_POST['update_product'])){
    $update_p_id = intval($_POST['update_p_id'] ?? 0);
    $update_p_name = mysqli_real_escape_string($conn, $_POST['update_p_name'] ?? '');
    $update_p_price = mysqli_real_escape_string($conn, $_POST['update_p_price'] ?? '');
    $update_p_detail = mysqli_real_escape_string($conn, $_POST['update_p_detail'] ?? ''); 
    $update_p_image = $_FILES['update_p_image']['name'] ?? '';
    $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'] ?? '';

    // get current image
    $stmt = mysqli_prepare($conn, "SELECT image FROM `products` WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $update_p_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    $current_image = $row['image'] ?? '';
    mysqli_stmt_close($stmt);

    $image_to_store = $current_image;
    if (!empty($update_p_image)) {
        $file_extension = strtolower(pathinfo($update_p_image, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg','jpeg','png','webp'];
        if (in_array($file_extension, $allowed_extensions) && getimagesize($update_p_image_tmp_name) !== false) {
            $clean_image = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($update_p_image));
            if (move_uploaded_file($update_p_image_tmp_name, 'images/' . $clean_image)) {
                if ($current_image && file_exists('images/' . $current_image)) {
                    @unlink('images/' . $current_image);
                }
                $image_to_store = $clean_image;
            } else {
                $message[] = 'failed to upload image';
            }
        } else {
            $message[] = 'invalid image file';
        }
    }

    $update_stmt = mysqli_prepare($conn, "UPDATE `products` SET name = ?, price = ?, product_detail = ?, image = ? WHERE id = ?");
    mysqli_stmt_bind_param($update_stmt, 'ssssi', $update_p_name, $update_p_price, $update_p_detail, $image_to_store, $update_p_id);
    if (mysqli_stmt_execute($update_stmt)) {
        $message[] = 'product updated successfully';
        header('location:admin_product.php');
        exit;
    } else {
        $message[] = 'product could not be updated successfully';
    }
    mysqli_stmt_close($update_stmt);
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <title>page products</title>
    <style>
        body {
            background-image: url('images/img6.jpg');
            background-size: cover;  
            background-repeat: no-repeat; 
        }  

        .add-products {
            width: 40vw;
            margin: 2rem auto;
            background: rgba(255, 255, 255, 0.8); 
            padding: 1rem 2rem;
            border-radius: 10px;
            border: 1px solid #fef0ea;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        }

        .add-products form label {
            text-transform: capitalize;
            color: var(--pink);
        }

        .add-products form textarea {
            height: 200px;
        }

        .show-products .box-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); 
            gap: 1rem;
        }

        .show-products .box-container .box {
            background: #fff;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
            text-align: center;
            width: 100%; 
            height: 400px; 
        }

        .show-products .box img {
            width: 200px; 
            height: 200px; 
            object-fit: cover; 
            border-radius: 10px; 
            margin-bottom: 1rem;
        }

        .show-products .box h3 {
            text-transform: capitalize;
            color: #545bba;
        }

        .show-products .box p {
            font-size: 14px;
            color: #333;
        }

        .edit, .delete {
            margin: .5rem;
            text-transform: capitalize;
            color: #fff;
            background: var(--pink);
            padding: .5rem 2rem;
            border-radius: 5px;
        }

        .edit:hover, .delete:hover {
            color: var(--pink);
            background: transparent;
            border: 2px solid var(--pink);
        }
        .update-container{
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 100%;
    width: 100%;
    overflow-y: auto;
    background-image: url(images/img9.jpg);
    background-size: cover;
    background-repeat: no-repeat;
    background: #fff;
    z-index: 1100;
    padding: 2rem;
    align-items: center;
    justify-content: center;
    display: none;

}
.update-container form {
    box-shadow: var(--box-shadow);
    width: 50%;

    background: #fff;
    padding: 1rem;
    margin: 2rem auto;
    text-align: center;
}
.update-container .edit,
.update-container .btn {
    width: 40%;
    cursor: pointer;
}
.update-container form img{
    width: 60%;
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
<section class="add-products">
    <form action="" method="POST" enctype="multipart/form-data">
        <h1 class="title">add new products</h1>
        <div class="input-field">
            <label for="">product name</label>
            <input type="text" name="name" required>
        </div>
        <div class="input-field">
            <label for="">product price</label>
            <input type="text" name="price" required>
        </div>
        <div class="input-field">
            <label for="">product detail</label>
            <textarea name="detail" id="" required></textarea>
        </div>
        <div class="input-field">
            <label for="">product image</label>
            <input type="file" name="image" accept="image/jpg, image/png, image/jpeg, image/webp" required>
        </div>
        <input type="submit" name="add_product" value="add product" class="btn">
    </form>
</section>
<!-----------------------show products section----------------------------------->
<section class="show-products">
    <div class="box-container">
        <?php
            $select_stmt = mysqli_prepare($conn, "SELECT id, name, price, product_detail, image FROM `products`");
            mysqli_stmt_execute($select_stmt);
            $res = mysqli_stmt_get_result($select_stmt);
            if (mysqli_num_rows($res) > 0){
                while($fetch_products = mysqli_fetch_assoc($res)){
        ?>
        <div class="box">
            <img src="images/<?php echo htmlspecialchars($fetch_products['image'] ?? ''); ?>" >
            <p>price :  <?php echo htmlspecialchars($fetch_products['price'] ?? ''); ?></p>
            <h4> <?php echo htmlspecialchars($fetch_products['name'] ?? ''); ?></h4>
            <p class="detail"><?php echo htmlspecialchars($fetch_products['product_detail'] ?? ''); ?> </p>
            <a href="admin_product.php?edit=<?php echo (int)$fetch_products['id']; ?>" class="edit"> edit</a>
            <a href="admin_product.php?delete=<?php echo $fetch_products['id']?>" class="delete" onclick="return confirm('delete this product');"> delete</a>
        </div>
        <?php
        }
            }
            mysqli_stmt_close($select_stmt);
    
        ?>
    </div>
</section>
<section class="update-container">
    <?php
        if (isset($_GET['edit'])) {
            $edit_id = intval($_GET['edit']);
            $edit_stmt = mysqli_prepare($conn, "SELECT id, name, price, product_detail, image FROM `products` WHERE id = ?");
            mysqli_stmt_bind_param($edit_stmt, 'i', $edit_id);
            mysqli_stmt_execute($edit_stmt);
            $res = mysqli_stmt_get_result($edit_stmt);
            if (mysqli_num_rows($res) > 0) {
                while ($fetch_edit = mysqli_fetch_assoc($res)) {
    ?>
    <form action="" method="post" enctype="multipart/form-data">
        <img src="images/<?php echo $fetch_edit['image']; ?>">
        <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
        <input type="text" name="update_p_name" value="<?php echo $fetch_edit['name']; ?>">
        <input type="number" min="0" name="update_p_price" value="<?php echo $fetch_edit['price']; ?>">
        <textarea name="update_p_detail"><?php echo $fetch_edit['product_detail']; ?></textarea>
        <input type="file" name="update_p_image" accept="image/png,image/jpg,image/jpeg,image/webp">
        <input type="submit" name="update_product" value="update" class="edit">
        <input type="button" value="cancel" class="option-btn btn" id="close-edit">
    </form>
    <?php
                }
            }
            mysqli_stmt_close($edit_stmt);
            echo "<script>document.querySelector('.update-container').style.display='block';</script>";
        }
    ?>
</section>





<script type="text/javascript" src="scripts.js"></script>
</body>
</html>
