<?php

require_once 'Database.php';

class User extends Database {

    public function register($request)
    {
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];
        $password = password_hash($request['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, username, password) VALUES ('$first_name', '$last_name', '$username', '$password')";
        if($this->conn->query($sql)){
            header("Location: ../views/login.php");

        }else{
            echo "Error: " . $sql . "<br>" . $this->conn->error;
        }
    }
    public function login($request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $this->conn->query($sql);

        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location:../views/dashboard.php");
            } else {
                echo "Invalid password.";
            }
        } else {
            echo "User not found.";
        }
    }

}
?>