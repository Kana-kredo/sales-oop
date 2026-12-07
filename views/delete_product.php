<?php
    session_start();
    require_once '../classes/Product.php';
    $id = $_GET['id'];
    
    $product = new Product();
    $product_info = $product->getProductInfo($id);
    
?>

<!doctype html>
<html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Item</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

    <!-- Fontaweosome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

     <link rel="stylesheet" href="assets/css/style.css">

  </head>
  <body>
    <?php
        include 'main-nav.php';
    ?>
   <main class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-triangle-exclamation text-warning display-4"></i>
                    <h2 class="fw-light mb-3 text-danger fw-bold">DELETE PRODUCT</h2>
                    <p class="fw-bold mb-0">Are you sure you want to delete this product?</p>
                </div>

                <div class="row">
                    <div class="col">
                        <a href="dashboard.php" class="btn btn-secondary w-100">Cancel</a>
                    </div>
                    <div class="col">
                        <form action="../actions/product_delete.php" method="post">
                            <input type="hidden" name="id" value="<?= $product_info['id'] ?>">
                            <button type="submit" class="btn btn-outline-danger w-100" name="btn_delete">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

  </body>
</html>