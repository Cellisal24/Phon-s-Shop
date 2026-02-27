<!-- <?php 
session_start();
session_destroy();
 header('location:'.'../../index.php');
?> -->
<?php
session_start();

// Destroy the session
session_unset();
session_destroy();

// Display SweetAlert2 alert and redirect
echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
echo "<script>
    Swal.fire({
        title: 'Logged Out!',
        text: 'You have been logged out successfully.',
        icon: 'success',
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '../../index.php'; // Replace with your login page URL
        }
    });
</script>";
exit;
?>