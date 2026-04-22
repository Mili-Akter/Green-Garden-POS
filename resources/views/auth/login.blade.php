<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Green Garden POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.9) 0%, rgba(30, 126, 52, 0.95) 100%),
                        url('https://images.unsplash.com/photo-1523050854058-8df5982cceb9?w=1920&q=80') no-repeat center center;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            display: flex;
            width: 90%;
            max-width: 1000px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }
        .login-left h1 { font-size: 42px; font-weight: 700; margin-bottom: 10px; }
        .login-left h2 { font-size: 28px; font-weight: 600; margin-bottom: 20px; }
        .login-left .university-name { font-size: 18px; font-weight: 500; opacity: 0.9; margin-bottom: 30px; }
        .login-left .features { margin-top: 30px; text-align: left; width: 100%; }
        .login-left .feature-item { display: flex; align-items: center; margin: 15px 0; font-size: 14px; }
        .login-left .feature-item i { width: 30px; height: 30px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; }
        .login-right { flex: 1; padding: 50px 40px; display: flex; flex-direction: column; justify-content: center; }
        .login-right h3 { color: #28a745; font-size: 28px; font-weight: 600; margin-bottom: 10px; }
        .login-right .subtitle { color: #6c757d; margin-bottom: 30px; }
        .form-label { font-weight: 500; color: #333; }
        .btn-success { background-color: #28a745; border-color: #28a745; padding: 12px; font-weight: 500; }
        .btn-success:hover { background-color: #1e7e34; border-color: #1e7e34; }
        .footer-text { text-align: center; margin-top: 20px; font-size: 12px; color: #6c757d; }
        @media (max-width: 768px) {
            .login-container { flex-direction: column; }
            .login-left { padding: 30px 20px; }
            .login-right { padding: 30px 20px; }
            .login-left h1 { font-size: 32px; }
            .login-left h2 { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <i class="fas fa-leaf fa-3x mb-3"></i>
            <h1>Green Garden</h1>
            <h2>POS System</h2>
            <p class="university-name">Daffodil International University</p>
            <div class="features">
                <div class="feature-item"><i class="fas fa-tags"></i><span>Category & Product Management</span></div>
                <div class="feature-item"><i class="fas fa-shopping-cart"></i><span>Easy Order Processing</span></div>
                <div class="feature-item"><i class="fas fa-receipt"></i><span>Instant Receipt Printing</span></div>
                <div class="feature-item"><i class="fas fa-chart-bar"></i><span>Sales Reports & Analytics</span></div>
            </div>
        </div>
        <div class="login-right">
            <h3>Welcome Back!</h3>
            <p class="subtitle">Sign in to continue to Green Garden POS</p>
            
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-success w-100 btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>
            
            <p class="footer-text">2026 Green Garden POS DIU</p>
            <p class="footer-text" style="font-size: 11px; margin-top: 5px;">Developed by Most. Mili Akter (222-15-6078)</p>
        </div>
    </div>
</body>
</html>