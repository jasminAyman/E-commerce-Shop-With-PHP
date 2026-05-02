<?php

    /*
    ================================================
    == Manage Users Page
    == You Can Add | Edit | Delete Users From Here
    ================================================
    */

    session_start();
    $pageTitle = 'Users';

    if(isset($_SESSION['username'])){

        include 'init.php';

        $do = isset($_GET['do']) ?  $_GET['do'] : 'Manage';

        //Start Manage Page
        if($do == 'Manage'){//Manage Users Page 

            $query = '';

            if(isset($_GET['page']) && $_GET['page'] == 'Pending'){

                $query = "AND RagStatus = 0";
            }

            $stmt = $conn->prepare("SELECT * FROM users WHERE GroupID != 1 $query");
            $stmt->execute();
            $rows = $stmt->fetchAll();

            if(!empty($rows)){
        ?>
            
            <h1 class='text-center'>Manage Users</h1>
            <div class='container'>
                <div class="table-responsive">
                    <table class="main-table manage-users text-center table table-bordered table-striped">
                        <tr>
                            <td>#ID</td>
                            <td>Image</td>
                            <td>Username</td>
                            <td>Email</td>
                            <td>Full Name</td>
                            <td>Registerd Date</td>
                            <td>Control</td>
                        </tr>

                        <?php
                            foreach($rows as $row){
                                echo "<tr>";
                                    echo "<td>". $row['UserID'] ."</td>";
                                    echo "<td>";
                                    if(empty($row['userImage'])){
                                        echo "<img src='upload/images/me.png' alt=''>";
                                    }
                                    else{
                                        echo "<img src='upload/images/" . $row['userImage'] . "' alt=''>";
                                    }
                                    echo "</td>";
                                    echo "<td>". $row['Username'] ."</td>";
                                    echo "<td>". $row['Email'] ."</td>";
                                    echo "<td>". $row['FullName'] ."</td>";
                                    echo "<td>". $row['Date']."</td>";
                                    echo "<td>
                                        <a href='users.php?do=Edit&userId=". $row['UserID']."' class='btn btn-success'><i class='fa fa-edit'></i>Edit</a>
                                        <a href='users.php?do=Delete&userId=". $row['UserID']."' class='btn btn-danger confirm'><i class='fa fa-close'></i>Delete</a> ";

                                        if($row['RagStatus'] == 0){

                                            echo "<a href='users.php?do=Activate&userId=". $row['UserID']."' class='btn btn-info text-white'><i class='fa fa-check'></i>Activate</a>";
                                        }

                                    echo "</td>";
                                echo "</tr>";
                            }
                        ?>
                       
                    </table>
                </div>
                <a href="users.php?do=Add" class="btn btn-primary" style="padding: 3px 10px"><i class="fa fa-plus-circle"></i> New Users</a>
            </div>
            <?php
            }
            else{
                echo '<div class="container">';
                    echo '<div class="nice-message">There\'s No Users To Show</div>';
                    echo '<a href="users.php?do=Add" class="btn btn-primary" style="padding: 3px 10px"><i class="fa fa-plus-circle"></i> New Users</a>';
                echo '</div>';
            } 
            ?>
        <?php    
        }

        elseif($do == 'Add'){?>

            <!--Add Users Page-->
            <h1 class='text-center'>Add User</h1>
            <div class='container'>
                <form action="?do=Insert" method="POST" class="form-horizontal" enctype="multipart/form-data">
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-10">
                            <input type="text" name="username" class="form-control" auto-complete="off" required placeholder="Username To Login Into Shop">
                        </div>
                    </div> <!--username-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10 ">
                            <input type="password" name="password" class="password form-control" auto-complete="new-password" required placeholder="Password Must To Be Hard & Complex">
                            <!-- <i class="show-pass fa fa-eye"></i> -->
                        </div>
                    </div> <!--password-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10 ">
                            <input type="email" name="email" class="form-control" required placeholder="Email Must Be Valid">
                        </div>
                    </div> <!--email-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Full Name</label>
                        <div class="col-sm-10">
                            <input type="text" name="full" class="form-control" required placeholder="Full Name Appear In Your Profile Page">
                        </div>
                    </div> <!--fullname-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">User Image</label>
                        <div class="col-sm-10">
                            <input type="file" name="userImage" class="form-control" required>
                        </div>
                    </div> <!--userImage-->

                    <div class="form-group form-group-lg">
                        <div class="col-sm-offset-2 col-sm-10 mt-3">
                            <input type="submit" value="Add User" class="btn btn-primary btn-sm">
                        </div>
                    </div> <!--button-->
                </form>
            </div>
        <?php    
        }

        elseif($do == 'Insert'){ //Insert Page

            if($_SERVER['REQUEST_METHOD'] == 'POST'){

                echo "<h1 class='text-center'>Insert User</h1>";
                echo "<div class='container'>";

                //Upload Image
                $imageName = $_FILES['userImage']['name'];
                $imageSize = $_FILES['userImage']['size'];
                $imageTmp = $_FILES['userImage']['tmp_name'];
                $imageType = $_FILES['userImage']['type'];

                //List Of Allowed Image Typed To Upload
                $imageAllowedExtension = array("jpeg", "jpg",  "png", "gif");

                //Get Image Extension      explode method->convert string into array
                $imageExtension = explode('.', $imageName);
                $imageExtension = strtolower(end($imageExtension));
                

                //Get Variable From The Form
                $user = $_POST['username'];
                $pass = $_POST['password'];
                $email = $_POST['email'];
                $name = $_POST['full'];

                $hashPass = sha1($_POST['password']);

                //Validate the form 

                $formErrors = array();

                if(strlen($user) < 4){
                    $formErrors[] = 'Username Cant Be Less Than <strong>4 Characters</strong>';
                }
                if(strlen($user) > 20){
                    $formErrors[] = 'Username Cant Be More Than <strong>20 Characters</strong>';
                }
                if(empty($user)){
                    $formErrors[] = 'Username Cant Be <strong>Empty</strong>';
                }
                if(empty($pass)){
                    $formErrors[] = 'Password Cant Be <strong>Empty</strong>';
                }
                if(empty($name)){
                    $formErrors[] = 'Name Cant Be <strong>Empty</strong>';
                }
                if(empty($email)){
                    $formErrors[] = 'Email Cant Be <strong>Empty</strong>';
                }
                if(!empty($imageName) && ! in_array($imageExtension, $imageAllowedExtension)){
                    $formErrors[] = 'This Extension Is Not <strong>Allowed</strong>';
                }
                if(empty($imageName)){
                    $formErrors[] = 'Image Is <strong>Required</strong>';
                }
                if($imageSize > 4194304){
                    $formErrors[] = 'Image Cant Be Larger Than <strong>4MB</strong>';
                }

                foreach($formErrors as $error){
                    echo '<div class="alert alert-danger">' . $error . '</div>';
                }

                //Check If There's No Error Proceed The Update Operation
                if(empty($formErrors)){

                    $image = rand(0, 10000000) . '_' . $imageName;
                    move_uploaded_file($imageTmp, "upload\images\\" . $image);   

                    //Check If User Exist in Database
                    $check = checkItem("Username", "users", $user);
                    if($check == 1){

                        $Msg = "<div class='alert alert-danger'>Sorry This User Is Exist</div>";
                        redirectHome($Msg, 'back');
                    }
                    else{
                        //Insert Userinfo Into Database
                        $stmt = $conn->prepare("INSERT INTO users (Username, Password, Email, FullName, RagStatus, Date, userImage) VALUES(:user, :pass, :email, :name, 1, now(), :image)");
                        $stmt->execute(array(
                            'user'  => $user, 
                            'pass'  => $hashPass,
                            'email' => $email, 
                            'name'  => $name,
                            "image" => $image 
                        ));

                        $Msg = "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Updated</div>';
                        redirectHome($Msg , 'back');
                    }
                }

            }
            else{
                echo "<div class='container'>";

                $Msg =  '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
                redirectHome($Msg);

                echo "</div>";
            }
            echo "</div>";
        }

        elseif ($do == 'Edit'){ //Edit Page 

            //Check If The Get Request Is Numeric & Get The Integer Value Of It
            $userid = isset($_GET['userId']) && is_numeric($_GET['userId']) ? intval($_GET['userId']) : 0; 
            
            //Select All Data From Database Depend on UserId
            $stmt = $conn->prepare("SELECT * FROM users WHERE UserID = ? LIMIT 1");
            $stmt->execute(array($userid));
            $row = $stmt->fetch();
            $count = $stmt->rowCount();

            //If There's Such Id Show the form
            if($count > 0){ ?>

                <h1 class='text-center'>Edit User</h1>

                <div class='container'>
                    <form action="?do=Update" method="POST" class="form-horizontal">
                        <input type="hidden" name="userid" value="<?php echo $userid ?>">
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10">
                                <input type="text" name="username" value="<?php echo $row['Username']?>" class="form-control" auto-complete="off" required>
                            </div>
                        </div> <!--username-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Password</label>
                            <div class="col-sm-10">
                                <input type="hidden" name="oldpassword" value="<?php echo $row['Password']?>">
                                <input type="password" name="newpassword" class="form-control" auto-complete="new-password" placeholder="Leave Blank If You Dont Want To Change">
                            </div>
                        </div> <!--password-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10 ">
                                <input type="email" name="email" value="<?php echo $row['Email']?>" class="form-control" required>
                            </div>
                        </div> <!--email-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Full Name</label>
                            <div class="col-sm-10">
                                <input type="text" name="full" value="<?php echo $row['FullName']?>" class="form-control" required>
                            </div>
                        </div> <!--fullname-->

                        <div class="form-group form-group-lg">
                            <div class="col-sm-offset-2 col-sm-10 mt-3">
                                <input type="submit" value="Save User" class="btn btn-primary btn-sm">
                            </div>
                        </div> <!--button-->
                    </form>
                </div>
            <?php 
            }
            //Else Show Error Message
            else{
                echo "<div class='container'>";

                $Msg =  '<div class="alert alert-danger">There\'s No Such ID</div>';
                redirectHome($Msg);

                echo "</div>";
            }
        }

        elseif($do == 'Update'){ //Update Page

            echo "<h1 class='text-center'>Update User</h1>";
            echo "<div class='container'>";

            if($_SERVER['REQUEST_METHOD'] == 'POST'){

                //Get Variable From The Form
                $id = $_POST['userid'];
                $user = $_POST['username'];
                $email = $_POST['email'];
                $name = $_POST['full'];

                //Check the password
                $pass = empty($_POST['newpassword']) ? $_POST['oldpassword'] : sha1($_POST['newpassword']);

                //Validate the form 

                $formErrors = array();

                if(strlen($user) < 4){
                    $formErrors[] = 'Username Cant Be Less Than <strong>4 Characters</strong>';
                }

                if(strlen($user) > 20){
                    $formErrors[] = 'Username Cant Be More Than <strong>20 Characters</strong>';
                }

                if(empty($user)){
                    $formErrors[] = 'Username Cant Be <strong>Empty</strong>';
                }

                if(empty($name)){
                    $formErrors[] = 'Name Cant Be <strong>Empty</strong>';
                }

                if(empty($email)){
                    $formErrors[] = 'Email Cant Be <strong>Empty</strong>';
                }

                foreach($formErrors as $error){
                    echo '<div class="alert alert-danger">' . $error . '</div>';
                }

                //Check If There's No Error Proceed The Update Operation
                if(empty($formErrors)){

                    $stmt2 = $conn->prepare("SELECT * FROM users WHERE Username = ? AND UserID != ?");
                    $stmt2->execute(array( $user, $id));
                    $count = $stmt2->rowCount();

                    if($count == 1){
                        $Msg= '<div class="alert alert-danger">Sorry This User Is Exist</div>';
                        redirectHome($Msg , 'back');
                    }
                    else{
                        //Update the database with this info
                        $stmt = $conn->prepare("UPDATE users SET Username = ?, Email = ?, FullName = ?, Password = ? WHERE UserID = ?");
                        $stmt->execute(array($user, $email, $name, $pass, $id));

                        $Msg =  "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Updated</div>';
                        redirectHome($Msg , 'back');
                    }

                }

            }
            else{
                $Msg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
                redirectHome($Msg);
            }
            echo "</div>";

        }

        elseif($do == 'Delete'){ //Delete User Page

            echo "<h1 class='text-center'>Delete User</h1>";
            echo "<div class='container'>";

                //Check If The Get Request Is Numeric & Get The Integer Value Of It
                $userid = isset($_GET['userId']) && is_numeric($_GET['userId']) ? intval($_GET['userId']) : 0; 
                
                //Select All Data From Database Depend on UserId
                $check = checkItem('userId', 'users', $userid);

                //If There's Such Id Show the form
                if($check > 0){ 
                    
                    $stmt = $conn->prepare("DELETE FROM users WHERE UserID = :user ");
                    $stmt->bindParam(":user", $userid);
                    $stmt->execute();

                    $Msg = "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Deleted </div>';
                    redirectHome($Msg, 'back');
                } 
                else{
                    $Msg = "<div class='alert alert-danger'>This Id is Not Exist</div>";
                    redirectHome($Msg);
                } 
            echo "</div>";  

        }

        elseif($do == 'Activate'){
            //Activate User Page

            echo "<h1 class='text-center'>Activate User</h1>";
            echo "<div class='container'>";

                //Check If The Get Request Is Numeric & Get The Integer Value Of It
                $userid = isset($_GET['userId']) && is_numeric($_GET['userId']) ? intval($_GET['userId']) : 0; 
                
                //Select All Data From Database Depend on UserId
                $check = checkItem('userId', 'users', $userid);

                //If There's Such Id Show the form
                if($check > 0){ 
                    
                    $stmt = $conn->prepare("UPDATE users SET RagStatus = 1 WHERE UserID = ? ");
                    $stmt->execute(array($userid));

                    $Msg = "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Activated </div>';
                    redirectHome($Msg);
                } 
                else{
                    $Msg = "<div class='alert alert-danger'>This Id is Not Exist</div>";
                    redirectHome($Msg);
                } 
            echo "</div>";  
        }

        include $tpl . 'footer.php';
    }
    else{
        
        header('Location: index.php');
        exit();
    }