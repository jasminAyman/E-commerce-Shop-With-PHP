<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php getTitle() ?></title>
        <link rel="stylesheet" href="<?php echo $css ?>bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo $css ?>all.min.css">
        <link rel="stylesheet" href="<?php echo $css ?>jquery-ui.css">
        <link rel="stylesheet" href="<?php echo $css ?>jquery.selectBoxIt.css">
        <link rel="stylesheet" href="<?php echo $css ?>frontend.css?v=<?php echo time(); ?>">
    </head>
    <body>
        <div class="upper-bar">
            <div class='container'>
                <?php
                    if(isset($_SESSION['user'])){ ?>

                        <div class="btn-group my-info">
                            <img class='image-resposive rounded-circle' src='me.png' alt=''>
                            <ul class="navbar-nav">
                                <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?php echo $_SESSION['user'] ?>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                    <li><a class="dropdown-item" href="new-ad.php">New Item</a></li>
                                    <li><a class="dropdown-item" href="profile.php#my-ads">My Items</a></li>
                                    <li><a class="dropdown-item" href="logout.php">Logout </a></li>
                                </ul>
                            </ul>
                        </div>

                    <?php
                    }
                    else{
                ?>
                        <a href="login.php">
                            <span class="justify-content-end">Login/Signup</span>
                        </a>
                <?php } ?>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-black">
            <div class="container">
                <a class="navbar-brand" href="index.php">E-commerce</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#app-nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="app-nav">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <?php
                        $allCats = getAllFrom("*", "categories", "where parent = 0", "", "ID", "ASC");
                        foreach($allCats as $cat){
                            echo "<li class='nav-item'>
                                <a href='categories.php?pageid=" . $cat['ID'] ."' class='nav-link'>"
                                    . $cat['Name'] . 
                                "</a>
                            </li>";
                        }
                    ?>
                </ul>
                </div>
            </div>
        </nav>
    
