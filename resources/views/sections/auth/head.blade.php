<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Style CSS --}}
    <style>

        body{
            margin:0;
            padding:0;
            height:100vh;
            background: #f8fbff;
            /* background:#eef0f4; */
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial, Helvetica, sans-serif;
        }

        .login-box{
            width:500px;
            background:#3f5a91;
            border-radius:20px;
            padding:40px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .back-icon a{
            display: flex;
            font-size: 20px;
            text-decoration:none;
            font-weight:bold;
        }

        .logo-icon{
            text-align:center;
            font-size:80px;
            color:#f3ef2d;
            margin-bottom:10px;
        }

        .login-title{
            text-align:center;
            color:#f3ef2d;
            font-size:55px;
            font-weight:bold;
            margin-bottom:35px;
        }

        .input-group{
            margin-bottom:25px;
        }

        .input-group-text{
            background:#ffffff;
            border:none;
            color:#3f5a91;
            font-size:22px;
            border-radius:10px 0 0 10px;
            padding:15px 20px;
        }

        .form-control{
            height:65px;
            border:none;
            border-radius:0 10px 10px 0;
            font-size:20px;
            padding-left:15px;
        }

        .form-control:focus{
            box-shadow:none;
        }

        .options{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .form-check-label{
            color:white;
            font-size:18px;
            margin-left:5px;
        }

        .form-check-input{
            width:20px;
            height:20px;
            cursor:pointer;
        }

        .forgot-password{
            color:#f3ef2d;
            text-decoration:none;
            font-size:18px;
            transition:0.3s;
        }

        .forgot-password:hover{
            color:white;
        }

        .btn-login{
            width:100%;
            height:70px;
            border:none;
            border-radius:10px;
            background:#f3ef2d;
            color:#2f4780;
            font-size:22px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn-login:hover{
            background:white;
            color:#3f5a91;
        }

        .register-text{
            text-align:center;
            color:white;
            margin-top:25px;
            font-size:20px;
        }

        .register-text a{
            color:#f3ef2d;
            text-decoration:none;
            font-weight:bold;
        }

        .register-text a:hover{
            color:white;
        }

    </style>

</head>
