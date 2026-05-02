<?php

    include 'config.php';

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

    //Include Navbar On All Pages Except The One With $noNavbar Variable

    if(!isset($noNavbar)){ include $tpl . "navbar.php"; }

?>