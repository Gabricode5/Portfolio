<?php
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);
session_start();
include 'track.php';
$_SESSION['oldPage'] = basename($_SERVER['PHP_SELF']);

$feuille_style ='styles-dark.css';
$theme = 'dark';
if (isset($_COOKIE['theme'])) {
    $theme = $_COOKIE['theme'];
    switch($theme) {
        case 'dark' :
            $feuille_style ='styles-dark.css';
            break;
        case 'light' :
            $feuille_style ='styles-light.css';
            break;
    }
}
?>