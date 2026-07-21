<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | Gourmet Haven</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1470&q=80')
                        center/cover no-repeat;
            height: 100vh;
            margin: 0;
            color: #fff;
            display: flex;
            flex-direction: column;
        }
        nav {
            padding: 15px 30px;
        }
        .welcome-box {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>
<body>
    {{-- Laravel Auth Links --}}
    <nav class="d-flex justify-content-end">
        @if (Route::has('login'))
            <div class="text-end">
                @auth
                    <a href="{{ url('/home') }}" class="btn btn-light me-2">Home</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-warning">Register</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    {{-- Welcome Section --}}
    <div class="welcome-box">
        <h1 class="display-2 fw-bold mb-4">Gourmet Haven</h1>
        <p class="lead mb-5">Savor the finest culinary creations</p>
        <a href="{{ route('home') }}" class="btn btn-lg btn-warning px-5 py-3 fw-bold">
            Enter Menu →
        </a>
    </div>
</body>
</html>
