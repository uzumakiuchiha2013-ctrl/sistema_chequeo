<?php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit();

?>

<script>
function cerrarSesion() {
    const btn = document.getElementById('logoutBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cerrando sesión...';
    btn.disabled = true;
    setTimeout(() => {
        window.location.href = 'cerrar_sesion.php';
    }, 30000); // Breve pausa para mostrar el spinner
}
</script>