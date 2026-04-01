<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Library</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            width: 100%;
            max-width: 400px; /* Menjaga lebar tetap ideal */
            padding: 30px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .form-control {
            border-radius: 50px;
            height: 45px;
        }
        .btn-login {
            width: 100%;
            border-radius: 50px;
            padding: 10px;
            font-weight: bold;
        }
    </style>
    @livewireStyles
</head>
<body>

    {{ $slot }}

    @livewireScripts
</body>
</html>