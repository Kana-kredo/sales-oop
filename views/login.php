<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>login</title>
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
        <div class="container">
            <div class="row mx-auto mt-5" style="max-width:500px;">
                <h1 class="fw-bold text-primary text-center display-4">LOGIN <i class="fa-solid fa-right-to-bracket"></i></h1>
                <form action="../actions/login.php" method="post" class="mt-3 ">
                    <div class="row mb-3">
                        <div class="col-4">
                            <label for="username" class="form-label">Username</label>
                        </div>
                        <div class="col-8">
                            <input type="text" name="username" id="username" class="form-control" maxlength="20" placeholder="Username" required>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-4">
                            <label for="password" class="form-label">Password</label>
                        </div>
                        <div class="col-8">
                            <input type="password" name="password" id="password" class="form-control" maxlength="8" placeholder="Password" required>
                        </div>
                    </div>
                    <div class="row mx-auto">
                        <button type="submit" class="btn btn-primary w-100 mb-4">Login</button>
                    </div>
                </form>

                <button type="button" class="btn btn-danger w-50 text-center mx-auto mb-4" data-bs-toggle="modal" data-bs-target="#registerModal">Create an Account</button>
                </button>
            </div>
        </div>

        <!-- Modal -->
         <div class="modal fade" id="registerModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body p-5">
                        <h1 class="modal-title text-center text-danger"><i class="fa-solid fa-user-plus"></i> Registration</h1>
                        <form action="../actions/register.php" method="post">
                            <div class="row">
                                <div class="col">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" name="first_name" id="first_name" class="form-control" maxlength="20" required>
                                </div>
                                <div class="col">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" maxlength="20" required>
                                </div>
                            </div>
                            <label for="username" class="form-label mt-3">Username</label>
                            <input type="text" name="username" id="username" class="form-control" maxlength="20" required>
                            <label for="password" class="form-label mt-3">Password</label>  
                            <input type="password" name="password" id="password" class="form-control" maxlength="8" aria-describedby="password-info" required>

                            <div class="row mx-auto mt-4">
                                <button type="submit" class="btn btn-danger w-100 mb-4">Register</button>  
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
