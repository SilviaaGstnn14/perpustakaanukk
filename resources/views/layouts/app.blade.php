<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@livewireStyles

<title>{{ $title ?? 'Dashboard' }}</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>

body{
background:#f4f6f9;
}

/* SIDEBAR */

.sidebar{
position:fixed;
top:0;
bottom:0;
left:0;
width:250px;
background:#343a40;
padding-top:20px;
}

.sidebar .nav-link{
color:white;
padding:12px 20px;
}

.sidebar .nav-link:hover{
background:#495057;
border-radius:6px;
}

.sidebar .nav-link.active{
background:#007bff;
border-radius:6px;
}

/* MAIN */

.main-content{
margin-left:250px;
padding:20px;
}

/* CARD DASHBOARD */

.dashboard-card{
border:none;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
transition:0.3s;
}

.dashboard-card:hover{
transform:translateY(-5px);
box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.dashboard-icon{
width:50px;
height:50px;
}

.stat-number{
font-size:26px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

@include('components.layout.sidebar')

<main class="main-content col-md-10 ml-sm-auto">

@include('components.layout.navigasi')

{{ $slot }}

</main>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://unpkg.com/feather-icons"></script>

<script>
feather.replace()
</script>
@livewireScripts
</body>
</html>
