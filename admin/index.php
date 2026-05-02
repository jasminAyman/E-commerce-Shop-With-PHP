<?php 
    session_start();
    $noNavbar = '';
    $pageTitle = 'Login';

    if(isset($_SESSION['username'])){
        header('Location: dashboard.php');  //redirect to dashboard page
    }

    include 'init.php';

    //Check If User Coming From HTTP Post Request
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
         
        $username = $_POST['user'];
        $password = $_POST['pass'];
        $hashedpass = sha1($password);
       
        //check if the user exist in database

        $stmt = $conn->prepare("SELECT UserID, Username , Password FROM users WHERE Username = ? AND Password = ? AND GroupID = 1 LIMIT 1");
        $stmt->execute(array($username,$hashedpass));
        $row = $stmt->fetch();
        $count = $stmt->rowCount();

        // if count > 0 this mean the database contain record about this usename

        if ($count > 0) {
            $_SESSION['username'] = $username;  //register session name
            $_SESSION['ID'] = $row['UserID'];  //register session id
            header('Location: dashboard.php');  //redirect to dashboard page
            exit();
        }
    }
?>

    <form class="login" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
        <h4 class="text-center">Admin Login</h4>
        <input class="form-control" type="text" name="user" placeholder="Username" autocomplete="off">
        <input class="form-control" type="password" name="pass" placeholder="Password" autocomplete="new-password">
        <input class="btn btn-primary w-100" type="submit" value="Login">
    </form>

<?php include $tpl . 'footer.php'; ?>