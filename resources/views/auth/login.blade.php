<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIMA APP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main:     #FFFDFC;
            --sidebar-bg:  #F8E1E8;
            --accent-pink: #E38CA6;
            --accent-pink-dk: #D97591;
            --text-dark:   #3E3A3A;
            --text-muted:  #8A8384;
            --radius-lg:   24px;
            --radius-sm:   12px;
            --shadow-soft: 0 10px 30px rgba(62, 58, 58, 0.08);
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--bg-main) 55%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
            padding: 40px 34px;
        }

        .login-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--sidebar-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 18px;
        }

        .login-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 26px;
            text-align: center;
            margin-bottom: 4px;
        }

        .login-subtitle {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: var(--radius-sm);
            border: 1px solid rgba(62, 58, 58, 0.12);
            padding: 10px 16px;
        }

        .form-control:focus {
            border-color: var(--accent-pink);
            box-shadow: 0 0 0 0.15rem rgba(227, 140, 166, 0.2);
        }

        .btn-login {
            background: var(--accent-pink);
            border: none;
            border-radius: var(--radius-sm);
            color: #fff;
            font-weight: 500;
            padding: 10px 0;
        }

        .btn-login:hover {
            background: var(--accent-pink-dk);
            color: #fff;
        }

        .alert-danger {
            border: none;
            border-radius: var(--radius-sm);
            background-color: #F9EAEC;
            color: #C97984;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <div class="login-icon">🎓</div>

        <div class="login-title">SIMA APP</div>
        <div class="login-subtitle">Sistem Informasi Mahasiswa</div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required autofocus>
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-login w-100">Masuk</button>
        </form>

    </div>

</body>
</html>
