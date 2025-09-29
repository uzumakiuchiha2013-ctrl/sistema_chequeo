<?php
session_start();
unset($_SESSION['datos_tramite']);
unset($_SESSION['qr_content']);
echo "OK";
?>