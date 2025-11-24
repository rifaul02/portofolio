<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta author="ChatGPT" content="OpenAI" />
  <title>Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <script src="https://kit.fontawesome.com/releases/v6.0.0/js/all.js" crossorigin="anonymous"></script>
  <style>
    body {
      background-color: #f7ecee;
    }

    .border {
      border: 1px solid #b06666;
    }

    .bg-primary {
      background-color: #800000;
      border-color: #800000;
    }

    .btn-primary:hover {
      background-color: #000444;
      border-color: #000444;
    }

    .text-primary {
      color: #800000;
    }

    .form-control:focus {
      border-color: #800000;
      box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
    }

    .card-header, .card-footer {
      background-color: #1b0a84;
      color: white;
    }

    .card-footer a {
      color: #f18aac; /* warna pink cerah */
      text-decoration: none; /* hilangkan garis bawah */
      font-weight: 600; /* teks lebih tebal */
    }

    .card-footer a:hover {
      color: #831a4d; /* warna pink gelap saat hover */
      text-decoration: underline; /* beri garis bawah saat hover */
    }
  </style>
</head>
<body>
  <div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
      <main>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-5">
              <div class="card shadow-lg border-0 rounded-lg mt-5">
                <div class="card-header">
                  <h3 class="text-center font-weight-light my-4">Login</h3>
                </div>
                <div class="card-body">
                  <!-- Form login -->
                  <form action="login.php" method="POST">
                    <div class="form-floating mb-3">
                      <input class="form-control" id="inputUsername" type="text" name="username" placeholder="Username" required />
                      <label for="inputUsername">Username</label>
                    </div>
                    <div class="form-floating mb-3">
                      <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Password" required />
                      <label for="inputPassword">Password</label>
                    </div>
                    <div class="form-check mb-3">
                      <input class="form-check-input" id="rememberMe" name="remember" type="checkbox" />
                      <label class="form-check-label" for="rememberMe">Remember Me</label>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                      <a class="small" href="#">Forgot Password?</a>
                      <button class="btn btn-primary" type="submit">Login</button>
                    </div>
                  </form>
                </div>
                <div class="card-footer text-center py-3">
                  <div class="small">
                    <a href="register.php">Need an account? Sign up!</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- JS Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="js/scripts.js"></script>
</body>
</html>
