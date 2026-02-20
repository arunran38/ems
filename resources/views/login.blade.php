<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body {
            background: var(--sidebar-gradient) !important;
            display: flex;
            flex-direction: column;
            align-items: left;

            justify-content: left;
        }
    </style>


<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-transparent px-4">
    <a class="navbar-brand fw-bold" href="{{url('/')}}">
Software Division
    </a>
</nav>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 85vh;">
        <div class="col-lg-5 col-md-6">
            <div class="card login-card border-0">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <i class="bi bi-person-circle login-icon"></i>
                        <h3 class="fw-bold mt-3">Welcome</h3>
                        <p class="text-muted">Login to your account</p>
                    </div>

                    <form method="POST" action="{{ route('login_user') }}">
                        @csrf
                        
                        @if(session('error'))
                            <div class="alert alert-danger py-2 small mb-3">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                {{ session('error') }}
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email"
                                    class="form-control bg-light border-0"
                                    placeholder="Enter email" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" name="password"
                                    class="form-control bg-light border-0"
                                    placeholder="Enter password" required>
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label fw-semibold text-muted" for="remember">
                                Remember me
                            </label>
                        </div>

                        <button type="submit" name="login"
                            class="btn btn-primary btn-premium w-100">
                            Login
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
