<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-12 col-sm-8 col-md-5 col-lg-4">

        <div class="card shadow rounded-3">
            <div class="card-body p-4 rounded-3">
            <img src="img/foto.png" alt="" class="img-fluid mx-auto d-block mb-3" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
                <h3 class="text-center mb-4">Login</h3>

                <form action="login_process.php" method="POST">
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
                            type="password" 
                            name="password" 
                            class="form-control"
                            placeholder="Password"
                            required>
                    </div>

                    <button class="btn btn-success w-100">
                        Login
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Belum punya akun?
                    <a href="register.php">Daftar</a>
                </p>

            </div>
        </div>

    </div>
</div>

</body>
</html>
