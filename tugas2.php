<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="author" content="Admin" />
  <title>Create Account</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <script src="https://kit.fontawesome.com/releases/v6.0.0/js/all.js" crossorigin="anonymous"></script>
  <style>
    body {
      background-color: #f7ecee;
    }

    .card {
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

    .card-footer a {
      color: #f18aac; /* warna pink cerah */
      text-decoration: none; /* hilangkan garis bawah */
      font-weight: 600; /* teks lebih tebal */
    }

    .card-footer a:hover {
      color: #831a4d; /* warna pink gelap saat hover */
      text-decoration: underline; /* beri garis bawah saat hover */
    }

    .card-header, .card-footer {
      background-color: #800000;
      color: white;
    }
  </style>
</head>
<body>
  <div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
      <main>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-7">
              <div class="card shadow-lg border-0 rounded-lg mt-5">
                <div class="card-header">
                  <h3 class="text-center font-weight-light my-4">Create Account</h3>
                </div>
                <div class="card-body">
                  <form action="register.php" method="POST">
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <div class="form-floating mb-3 mb-md-0">
                          <input class="form-control" id="inputFirstName" type="text" name="first_name" placeholder="Enter your first name" required />
                          <label for="inputFirstName">First name</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input class="form-control" id="inputLastName" type="text" name="last_name" placeholder="Enter your last name" required />
                          <label for="inputLastName">Last name</label>
                        </div>
                      </div>
                    </div>
                    <div class="form-floating mb-3">
                      <input class="form-control" id="inputEmail" type="email" name="email" placeholder="name@example.com" required />
                      <label for="inputEmail">Email address</label>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <div class="form-floating mb-3 mb-md-0">
                          <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Create a password" required />
                          <label for="inputPassword">Password</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating mb-3 mb-md-0">
                          <input class="form-control" id="inputPasswordConfirm" type="password" name="confirm_password" placeholder="Confirm password" required />
                          <label for="inputPasswordConfirm">Confirm Password</label>
                        </div>
                      </div>
                    </div>
                    <div class="mt-4 mb-0">
                      <div class="d-grid">
                        <button class="btn btn-primary btn-block" type="submit">Create Account</button>
                      </div>
                    </div>
                  </form>
                </div>
                <div class="card-footer text-center py-3">
                  <div class="small"><a href="login.php">Have an account? Go to login</a></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="js/scripts.js"></script>
</body>
</html>