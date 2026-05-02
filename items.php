<?php 
    session_start();
    $pageTitle = 'Show Items';
    include 'init.php';

    //Check If The Get Request Item_Id Is Numeric & Get The Integer Value Of It
    $itemid = isset($_GET['itemId']) && is_numeric($_GET['itemId']) ? intval($_GET['itemId']) : 0; 

    //Select All Data From Database Depend on UserId
    $stmt = $conn->prepare("SELECT 
                                items.*,
                                categories.Name AS category_name,
                                users.Username 
                            FROM 
                                items 
                            INNER JOIN
                                categories
                            ON
                                categories.ID = items.Cat_ID
                            INNER JOIN
                                users
                            ON
                                users.UserID = items.User_ID                
                            WHERE 
                                Item_ID = ?
                            AND
                                Approve = 1 ");
    $stmt->execute(array($itemid));
    $count = $stmt->rowCount();

    if($count > 0){
    $item = $stmt->fetch();
?>

    <h1 class="text-center"><?php echo $item['Name'] ?></h1>
    <div class='container'>
        <div class='row'>
            <div class='col-md-3'>
                <img class='image-resposive' src='me.png' alt=''>
            </div>
            <div class='col-md-9 item-info'>
                <h2><?php echo $item['Name'] ?></h2>
                <p><?php echo $item['Description'] ?></p>
                <ul class='list-unstyled'>
                    <li>
                        <i class='fa fa-calendar fa-fw'></i>
                        <span>Added Date</span> : <?php echo $item['Add_Date'] ?>
                    </li>
                    <li>
                        <i class='fa fa-money-bill fa-fw'></i>
                        <span>Price</span> : <?php echo $item['Price'] ?>
                    </li>
                    <li>
                        <i class='fa fa-building fa-fw'></i>
                        <span>Made In</span> : <?php echo $item['Country_Made'] ?>
                    </li>
                    <li>
                        <i class='fa fa-tags fa-fw'></i>
                        <span>Category</span> : <a href="categories.php?pageid=<?php echo $item['Cat_ID']; ?>"><?php echo $item['category_name'] ?></a>
                    </li>
                    <li>
                        <i class='fa fa-user fa-fw'></i>
                        <span>Added By</span> : <a href="#"><?php echo $item['Username'] ?></a>
                    </li>
                    <li class="tags-items">
                        <i class='fa fa-user fa-fw'></i>
                        <span>Tags</span> :
                        <?php
                            $allTags = explode(",", $item['tags']);
                            foreach($allTags as $tag){
                                $lowertag = strtolower($tag);
                                if(!empty($lowertag)){
                                    echo  "<a href='tags.php?name={$lowertag}'>" . $tag . '</a>';
                                }
                            }
                        ?>
                    </li>
                </ul>
            </div>
        </div>
        <hr>
        <!-- Start Add Comment Section -->
        <?php if(isset($_SESSION['user'])){ ?>
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="add-comment">
                    <h3>Add Your Comment</h3>
                    <form action="<?php echo $_SERVER['PHP_SELF']. '?itemId=' . $item['Item_ID'] ?>" method="POST">
                        <textarea name="comment" required></textarea>
                        <input class="btn btn-primary" type="submit" Value="Add Comment">
                    </form>
                    <?php

                        if($_SERVER['REQUEST_METHOD'] == 'POST'){
                            $comment = preg_replace('/[^a-zA-Zء-ي\s]/u', '', $_POST['comment']);
                            $userid = $item['User_ID'];
                            $itemid = $item['Item_ID'];

                            if(!empty($comment)){

                                $stmt = $conn->prepare("INSERT INTO comments(comment, status, comment_date,  item_id, user_id) VALUES(:comment, 0, NOW(), :itemid, :userid)");
                                $stmt->execute(array(
                                    'comment' => $comment,
                                    'itemid' => $itemid,
                                    'userid' => $userid
                                ));

                                if($stmt){
                                    echo '<div class="alert alert-success">Comment Added</div>';
                                }

                            }
                            else{
                                echo '<div class="alert alert-danger mt-2">You Must Add Comment</div>';
                            }
                        }
                    
                    ?>
                </div>
            </div>
        </div>
        <?php } else{
            echo "<a href='login.php'>Login</a> or <a href='login.php'>Register</a> To Add Comment";
        }
        ?>
        <!-- End Add Comment Section -->
        <hr>
        <?php
                
            $stmt = $conn->prepare("SELECT 
                                        comments.*, users.Username AS User
                                    FROM
                                        comments
                                    INNER JOIN
                                        users
                                    ON
                                        users.UserID = comments.user_ID
                                    WHERE
                                        item_id = ?  
                                    AND
                                        status = 1      
                                    ORDER BY
                                        c_id DESC");
            $stmt->execute(array($item['Item_ID']));
            $comments = $stmt->fetchAll();
        ?>
        <?php
            foreach($comments as $comment){ ?>
                <div class='comment-box'>
                    <div class="row">
                        <div class="col-md-2 text-center">
                            <img class='image-resposive img-thumbnail rounded-circle' src='me.png' alt=''>
                            <?php echo $comment['User']?>
                        </div>
                        <div class="col-md-10">
                            <p class='lead'><?php echo $comment['comment'] ?></p>
                        </div>
                    </div>
                </div>
                <hr>
            <?php } ?>
    </div>

<?php
    }
    else{
        echo '<div class="container">';
            echo '<div class="alert alert-danger">There\'s No Such ID Or This Item is Waiting Approval</div>';
        echo '</div>';
    }
    include $tpl . 'footer.php'; 
?>