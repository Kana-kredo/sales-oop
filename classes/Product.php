<?php

require_once 'Database.php';

class Product extends Database {

    public function addProduct($request) {
        $product_name   = $request['product_name'];
        $price          = $request['price'];
        $quantity       = $request['quantity'];

        $sql = "INSERT INTO products (product_name, price, quantity) VALUES ('$product_name', '$price', '$quantity')";
        if($this->conn->query($sql)){
            header("Location: ../views/dashboard.php");
        }else{
            echo "Error: " . $sql . "<br>" . $this->conn->error;
        }
    }

     public function getAllProducts()
    {
        $sql = "SELECT * FROM products";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function getProductInfo($id)
    {
        $sql = "SELECT * FROM products WHERE id='$id'";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function updateProduct($request)
    {
        $id             = $request['id'];
        $product_name   = $request['product_name'];
        $price          = $request['price'];
        $quantity       = $request['quantity'];

        $sql = "UPDATE products SET product_name='$product_name', price='$price', quantity='$quantity' WHERE id='$id'";
        if($this->conn->query($sql)){
            header("Location: ../views/dashboard.php");
        }else{
            echo "Error: " . $sql . "<br>" . $this->conn->error;
        }
    }

    public function deleteProduct($request)
    {
        $id = $request['id'];

        $sql = "DELETE FROM products WHERE id='$id'";
        if($this->conn->query($sql)){
            header("Location: ../views/dashboard.php");
        }else{
            echo "Error: " . $sql . "<br>" . $this->conn->error;
        }
    }

    public function processPayment($request)
    {
        $id = $request['id'];
        $buy_quantity = $request['buy_quantity'];
        $price = $request['price'];
        $payment = $request['payment'];
        $current_quantity = $request['current_quantity'];
        $update_quantity = $current_quantity - $buy_quantity;

        if($payment < $buy_quantity * $price)
            {
                echo "The payment amount is insufficient.";
            }
        else
            {
                $sql = "UPDATE `products` SET `quantity`='$update_quantity' WHERE id='$id'";
                if($this->conn->query($sql)){
                    header("Location: ../views/dashboard.php");
                }
                else{
                echo "Error: " . $sql . "<br>" . $this->conn->error;
                }
            }       
    }

}

?>
