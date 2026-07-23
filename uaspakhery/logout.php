<?php
session_start();
session_unset();
session_destroy();

// Tampilkan halaman logout dengan pesan
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
</head>
<body>
    <p>Logout berhasil. Mengalihkan ke halaman login...</p>
    <script>
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 1000);
    </script>
</body>
</html>
