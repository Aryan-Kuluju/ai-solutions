<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$auth = new Auth();
$auth->logout();

header('Location: login.php');
exit;
