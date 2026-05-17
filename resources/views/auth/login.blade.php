<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Little Frame Self Photo Studio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            width:100%;
            min-height:100vh;
            background:#000;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:0;
            overflow:hidden;
        }

        /* ================= CONTAINER ================= */

        .login-container{
            width:100%;
            height:100vh;
            background:#E7DDD3;
            display:flex;
            overflow:hidden;
        }

        /* ================= LEFT SIDE ================= */

        .left-side{
            width:40%;
            height:100%;
            overflow:hidden;
            background:#000;
        }

        .left-side img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }

        /* ================= RIGHT SIDE ================= */

        .right-side{
            width:60%;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#E7DDD3;
            padding:60px 90px;
            overflow-y:auto;
        }

        .login-box{
            width:100%;
            max-width:430px;
        }

       .lock-icon{
    text-align:center;
    font-size:48px;
    color:#5C4438;
    margin-bottom:6px;
    line-height:1;
}

.login-title{
    text-align:center;
    font-size:38px;
    font-weight:700;
    color:#5C4438;
    line-height:1.1;
    margin-bottom:8px;
}

        .login-subtitle{
            text-align:center;
            font-size:15px;
            color:#6F5A4F;
            margin-bottom:38px;
        }

        /* ================= ALERT ================= */

        .alert{
            border:none;
            border-radius:14px;
            font-size:14px;
            padding:14px;
        }

        /* ================= FORM ================= */

        .form-group{
            margin-bottom:20px;
        }

        .form-group label{
            display:block;
            margin-bottom:8px;
            font-size:16px;
            font-weight:500;
            color:#5C4438;
        }

        .form-control{
            width:100%;
            height:54px;
            border:none;
            border-radius:16px;
            background:#D9D9D9;
            padding:0 18px;
            font-size:15px;
            color:#555;
            box-shadow:none !important;
        }

        .form-control::placeholder{
            color:#9A9A9A;
        }

        /* ================= REMEMBER ================= */

        .remember{
            display:flex;
            align-items:center;
            gap:10px;
            margin-top:-3px;
            margin-bottom:24px;
            color:#6A564B;
            font-size:14px;
        }

        .remember input{
            width:17px;
            height:17px;
            accent-color:#5C4438;
        }

        /* ================= LOGIN BUTTON ================= */

        .btn-login{
            width:100%;
            height:56px;
            border:none;
            border-radius:18px;
            background:#5C4438;
            color:#fff;
            font-size:18px;
            font-weight:500;
            transition:.3s;
        }

        .btn-login:hover{
            background:#463229;
        }

        /* ================= DIVIDER ================= */

        .divider{
            display:flex;
            align-items:center;
            text-align:center;
            margin:28px 0 20px;
            color:#7A655A;
            font-size:11px;
        }

        .divider::before,
        .divider::after{
            content:'';
            flex:1;
            border-bottom:1px solid #9A867A;
        }

        .divider::before{
            margin-right:10px;
        }

        .divider::after{
            margin-left:10px;
        }

        /* ================= GOOGLE BUTTON ================= */

        .google-btn{
            width:100%;
            height:52px;
            border:none;
            border-radius:16px;
            background:#D9D9D9;
            display:flex;
            justify-content:center;
            align-items:center;
            gap:12px;
            font-size:16px;
            color:#555;
            font-weight:500;
            text-decoration:none;
            transition:.3s;
        }

        .google-btn:hover{
            background:#CECECE;
        }

        .google-btn img{
            width:22px;
        }

        /* ================= SIGNUP ================= */

        .signup{
            margin-top:28px;
            text-align:center;
            font-size:12px;
            color:#7A655A;
        }

        .signup a{
            color:#5C4438;
            text-decoration:none;
            font-weight:600;
        }

        .signup a:hover{
            text-decoration:underline;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:992px){

            body{
                overflow:auto;
            }

            .login-container{
                width:100%;
                height:auto;
                min-height:100vh;
                flex-direction:column;
            }

            .left-side{
                width:100%;
                height:320px;
            }

            .right-side{
                width:100%;
                padding:40px 25px;
            }

            .login-box{
                max-width:100%;
            }

            .login-title{
                font-size:42px;
            }

        }

    </style>

</head>

<body>

    <div class="login-container">

        <!-- LEFT IMAGE -->
        <div class="left-side">

            <img src="{{ asset('assets/images/ModelStudio.png') }}" alt="studio">

        </div>

        <!-- RIGHT FORM -->
        <div class="right-side">

            <div class="login-box">

             <!-- ICON -->
<div class="lock-icon">
    <i class="bi bi-lock-fill"></i>
</div>

<!-- TITLE -->
<h1 class="login-title">
    Selamat Datang
</h1>

                <!-- SUBTITLE -->
                <p class="login-subtitle">
                    Silahkan masuk akun anda
                </p>

                <!-- FORM LOGIN -->
                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    {{-- ERROR LOGIN --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4 text-center">
                            Username atau password salah!
                        </div>
                    @endif

                    <!-- USERNAME -->
                    <div class="form-group">

                        <label>Username</label>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            placeholder="silahkan diisi...."
                            value="{{ old('username') }}"
                            required>

                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label>Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="silahkan diisi...."
                            required>

                    </div>

                    <!-- REMEMBER -->
                    <div class="remember">

                        <input
                            type="checkbox"
                            name="remember">

                        <span>Remember me</span>

                    </div>

                    <!-- LOGIN BUTTON -->
                    <button type="submit" class="btn-login">
                        Login
                    </button>

                    <!-- DIVIDER -->
                    <div class="divider">
                        Continue with Google
                    </div>

                    <!-- GOOGLE BUTTON -->
                    <a href="{{ route('google.login') }}" class="google-btn">

                        <img src="https://cdn-icons-png.flaticon.com/512/281/281764.png" alt="google">

                        Google

                    </a>

                    <!-- SIGN UP -->
                    <div class="signup">

                        Don’t have an account?

                        <a href="{{ route('register') }}">
                            Sign Up
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>