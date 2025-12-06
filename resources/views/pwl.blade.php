<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Keren</title>
    <style>
        /* Gaya Umum */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1a1a2e; /* Latar belakang gelap yang keren */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Gaya Card/Kontainer Login */
        .card {
            background: #2c2c44; /* Warna card yang kontras */
            padding: 40px;
            border-radius: 15px; /* Sudut lebih membulat */
            width: 320px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); /* Bayangan yang lebih dramatis */
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px); /* Efek sedikit naik saat di-hover */
        }

        /* Gaya Judul */
        .header {
            margin-bottom: 30px;
        }

        h1 {
            color: #e94560; /* Warna merah muda/merah yang menarik untuk judul */
            font-size: 28px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        h2 {
            color: #ffffff; /* Warna putih untuk teks di bawah judul */
            font-size: 18px;
            margin-top: 0;
            font-weight: 400;
        }

        /* Gaya Input */
        input {
            width: calc(100% - 20px); /* Kalkulasi agar padding masuk */
            padding: 12px 10px;
            margin-bottom: 15px;
            border: 1px solid #444466; /* Border yang cocok dengan tema gelap */
            border-radius: 8px;
            background-color: #1a1a2e; /* Background input gelap */
            color: #ffffff; /* Teks input putih */
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input::placeholder {
            color: #8888aa;
        }

        input:focus {
            border-color: #e94560; /* Border fokus yang menarik */
            outline: none;
        }

        /* Gaya Tombol */
        button {
            width: 100%;
            margin-top: 15px;
            background: #00bcd4; /* Warna biru cyan yang modern dan kontras */
            color: #1a1a2e; /* Teks tombol gelap */
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out, transform 0.1s ease-in-out;
        }

        button:hover {
            background-color: #00acc1; /* Sedikit lebih gelap saat di-hover */
        }

        button:active {
            transform: scale(0.98); /* Efek klik yang halus */
        }

        /* Penambahan: Link lupa password */
        .forgot-password {
            margin-top: 10px;
            font-size: 14px;
        }
        .forgot-password a {
            color: #00bcd4;
            text-decoration: none;
            transition: color 0.3s;
        }
        .forgot-password a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <h1>LOGIN</h1>
        <h2>Selamat Datang di Laravel 12</h2>
    </div>
    <form>
        <input type="text" placeholder="Username atau Email" required>
        <input type="password" placeholder="Password" required>
        <button type="submit">MASUK</button>
    </form>
    
</div>

</body>
</html>