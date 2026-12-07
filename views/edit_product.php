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

    <div class="container w-50">
        <div class="row mx-auto" style="max-width:500px;">
            <h1 class="text-warning fw-bold fs-2 text-center">Edit Product</h1>
            <form action="../actions/product_edit.php" method="post">
                <div class="mb-3">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" name="product_name" id="product_name" value="<?= $product_info['product_name'] ?>" class="form-control" maxlength="50" required>
                </div>

                <div class="row mb-4">
                    <div class="col">
                        <label for="price" class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="price" id="price" value="<?= $product_info['price'] ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="col">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="quantity" value="<?= $product_info['quantity'] ?>" class="form-control" required>
                    </div>
                </div>

                <input type="hidden" name="id" value="<?= $product_info['id'] ?>">
                
                <button type="submit" class="btn btn-warning w-100">Edit</button>
            </form>

        </div>
    </div>
    

  </body>
</html>