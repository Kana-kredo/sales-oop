<?php
    session_start();
    require_once '../classes/Product.php';
    $product = new Product();
    $products = $product->getAllProducts();
    
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>dash board</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

        <!-- Fontawesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    </head>

    <body>
        <?php
        include 'main-nav.php';
        ?>
        
        <div class="container w-75">
            <div class="row">
                <div class="col">
                    <h1 class="fw-bold">Product List</h1>
                </div>
                <div class="col text-end text-info">
                    <button type="button" class="btn text-info" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <h1 class="fw-bold"><i class="fa-solid fa-plus"></i> </h1>
                    </button>
                </div>
            </div>

            <table class="table table-striped table-hover mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th></th>
                        <th></th>
                </thead>
                <tbody>
                <?php
                 while ($product_data = $products->fetch_assoc())
                {
                ?>
                    <tr>
                        <td><?= $product_data['id'] ?></td>
                        <td><?= $product_data['product_name'] ?></td>
                        <td>$ <?= $product_data['price'] ?></td>
                        <td><?= $product_data['quantity'] ?></td>
                        <td>
                            <a href="edit_product.php?id=<?= $product_data['id'] ?>" class="btn btn-warning"><i class="fa-solid fa-pen"></i></a>
                            <a href="delete_product.php?id=<?= $product_data['id'] ?>" class="btn btn-danger"><i class="fa-solid fa-trash"></i></a>
                        </td>
                        <?php
                            if ($product_data['quantity'] > 0) {
                        ?>
                            <td><a href="buy_product.php?id=<?= $product_data['id'] ?>" class="btn btn-success"><i class="fa-solid fa-cash-register"></i></a></td>
                        <?php
                            } else {
                        ?>
                            <td></td>
                        <?php
                            }
                        ?>
                    </tr>
                </tbody>
                <?php
                 }
                 ?>
            </table>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h1 class="modal-title text-info text-center" id="addProductModalLabel"><i class="fa-solid fa-store"></i>Add Product</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-5">
                        <form action="../actions/add_product.php" method="post">
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Product Name</label>
                                <input type="text" name="product_name" id="product_name" class="form-control" maxlength="50" required>
                            </div>
                            <div class="row mb-4">
                                <div class="col">
                                    <label for="price" class="form-label">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="price" id="price" class="form-control" step="0.01" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-info w-100">Add</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
