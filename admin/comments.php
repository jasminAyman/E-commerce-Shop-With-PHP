<?php

    /*
    ================================================
    == Manage Comments Page
    == You Can Edit | Delete | Approve Comments From Here
    ================================================
    */

    session_start();
    $pageTitle = 'Comments';

    if(isset($_SESSION['username'])){

        include 'init.php';

        $do = isset($_GET['do']) ?  $_GET['do'] : 'Manage';

        //Start Manage Page
        if($do == 'Manage'){//Manage Comments Page 

            $stmt = $conn->prepare("SELECT 
                                        comments.*, items.Name AS Item_Name, users.Username AS User 
                                    FROM 
                                        comments
                                    INNER JOIN
                                        items ON items.Item_ID = comments.item_id
                                    INNER JOIN
                                        users ON users.UserID = comments.user_id
                                    ORDER BY C_ID DESC");
            $stmt->execute();
            $rows = $stmt->fetchAll();

            if(!empty($rows)){
        ?>
            
            <h1 class='text-center'>Manage Comments</h1>
            <div class='container'>
                <div class="table-responsive">
                    <table class="main-table text-center table table-bordered table-striped">
                        <tr>
                            <td>ID</td>
                            <td>Comment</td>
                            <td>Item Name</td>
                            <td>User Name</td>
                            <td>Added Date</td>
                            <td>Control</td>
                        </tr>

                        <?php
                            foreach($rows as $row){
                                echo "<tr>";
                                    echo "<td>". $row['C_ID'] ."</td>";
                                    echo "<td>". $row['comment'] ."</td>";
                                    echo "<td>". $row['Item_Name'] ."</td>";
                                    echo "<td>". $row['User'] ."</td>";
                                    echo "<td>". $row['comment_date']."</td>";
                                    echo "<td>
                                        <a href='comments.php?do=Edit&commentId=". $row['C_ID']."' class='btn btn-success'><i class='fa fa-edit'></i>Edit</a>
                                        <a href='comments.php?do=Delete&commentId=". $row['C_ID']."' class='btn btn-danger confirm'><i class='fa fa-close'></i>Delete</a> ";

                                        if($row['status'] == 0){

                                            echo "<a href='comments.php?do=Approve&commentId=". $row['C_ID']."' class='btn btn-info text-white'><i class='fa fa-check'></i>Approve</a>";
                                        }

                                    echo "</td>";
                                echo "</tr>";
                            }
                        ?>
                       
                    </table>
                </div>
            </div>
            <?php
            }
            else{
                echo '<div class="container">';
                    echo '<div class="nice-message">There\'s No Comments To Show</div>';
                echo '</div>';
            } 
            ?>
        <?php    
        }

        elseif ($do == 'Edit'){ //Edit Page 

            //Check If The Get Request Is Numeric & Get The Integer Value Of It
            $com_id = isset($_GET['commentId']) && is_numeric($_GET['commentId']) ? intval($_GET['commentId']) : 0; 
            
            //Select All Data From Database Depend on UserId
            $stmt = $conn->prepare("SELECT * FROM comments WHERE C_ID = ?");
            $stmt->execute(array($com_id));
            $row = $stmt->fetch();
            $count = $stmt->rowCount();

            //If There's Such Id Show the form
            if($count > 0){ ?>

                <h1 class='text-center'>Edit Comment</h1>

                <div class='container'>
                    <form action="?do=Update" method="POST" class="form-horizontal">
                        <input type="hidden" name="comid" value="<?php echo $com_id ?>">
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Comment</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" name="comment"> <?php echo $row['comment']?> </textarea>
                            </div>
                        </div> <!--comment-->

                        
                        
                        <div class="form-group form-group-lg">
                            <div class="col-sm-offset-2 col-sm-10 mt-3">
                                <input type="submit" value="Save" class="btn btn-primary btn-lg">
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

            echo "<h1 class='text-center'>Update Comment</h1>";
            echo "<div class='container'>";

            if($_SERVER['REQUEST_METHOD'] == 'POST'){

                //Get Variable From The Form
                $com_id = $_POST['comid'];
                $comment = $_POST['comment'];

                //Update the database with this info
                $stmt = $conn->prepare("UPDATE comments SET comment = ? WHERE C_ID = ?");
                $stmt->execute(array($comment, $com_id));

                $Msg =  "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Updated</div>';
                redirectHome($Msg , 'back');

            }
            else{
                $Msg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
                redirectHome($Msg);
            }
            echo "</div>";

        }

        elseif($do == 'Delete'){ //Delete Comment Page

            echo "<h1 class='text-center'>Delete Comment</h1>";
            echo "<div class='container'>";

                //Check If The Get Request Is Numeric & Get The Integer Value Of It
                $com_id = isset($_GET['commentId']) && is_numeric($_GET['commentId']) ? intval($_GET['commentId']) : 0; 
                
                //Select All Data From Database Depend on UserId
                $check = checkItem('C_ID', 'comments', $com_id);

                //If There's Such Id Show the form
                if($check > 0){ 
                    
                    $stmt = $conn->prepare("DELETE FROM comments WHERE C_ID = :id ");
                    $stmt->bindParam(":id", $com_id);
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

        elseif($do == 'Approve'){
            //Activate Comment Page

            echo "<h1 class='text-center'>Approve Comment</h1>";
            echo "<div class='container'>";

                //Check If The Get Request Is Numeric & Get The Integer Value Of It
                $com_id = isset($_GET['commentId']) && is_numeric($_GET['commentId']) ? intval($_GET['commentId']) : 0; 
                
                //Select All Data From Database Depend on UserId
                $check = checkItem('C_ID', 'comments', $com_id);

                //If There's Such Id Show the form
                if($check > 0){ 
                    
                    $stmt = $conn->prepare("UPDATE comments SET status = 1 WHERE C_ID = ? ");
                    $stmt->execute(array($com_id));

                    $Msg = "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Approved </div>';
                    redirectHome($Msg, 'back');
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