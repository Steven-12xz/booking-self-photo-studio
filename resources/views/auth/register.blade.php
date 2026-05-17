<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Little Frame Self Photo Studio</title>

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

        .register-container{
            width:100%;
            height:100vh;
            background:#E7DDD3;
            display:flex;
            overflow:hidden;
        }

        /* ================= LEFT SIDE ================= */

        .left-side{
            width:50%;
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
            width:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#E7DDD3;
            padding:40px 50px;
            overflow-y:auto;
        }

        .register-box{
            width:100%;
            max-width:400px;
        }

        /* ================= ICON ================= */

        .lock-icon{
            text-align:center;
            font-size:48px;
            color:#5C4438;
            margin-bottom:6px;
            line-height:1;
        }

        /* ================= TITLE ================= */

        .register-title{
            text-align:center;
            font-size:38px;
            font-weight:700;
            color:#5C4438;
            line-height:1.1;
            margin-bottom:8px;
        }

        .register-subtitle{
            text-align:center;
            font-size:14px;
            color:#6F5A4F;
            margin-bottom:30px;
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
            margin-bottom:18px;
        }

        .form-group label{
            display:block;
            margin-bottom:8px;
            font-size:15px;
            font-weight:500;
            color:#5C4438;
        }

        .form-control{
            width:100%;
            height:52px;
            border:none;
            border-radius:16px;
            background:#D9D9D9;
            padding:0 18px;
            font-size:14px;
            color:#555;
            box-shadow:none !important;
        }

        .form-control::placeholder{
            color:#9A9A9A;
        }

        /* ================= REGISTER BUTTON ================= */

        .btn-register{
            width:100%;
            height:54px;
            border:none;
            border-radius:18px;
            background:#5C4438;
            color:#fff;
            font-size:17px;
            font-weight:500;
            transition:.3s;
            margin-top:10px;
        }

        .btn-register:hover{
            background:#463229;
        }

        /* ================= LOGIN ================= */

        .login-link{
            margin-top:24px;
            text-align:center;
            font-size:12px;
            color:#7A655A;
        }

        .login-link a{
            color:#5C4438;
            text-decoration:none;
            font-weight:600;
        }

        .login-link a:hover{
            text-decoration:underline;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:992px){

            body{
                overflow:auto;
            }

            .register-container{
                width:100%;
                height:auto;
                min-height:100vh;
                flex-direction:column;
            }

            .left-side{
                width:100%;
                height:300px;
            }

            .right-side{
                width:100%;
                padding:40px 25px;
            }

            .register-box{
                max-width:100%;
            }

            .register-title{
                font-size:34px;
            }

        }

    </style>

</head>

<body>

    <div class="register-container">

        <!-- LEFT IMAGE -->
        <div class="left-side">

            <img src="{{ asset('assets/images/ModelStudio.png') }}" alt="studio">

        </div>

        <!-- RIGHT FORM -->
        <div class="right-side">

            <div class="register-box">

                <!-- ICON -->
                <div class="lock-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>

                <!-- TITLE -->
                <h1 class="register-title">
                    Buat Akun
                </h1>

                <!-- SUBTITLE -->
                <p class="register-subtitle">
                    Silahkan daftar akun anda
                </p>

                <!-- FORM REGISTER -->
                <form method="POST" action="{{ route('register') }}">

                    @csrf

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4 text-center">
                            Data belum lengkap atau password tidak cocok!
                        </div>
                    @endif

 <!-- USERNAME -->
<div class="form-group">

    <label>Username</label>

    <input
        type="text"
        name="name"
        class="form-control"
        placeholder="silahkan diisi...."
        value="{{ old('name') }}"
        required>

</div>

                    <!-- EMAIL -->
                    <div class="form-group">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="silahkan diisi...."
                            value="{{ old('email') }}"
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

                    <!-- CONFIRM PASSWORD -->
                    <div class="form-group">

                        <label>Konfirmasi Password</label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="silahkan diisi...."
                            required>

                    </div>

                    <!-- REGISTER BUTTON -->
                    <button type="submit" class="btn-register">
                        Register
                    </button>

                    <!-- LOGIN -->
                    <div class="login-link">

                        Sudah punya akun?

                        <a href="{{ route('login') }}">
                            Login
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>