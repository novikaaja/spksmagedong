<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SPK LMS</title>

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI',sans-serif;
    }

    body{
        background:#ff1493;
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .login-card{
        width:380px;
        background:white;
        padding:30px;
        border-radius:15px;
        box-shadow:0 5px 15px rgba(0,0,0,0.2);
        text-align:center;
    }

    .logo{
        width:80px;
        height:80px;
        object-fit:cover;
        margin-bottom:10px;
    }

    h2{
        color:#ff1493;
        margin-bottom:5px;
    }

    p{
        color:#666;
        margin-bottom:20px;
    }

    input{
        width:100%;
        padding:12px;
        margin-bottom:12px;
        border:1px solid #ddd;
        border-radius:8px;
    }

    button{
        width:100%;
        padding:12px;
        border:none;
        background:#ff1493;
        color:white;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
    }

    button:hover{
        opacity:0.9;
    }

    .error{
        color:red;
        margin-top:10px;
    }

    </style>

</head>
<body>

<div class="login-card">

    <img src="../assets/img/logosmagedong.png" class="logo">

    <h2>SPK AHP LMS</h2>

    <p>SMAN 1 GEDONG TATAAN</p>

    <form action="process_login.php" method="POST">

        <input
            type="text"
            name="username"
            placeholder="Masukkan Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
            required
        >

        <button type="submit">
            LOGIN
        </button>

    </form>

    <?php
    if(isset($_GET['error'])){
        echo "<div class='error'>Username atau Password Salah</div>";
    }
    ?>

</div>

</body>
</html>