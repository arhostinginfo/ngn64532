<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/gp-login.css') }}?v={{ @filemtime(public_path('asset/css/gp-login.css')) }}">
</head>
<body class="gp-login">

<div class="gp-login-wrap">
    <div class="gp-login-name">
        <span class="gp-login-logo"><i class="fas fa-landmark" aria-hidden="true"></i></span>
        <div>
            <h1>ग्रामपंचायत नागापूर</h1>
            <p>प्रशासन विभाग</p>
        </div>
    </div>

    <div class="gp-login-card">
        <h2>Admin Login</h2>

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <form id="loginform" method="POST" action="{{ route('superlogin') }}">
            @csrf
            <div class="mb-3">
                <label for="superemail" class="form-label">वापरकर्ता नाव <small>Username</small></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user" aria-hidden="true"></i></span>
                    <input type="text" class="form-control" id="superemail" name="superemail" placeholder="Enter username" autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label for="superpassword" class="form-label">पासवर्ड <small>Password</small></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock" aria-hidden="true"></i></span>
                    <input type="password" class="form-control" id="superpassword" name="superpassword" placeholder="Enter password" autocomplete="current-password">
                    <span class="input-group-text" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="gp-login-btn"><i class="fas fa-right-to-bracket" aria-hidden="true"></i> Sign in</button>
        </form>
        <div class="gp-login-foot"><a href="{{ url('/') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> वेबसाईट</a></div>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#superpassword');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>
