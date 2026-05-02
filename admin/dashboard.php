<?php 
    session_start();
    $pageTitle = 'Dashboard';

    if(isset($_SESSION['username'])){

        include 'init.php';

        //Latest User
        $latestUserNumber = 5;
        $theLatestUsers = getLatest("*", "users", "UserID", $latestUserNumber);

        //Latest Items
        $latestItemNumber = 3;
        $theLatestItems = getLatest("*", "items", "Item_ID", $latestItemNumber);

        //Latest Items
        $latestCommentNumber = 4;

        ?>

        <div class='container home-stats text-center'>
            <h1>Dashboard</h1>
            <div class='row'>
                <div class='col-md-3'>
                    <div class='stat st-users'>
                       <i class="fa fa-users icon"></i>
                       <div class="info">
                            Total Users
                            <span><a href="users.php"><?php echo countItems('UserID', 'users')?></a></span>
                       </div>
                    </div>
                </div>
                <div class='col-md-3'>
                    <div class='stat st-pending'>
                        <i class="fa fa-user-plus icon"></i>
                        <div class="info">
                            Pending Users
                            <span><a href="users.php?do=Manage&page=Pending">
                                <?php echo checkItem('RagStatus', 'users', 0)?>
                            </a></span>
                        </div>
                    </div>
                </div>
                <div class='col-md-3'>
                    <div class='stat st-items'>
                        <i class="fa fa-tag icon"></i>
                        <div class="info">
                            Total Items
                            <span><a href="items.php"><?php echo countItems('Item_ID', 'items')?></a></span>
                        </div>
                    </div>
                </div>
                <div class='col-md-3'>
                    <div class='stat st-comments'>
                        <i class="fa fa-comments icon"></i>
                        <div class="info">
                            Total Comments
                            <span><a href="comments.php"><?php echo countItems('C_ID', 'comments')?></a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class='container latest'>
            <div class='row'>
                <div class='col-sm-6'>
                    <div class='card'>
                        <div class='card-header fw-semibold'>
                            <i class='fa fa-users'></i> Latest <?php echo $latestUserNumber?> Registerd Users
                            <span class="toggle-info fa-pull-right">
                                <i class="fa fa-plus fa-lg"></i>
                            </span>
                        </div>
                        <div class='card-body'>
                            <ul class="list-unstyled latest-users">
                                <?php
                                if(!empty($theLatestUsers)){
                                    foreach($theLatestUsers as $user){
                                        echo '<li>';
                                        echo $user['Username'];
                                        echo '<a href="users.php?do=Edit&userId='. $user['UserID'].'" >';
                                            echo '<span class="btn btn-success fa-pull-right">';
                                                echo '<i class="fa fa-edit"></i>Edit';
                                                if($user['RagStatus'] == 0){
                                                    echo "<a href='users.php?do=Activate&userId=". $user['UserID']."' class='btn btn-info fa-pull-right text-white'><i class='fa fa-close'></i>Activate</a>";
                                                }
                                            echo '</span>';
                                        echo '</a>';
                                        echo '</li>';
                                    }
                                }
                                else{
                                    echo "There\'s No Users To Show";
                                }    
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class='col-sm-6'>
                    <div class='card'>
                        <div class='card-header fw-semibold'>
                            <i class='fa fa-tag'></i> Latest <?php echo $latestItemNumber?> Items
                            <span class="toggle-info fa-pull-right">
                                <i class="fa fa-plus fa-lg"></i>
                            </span>
                        </div>
                        <div class='card-body'>
                            <ul class="list-unstyled latest-users">
                                <?php
                                if(!empty($theLatestItems)){
                                    foreach($theLatestItems as $item){
                                        echo '<li>';
                                        echo $item['Name'];
                                        echo '<a href="items.php?do=Edit&itemId='. $item['Item_ID'].'" >';
                                            echo '<span class="btn btn-success fa-pull-right">';
                                                echo '<i class="fa fa-edit"></i>Edit';
                                                if($item['Approve'] == 0){
                                                    echo "<a href='items.php?do=Approve&itemId=". $item['Item_ID']."' class='btn btn-info fa-pull-right text-white'><i class='fa fa-check'></i>Approve</a>";
                                                }
                                            echo '</span>';
                                        echo '</a>';
                                        echo '</li>';
                                    }
                                } 
                                else{
                                    echo "There\'s No Items To Show";
                                }   
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Latest Comments -->
            <div class='row'>
                <div class='col-sm-6 mt-4'>
                    <div class='card'>
                        <div class='card-header fw-semibold'>
                            <i class='fa fa-comments'></i> Latest <?php echo $latestCommentNumber?> Comments
                            <span class="toggle-info fa-pull-right">
                                <i class="fa fa-plus fa-lg"></i>
                            </span>
                        </div>
                        <div class='card-body'>
                            <?php
                            $stmt = $conn->prepare("SELECT 
                                        comments.*, users.Username AS User 
                                    FROM 
                                        comments
                                    INNER JOIN
                                        users ON users.UserID = comments.user_id 
                                    ORDER BY C_ID DESC    
                                    LIMIT $latestCommentNumber");
                            $stmt->execute();
                            $comments = $stmt->fetchAll();

                            if(!empty($comments)){
                                foreach($comments as $comment){
                                    echo "<div class='comment-box'>";
                                        echo '<span class="user-name"> 
                                            <a href="users.php?do=Edit&userId='.$comment['user_id'].'"> '. $comment['User'] .' </a>
                                        </span>';
                                        echo "<p class='user-comment'>" . $comment['comment'] . "</p>";
                                    echo "</div>";
                                }
                            } 
                            else{
                                echo "There\'s No Comments To Show";
                            }   
                            ?>
                        </div>
                    </div>
                </div>
            </div>                             
        </div>

        <?php
        include $tpl . 'footer.php';
    }
    else{
        
        header('Location: index.php');
        exit();
    }