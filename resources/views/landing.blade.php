<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perpustakaan Digital</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
body{
    margin:0;
    height:100vh;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* GLASS CONTAINER */
.main-box{
    width:90%;
    max-width:1100px;
    background:rgba(187, 106, 224, 0.1);
    backdrop-filter:blur(15px);
    border-radius:20px;
    padding:50px;
    color:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.2);
}

/* TITLE */
.title{
    font-size:48px;
    font-weight:bold;
}

.subtitle{
    opacity:0.9;
}

/* BUTTON */
.btn-modern{
    padding:12px 30px;
    border-radius:50px;
    font-size:16px;
    margin-right:10px;
}

/* IMAGE */
.hero-img{
    width:100%;
}
</style>
</head>

<body>

<div class="main-box">
<div class="row align-items-center">

<!-- TEXT -->
<div class="col-md-6">
    <h1 class="title">Welcome</h1>
<h1 class="title">Perpustakaan Digital</h1>
<p class="subtitle mt-3">
Temukan ribuan buku, baca dimana saja, dan kelola koleksi bacaanmu dengan mudah.
</p>

<div class="mt-4">
<a href="{{ route('login') }}" class="btn btn-light btn-modern">
Login
</a>

</div>
</div>

<!-- IMAGE -->
<div class="col-md-6 text-center">
<img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" class="hero-img">
</div>

</div>
</div>

</body>
</html>