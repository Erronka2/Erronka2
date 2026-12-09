<?php
session_start();
header('Cache-Control: no-store');
if (!isset($_SESSION['erabiltzailea'])) {
    header('Location: login.html');
    exit;
}
