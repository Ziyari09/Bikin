<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>
<link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-12 col-sm-9 col-md-6 col-lg-4">

        <div class="card shadow rounded-4 border-0">
            <div class="card-body p-4">
            <img src="img/foto.png" alt="" class="img-fluid mx-auto d-block mb-3" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
                <h3 class="text-center mb-4">Create Account</h3>

                <form action="register_process.php" method="POST">
                    <div class="mb-3">
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control"
                            placeholder="Username"
                            required>
                    </div>

                    <div class="mb-3">
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control"
                            placeholder="Email"
                            required>
                    </div>

                    <div class="mb-3">
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control"
                            placeholder="Password"
                            required>
                    </div>

                    <button class="btn btn-primary w-100 rounded-pill">
                        Register
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Sudah punya akun?
                    <a href="login.php">Login</a>
                </p>

            </div>
        </div>

    </div>
</div>

</body>
</html>
