<?php
session_start();

if (isset($_GET['theme'])){
    //enregistrer en session
    //$_SESSION['theme'] = $_GET['theme'];

    setcookie('theme', $_GET['theme'], time()+ 60 * 60 * 25 * 60);

    //rediriger vers index
    if (isset($_SESSION['oldPage'])){
        header(('Location: '.$_SESSION['oldPage']));
    }
    else{
        //header(('Location: '.$_SESSION['oldPage']));
        header($_SESSION['Location: index.php']);
    }
    header('Location: '.$_SESSION['oldPage']);
}
?>