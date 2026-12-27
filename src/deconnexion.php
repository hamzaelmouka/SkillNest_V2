<?php
// Récupérer la session puis la détruire
session_start();
session_destroy();

header('Location: index.php');
exit;