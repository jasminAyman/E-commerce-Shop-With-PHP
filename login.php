<?php

    session_start();
    $pageTitle = 'Login';

    if(isset($_SESSION['user'])){
        header('Location: index.php');  //redirect to index page
    }

    include "init.php";

    //Check If User Coming From HTTP Post Request
    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        if(isset($_POST['login'])){
            $user= $_POST['username'];
            $pass = $_POST['password'];
            $hashedpass = sha1($pass);
        
            //check if the user exist in database

            $stmt = $conn->prepare("SELECT UserID, Username , Password FROM users WHERE Username = ? AND Password = ?");

            $stmt->execute(array($user,$hashedpass));
            $get = $stmt->fetch();
            $count = $stmt->rowCount();

            // if count > 0 this mean the database contain record about this usename

            if ($count > 0) {
                $_SESSION['user'] = $user;  //register session name
                $_SESSION['uid'] = $get['UserID'];  //register session id for user
                header('Location: index.php');  //redirect to dashboard page
                exit();
            }
        }
        else{
            $formErrors = array();
            $username = $_POST['username'];
            $password = $_POST['password'];
            $password2 = $_POST['password2'];
            $email = $_POST['email'];

            if(isset($username)){

                $filteredUser = trim($username);
                $filteredUser = preg_replace('/[^a-zA-Zء-ي\s]/u', '', $filteredUser);
                if(strlen($filteredUser) < 4){
                    $formErrors[] = 'Username Must Be Larger Than 4 Characters';
                }
            }

            if(isset($password) && isset($password2)){

                if(empty($password)){
                    $formErrors[] = 'Sorry Password Cant Be Empty';
                }

                if(sha1($password) !== sha1($password2)){
                    $formErrors[] = 'Sorry Password Is Not Match';
                }
            }

            if(isset($email)){

                $filteredEmail = filter_var($email, FILTER_SANITIZE_EMAIL);
                if(filter_var($filteredEmail, FILTER_VALIDATE_EMAIL) != True){
                    $formErrors[] = 'Email Is Not Valid';
                }
            }

            if(empty($formErrors)){

                //Check If User Exist in Database
                $check = checkItem("Username", "users", $username);
                if($check == 1){

                    $formErrors[] = 'Sorry This User Is Exists';
                }
                else{
                    //Insert Userinfo Into Database
                    $stmt = $conn->prepare("INSERT INTO users (Username, Password, Email, RagStatus, Date) VALUES(:user, :pass, :email, 0, now())");
                    $stmt->execute(array(
                        'user' => $username, 
                        'pass' => sha1($password),
                        'email' => $email, 
                    ));

                   $successMsg = 'Congrats You Are Now Registerd User';
                }
            }

        }   
    }
?>

    <div class="container login-page">
        <h1 class="text-center">
            <span class="selected" data-class="login">Login</span> | 
            <span data-class="signup">Signup</span>
        </h1>
        <!--Start Login Form -->
        <form class="login" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
            <input class="form-control" type="text" name="username" autocomplete="off" placeholder="Type your username">
            <input class="form-control" type="password" name="password" autocomplete="new-password" placeholder="Type your password">
            <input class="btn btn-primary w-100" type="submit" name="login" value="Login">
        </form>
        <!--End Login Form -->

        <!--Start Signup Form -->
        <form class="signup" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
            <input class="form-control" type="text" name="username" autocomplete="off" placeholder="Type your username" pattern=".{4}" title="Username Must Be Between 4 Chars" required>
            <input class="form-control" type="password" name="password" autocomplete="new-password" placeholder="Type a complex password" minlength="4" required>
            <input class="form-control" type="password" name="password2" autocomplete="new-password" placeholder="Type a password again" minlength="4" required>
            <input class="form-control" type="email" name="email" placeholder="Type a valid email">
            <input class="btn btn-success w-100" type="submit" name="signup" value="Signup">
        </form>
        <!--End Signup Form -->
        <div class="the-errors text-center">
            <?php  

                if(!empty($formErrors)){
                    foreach($formErrors as $error){
                        echo '<div class="msg error">' . $error . '</div>';
                    }
                }

                if(isset($successMsg)){
                    echo '<div class="msg success">' . $successMsg . '</div>';
                }

            ?>
        </div>
    </div>

<?php
    include $tpl . "footer.php";
?>