
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | NEBEL LMS</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #e8f4ff, #f8fbff);
        }

        .login-box {
            width: 400px;
            margin: 7% auto;
        }

        .login-logo a {
            color: #0056b3;
            font-weight: bold;
        }

        .login-card-body {
            border-radius: 10px;
        }

        .login-box-msg {
            color: #555;
        }

        .btn-primary {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        @media(max-width: 450px) {
            .login-box {
                width: 90%;
            }
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="login-logo">
        <a href="#">
            <i class="fas fa-graduation-cap"></i>
            NEBEL LMS
        </a>
    </div>

    <div class="card">

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Sign in to access your account
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">

                @csrf

                <div class="input-group mb-3">

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email"
                           value="{{ old('email') }}"
                           required
                           autofocus>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>

                </div>

                <div class="input-group mb-3">

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-7">
                        <div class="icheck-primary">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   id="remember">

                            <label for="remember">
                                Remember Me
                            </label>
                        </div>
                    </div>

                    <div class="col-5">
                        <button type="submit"
                                class="btn btn-primary btn-block">
                            Sign In
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>

    <p class="text-center text-muted mt-3">
        &copy; 2026 NEBEL LMS. All rights reserved.
    </p>

</div>

</body>
</html>
