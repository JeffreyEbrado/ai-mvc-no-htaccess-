<?php
require_once __DIR__ . '/routes.php';
require_once __DIR__ . '/Controller/MainController.php';

$controller = new MainController();
$controller->handleRequest();
?>
