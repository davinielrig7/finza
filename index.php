<?php
session_start();
header("Location: " . (empty($_SESSION["empresa_id"]) ? "login-usuario.php" : "dashboard.php"));
exit;
