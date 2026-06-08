<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Konfirmasi Pendaftaran</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:40px; }
        .card { background:#fff; border-radius:8px; padding:24px; max-width:480px; margin:auto; box-shadow:0 2px 10px rgba(0,0,0,.08); }
        label { display:block; margin-top:16px; }
        input[type="text"], input[type="email"] { width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:4px; }
        button { margin-top:20px; padding:12px 18px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer; }
        button:hover { background:#0056b3; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Form Pendaftaran</h1>
        <p>Isi data pendaftaran dan kirim konfirmasi secara lokal. Tidak perlu mengisi kredensial SMTP untuk percobaan dasar.</p>

        <form action="send_confirmation.php" method="post">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <button type="submit">Kirim Konfirmasi</button>
        </form>
    </div>
</body>
</html>
