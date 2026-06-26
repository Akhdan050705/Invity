<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        Swal.fire({
            title: 'Berhasil Logout',
            text: 'Sampai jumpa lagi!',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            window.location = 'index.php';
        });
    </script>
</body>
</html>