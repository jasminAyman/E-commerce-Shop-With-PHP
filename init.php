<?php

    //Error Reporting

    ini_set('display_errors', 'On');
    error_reporting(E_ALL);

    include 'admin/config.php';

    $sessionUser = '';
    if(isset($_SESSION['user'])) {
        $sessionUser = $_SESSION['user'];
    }

    //Routes
    $lang = 'includes/languages/';    //language directory
    $tpl = 'includes/templates/';    //template directory
    $func = 'includes/functions/';   //Functions Directory
    $css = 'layouts/css/';  //css directory
    $js = 'layouts/js/';  //js directory
    // Include The Important Files

    include $func . 'functions.php';
    include $lang . 'en.php';
    include $tpl . 'header.php';

?>