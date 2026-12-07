<?php
    session_start();
    require_once '../classes/Product.php';
    $id = $_POST['id'];
    $buy_quantity = $_POST['buy_quantity'];
    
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
            <h1 class="text-success fw-bold fs-1 text-center mb-3"><i class="fa-solid fa-hand-holding-dollar"></i>Payment</h1>
            <form action="../actions/payment.php" method="post">
                <div class="row mb-3">
                    <div class="col">
                       <span class="text-secondary">Product Name</span>
                        <h3><?= $product_info['product_name'] ?></h3>
                    </div>
                </div>
                <div class="row ">
                    <div class="col">
                        <span class="text-secondary">TotalPrice</span>
                        <h3>$ <?= number_format($buy_quantity * $product_info['price'],2) ?></h3>
                    </div>
                    <div class="col">
                        <span class="text-secondary">Buy Quantity <span class="text-danger">*</span></span>
                        <h3><?= $buy_quantity ?></h3>
                        <span class="text-secondary small text-danger">Maximum of <?= $product_info['quantity'] ?></span>
                    </div>
                </div>

                <div class="row mb-5">
                    <label for="payment" class="form-label text-secondary">Payment</label>
                    <div class="input-group w-75 mx-auto">
                            <span class="input-group-text">$</span>
                            <input type="number" name="payment" id="payment" class="form-control" min="<?= $buy_quantity * $product_info['price'] ?>" step="0.01" required>
                        </div>
                </div>
                
                <input type="hidden" name="id" value="<?= $product_info['id'] ?>">
                <input type="hidden" name="buy_quantity" value="<?= $buy_quantity ?>">
                <input type="hidden" name="price" value="<?= $product_info['price'] ?>">
                <input type="hidden" name="current_quantity" value="<?= $product_info['quantity'] ?>">
                
                <button type="submit" class="btn btn-success w-100 mt-2" >Pay</button>
            </form>
        </div>
    </div>
    

  </body>
</html>