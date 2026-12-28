<?php
require_once __DIR__ . '/php/sessione.php';

logout();
header('Location: index.php');
exit;
