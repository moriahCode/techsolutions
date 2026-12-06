<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: connexion-client.php");
exit;
