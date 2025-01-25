<?php
$page = basename($_SERVER['PHP_SELF']);

$visites = [];
if (isset($_COOKIE['visites'])) {
    $visites = json_decode($_COOKIE['visites'], true);
}

if (isset($visites[$page])) {
    $visites[$page]++;
}
else {
    $visites[$page] = 1;
}

setcookie('visites', json_encode($visites), time() + 365*60*60*24);
?>