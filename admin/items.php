<?php

    /*
    ================================================
    == Manage Items Page
    == You Can Add | Edit | Delete Categories From Here
    ================================================
    */

    session_start();
    $pageTitle = 'Items';

    if(isset($_SESSION['username'])){

        include 'init.php';

        $do = isset($_GET['do']) ?  $_GET['do'] : 'Manage';

        //Start Manage Page
        if($do == 'Manage'){//Manage Users Page 
             
            $stmt = $conn->prepare("SELECT items.*, categories.Name AS category_name , users.Username
                                    FROM items
                                    INNER JOIN categories ON categories.ID = items.Cat_ID
                                    INNER JOIN users ON users.UserID = items.User_ID
                                    ORDER BY Item_ID DESC");
            $stmt->execute();
            $items = $stmt->fetchAll();

            if(!empty($items)){
            ?>
                
            <h1 class='text-center'>Manage Items</h1>
            <div class='container'>
                <div class="table-responsive">
                    <table class="main-table text-center table table-bordered table-striped">
                        <tr>
                            <td>#ID</td>
                            <td>Name</td>
                            <td>Description</td>
                            <td>Price</td>
                            <td>Adding Date</td>
                            <td>Category Name</td>
                            <td>Username</td>
                            <td>Control</td>
                        </tr>

                        <?php
                            foreach($items as $item){
                                echo "<tr>";
                                    echo "<td>". $item['Item_ID'] ."</td>";
                                    echo "<td>". $item['Name'] ."</td>";
                                    echo "<td>". $item['Description'] ."</td>";
                                    echo "<td>". $item['Price'] ."</td>";
                                    echo "<td>". $item['Add_Date']."</td>";
                                    echo "<td>". $item['category_name']."</td>";
                                    echo "<td>". $item['Username']."</td>";
                                    echo "<td>
                                        <a href='items.php?do=Edit&itemId=". $item['Item_ID']."' class='btn btn-success'><i class='fa fa-edit'></i>Edit</a>
                                        <a href='items.php?do=Delete&itemId=". $item['Item_ID']."' class='btn btn-danger confirm'><i class='fa fa-close'></i>Delete</a> ";
                                        if($item['Approve'] == 0){

                                            echo "<a href='items.php?do=Approve&itemId=". $item['Item_ID']."' class='btn btn-info text-white'><i class='fa fa-check'></i>Approve</a>";
                                        }

                                    echo "</td>";
                                echo "</tr>";
                            }
                        ?>
                        
                    </table>
                </div>
                <a href="items.php?do=Add" class="btn btn-sm btn-primary" style="padding: 3px 10px"><i class="fa fa-plus-circle"></i> New Item</a>
            </div>
            <?php
            }
            else{
                echo '<div class="container">';
                    echo '<div class="nice-message">There\'s No Items To Show</div>'; 
                    echo '<a href="items.php?do=Add" class="btn btn-sm btn-primary" style="padding: 3px 10px"><i class="fa fa-plus-circle"></i> New Item</a>';
                echo '</div>';
            } 
            ?>
        <?php 
        }

        elseif($do == 'Add'){ ?>

            <!--Add Categories Page-->
            <h1 class='text-center'>Add New Item</h1>
            <div class='container'>
                <form action="?do=Insert" method="POST" class="form-horizontal fw-semibold">
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-10">
                            <input 
                            type="text" 
                            name="name" 
                            class="form-control"
                            required 
                            placeholder="Name of The Item">
                        </div>
                    </div> <!--name-->
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Description</label>
                        <div class="col-sm-10">
                            <input 
                            type="text" 
                            name="description" 
                            class="form-control"
                            required 
                            placeholder="Description of The Item">
                        </div>
                    </div> <!--Description-->
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Price</label>
                        <div class="col-sm-10">
                            <input 
                            type="text" 
                            name="price" 
                            class="form-control" 
                            required
                            placeholder="Price of The Item">
                        </div>
                    </div> <!--Price-->
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Country</label>
                        <div class="col-sm-10">
                            <input 
                            type="text" 
                            name="country" 
                            class="form-control"
                            required  
                            placeholder="Country of Made">
                        </div>
                    </div> <!--Country-->
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Status</label>
                        <div class="col-sm-10">
                            <select name="status">
                                <option value="0">.....</option>
                                <option value="1">New</option>
                                <option value="2">Like New</option>
                                <option value="3">Used</option>
                                <option value="3">Very Old</option>
                            </select>
                        </div>
                    </div> <!--Status-->
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">User</label>
                        <div class="col-sm-10">
                            <select name="user">
                                <option value="0">.....</option>
                                <?php 
                                    $allUsers = getAllFrom("*", "users", "", "", "UserID");
                                    foreach($allUsers as $user){
                                        echo "<option value='" . $user['UserID'] ."'>" . $user['Username'] . "</option>";
                                    }
                                ?>
                            </select>
                        </div>
                    </div> <!--Users-->
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Category</label>
                        <div class="col-sm-10">
                            <select name="category">
                                <option value="0">.....</option>
                                <?php 
                                    $allCategories = getAllFrom("*", "categories", "where parent = 0", "", "ID", "ASC");
                                    foreach($allCategories as $category){
                                        echo "<option value='" . $category['ID'] ."'>" . $category['Name'] . "</option>";
                                        $childCategories = getAllFrom("*", "categories", "where parent = {$category['ID']}", "", "ID", "ASC");
                                        foreach($childCategories as $child){
                                            echo "<option value='" . $child['ID'] ."'>---" . $child['Name'] . "</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    </div> <!--Categories-->
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Tags</label>
                        <div class="col-sm-10">
                            <input 
                            type="text" 
                            name="tags" 
                            class="form-control"  
                            placeholder="Separate Tags With Comma (,)">
                        </div>
                    </div> <!--Tags-->

                    <div class="form-group form-group-lg">
                        <div class="col-sm-offset-2 col-sm-10 mt-3">
                            <input type="submit" value="Add Item" class="btn btn-primary btn-sm">
                        </div>
                    </div> <!--button-->
                </form>
            </div>

        <?php 
   
        }

        elseif($do == 'Insert'){

            if($_SERVER['REQUEST_METHOD'] == 'POST'){

                echo "<h1 class='text-center'>Insert Item</h1>";
                echo "<div class='container'>";

                //Get Variable From The Form
                $name    = $_POST['name'];
                $desc    = $_POST['description'];
                $price   = $_POST['price'];
                $country = $_POST['country'];
                $status  = $_POST['status'];
                $user    = $_POST['user'];
                $cat     = $_POST['category'];
                $tags    = $_POST['tags'];

                //Validate the form 

                $formErrors = array();

                if(empty($name)){
                    $formErrors[] = 'Name Cant Be <strong>Empty</strong>';
                }
                if(empty($desc)){
                    $formErrors[] = 'Description Cant Be <strong>Empty</strong>';
                }
                if(empty($price)){
                    $formErrors[] = 'Price Cant Be <strong>Empty</strong>';
                }
                if(empty($country)){
                    $formErrors[] = 'Country Cant Be <strong>Empty</strong>';
                }
                if($status == 0){
                    $formErrors[] = 'You Must Be Choose The <strong>Status</strong>';
                }
                if($user == 0){
                    $formErrors[] = 'You Must Be Choose The <strong>User</strong>';
                }
                if($cat == 0){
                    $formErrors[] = 'You Must Be Choose The <strong>Category</strong>';
                }

                foreach($formErrors as $error){
                    echo '<div class="alert alert-danger">' . $error . '</div>';
                }

                //Check If There's No Error Proceed The Update Operation
                if(empty($formErrors)){

                    //Insert Iteminfo Into Database
                    $stmt = $conn->prepare("INSERT INTO items (Name, Description, Price, Country_Made, Status, Add_Date, Cat_ID, User_ID, tags) 
                            VALUES(:name, :desc, :price, :country, :status, now(), :cat, :user, :tags)");
                    $stmt->execute(array(
                        'name'    => $name, 
                        'desc'    => $desc,
                        'price'   => $price, 
                        'country' => $country,
                        'status'  => $status,
                        'cat'     => $cat,
                        'user'    => $user,
                        'tags'    => $tags
                    ));

                    $Msg = "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Updated</div>';
                    redirectHome($Msg , 'back');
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

            //Check If The Get Request Item_Id Is Numeric & Get The Integer Value Of It
            $itemid = isset($_GET['itemId']) && is_numeric($_GET['itemId']) ? intval($_GET['itemId']) : 0; 
            
            //Select All Data From Database Depend on UserId
            $stmt = $conn->prepare("SELECT * FROM items WHERE Item_ID = ? LIMIT 1");
            $stmt->execute(array($itemid));
            $item = $stmt->fetch();
            $count = $stmt->rowCount();

            //If There's Such Id Show the form
            if($count > 0){ ?>

                <h1 class='text-center'>Edit Item</h1>
                <div class='container'>
                    <form action="?do=Update" method="POST" class="form-horizontal">
                        <input type="hidden" name="itemid" value="<?php echo $itemid ?>">
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                <input 
                                type="text" 
                                name="name"
                                value="<?php echo $item['Name']?>" 
                                class="form-control"
                                required 
                                placeholder="Name of The Item">
                            </div>
                        </div> <!--name-->
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Description</label>
                            <div class="col-sm-10">
                                <input 
                                type="text" 
                                name="description" 
                                value="<?php echo $item['Description']?>"
                                class="form-control"
                                required 
                                placeholder="Description of The Item">
                            </div>
                        </div> <!--Description-->
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Price</label>
                            <div class="col-sm-10">
                                <input 
                                type="text" 
                                name="price" 
                                value="<?php echo $item['Price']?>"
                                class="form-control" 
                                required
                                placeholder="Price of The Item">
                            </div>
                        </div> <!--Price-->
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Country</label>
                            <div class="col-sm-10">
                                <input 
                                type="text" 
                                name="country" 
                                value="<?php echo $item['Country_Made']?>"
                                class="form-control"
                                required  
                                placeholder="Country of Made">
                            </div>
                        </div> <!--Country-->
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select name="status">
                                    <option value="0">.....</option>
                                    <option value="1" <?php if($item['Status'] == 1) {echo 'selected';} ?> >New</option>
                                    <option value="2" <?php if($item['Status'] == 2) {echo 'selected';} ?> >Like New</option>
                                    <option value="3" <?php if($item['Status'] == 3) {echo 'selected';} ?> >Used</option>
                                    <option value="4" <?php if($item['Status'] == 4) {echo 'selected';} ?> >Very Old</option>
                                </select>
                            </div>
                        </div> <!--Status-->
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">User</label>
                            <div class="col-sm-10">
                                <select name="user">
                                    <option value="0">.....</option>
                                    <?php 
                                        $allUsers = getAllFrom("*", "users", "", "", "UserID");
                                        foreach($allUsers as $user){
                                            echo "<option value='". $user['UserID'] ."' "; 
                                            if($item['User_ID'] == $user['UserID']) {echo 'selected';} 
                                            echo" >" . $user['Username'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div> <!--Users-->
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Category</label>
                            <div class="col-sm-10">
                                <select name="category">
                                    <option value="0">.....</option>
                                    <?php 
                                        $allCategories = getAllFrom("*", "categories", "where parent = 0", "", "ID", "ASC");
                                        foreach($allCategories as $category){
                                            echo "<option value='" . $category['ID'] ."' "; 
                                            if( $item['Cat_ID'] == $category['ID'] ) {echo 'selected';} 
                                            echo ">". $category['Name'] . "</option>";

                                            $childCategories = getAllFrom("*", "categories", "where parent = {$category['ID']}", "", "ID", "ASC");
                                            foreach($childCategories as $child){
                                                echo "<option value='" . $child['ID'] ."'>---" . $child['Name'] . "</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div> <!--Categories-->
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Tags</label>
                            <div class="col-sm-10">
                                <input 
                                type="text" 
                                name="tags" 
                                class="form-control"  
                                placeholder="Separate Tags With Comma (,)"
                                value="<?php echo $item['tags'] ?>">
                            </div>
                        </div> <!--Tags-->
                        <div class="form-group form-group-lg">
                            <div class="col-sm-offset-2 col-sm-10 mt-3">
                                <input type="submit" value="Save Item" class="btn btn-primary btn-sm">
                            </div>
                        </div> <!--button-->
                    </form>
                    <?php                    
                    $stmt = $conn->prepare("SELECT 
                                        comments.*, users.Username AS User 
                                    FROM 
                                        comments
                                    INNER JOIN
                                        users ON users.UserID = comments.user_id 
                                    WHERE item_id = ?");
                    $stmt->execute(array($itemid));
                    $rows = $stmt->fetchAll();
                    if(!empty($rows)){
                    ?>
                    <h1 class='text-center'>Manage [<?php echo $item['Name']?>] Comments</h1>
                    <div class="table-responsive">
                        <table class="main-table text-center table table-bordered table-striped">
                            <tr>
                                <td>Comment</td>
                                <td>User Name</td>
                                <td>Added Date</td>
                                <td>Control</td>
                            </tr>

                            <?php
                                foreach($rows as $row){
                                    echo "<tr>";
                                        echo "<td>". $row['comment'] ."</td>";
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
                    <?php } ?>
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

            echo "<h1 class='text-center'>Update Item</h1>";
            echo "<div class='container'>";

            if($_SERVER['REQUEST_METHOD'] == 'POST'){

                //Get Variable From The Form
                $id = $_POST['itemid'];
                $name = $_POST['name'];
                $desc = $_POST['description'];
                $price = $_POST['price'];
                $country = $_POST['country'];
                $status = $_POST['status'];
                $user = $_POST['user'];
                $cat = $_POST['category'];
                $tags = $_POST['tags'];

                //Validate the form 

                $formErrors = array();

                if(empty($name)){
                    $formErrors[] = 'Name Cant Be <strong>Empty</strong>';
                }
                if(empty($desc)){
                    $formErrors[] = 'Description Cant Be <strong>Empty</strong>';
                }
                if(empty($price)){
                    $formErrors[] = 'Price Cant Be <strong>Empty</strong>';
                }
                if(empty($country)){
                    $formErrors[] = 'Country Cant Be <strong>Empty</strong>';
                }
                if($status == 0){
                    $formErrors[] = 'You Must Be Choose The <strong>Status</strong>';
                }
                if($user == 0){
                    $formErrors[] = 'You Must Be Choose The <strong>User</strong>';
                }
                if($cat == 0){
                    $formErrors[] = 'You Must Be Choose The <strong>Category</strong>';
                }

                foreach($formErrors as $error){
                    echo '<div class="alert alert-danger">' . $error . '</div>';
                }

                //Check If There's No Error Proceed The Update Operation
                if(empty($formErrors)){

                    //Update the database with this info
                    $stmt = $conn->prepare("UPDATE items SET Name = ?, Description = ?, Price = ?, Country_Made = ?, Status =?, Cat_ID =?, User_ID =?, tags=? WHERE Item_ID = ?");
                    $stmt->execute(array($name, $desc, $price, $country, $status, $cat, $user, $tags, $id));

                    $Msg =  "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Updated</div>';
                    redirectHome($Msg , 'back');
                }

            }
            else{
                $Msg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
                redirectHome($Msg);
            }
            echo "</div>";
        }

        elseif($do == 'Delete'){

            echo "<h1 class='text-center'>Delete Item</h1>";
            echo "<div class='container'>";

                //Check If The Get Request item_id Is Numeric & Get The Integer Value Of It
                $itemid = isset($_GET['itemId']) && is_numeric($_GET['itemId']) ? intval($_GET['itemId']) : 0; 
                
                //Select All Data From Database Depend on itemId
                $check = checkItem('Item_ID', 'items', $itemid);

                //If There's Such Id Show the form
                if($check > 0){ 
                    
                    $stmt = $conn->prepare("DELETE FROM items WHERE Item_ID = :id ");
                    $stmt->bindParam(":id", $itemid);
                    $stmt->execute();

                    $Msg = "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Deleted </div>';
                    redirectHome($Msg);
                } 
                else{
                    $Msg = "<div class='alert alert-danger'>This Id is Not Exist</div>";
                    redirectHome($Msg);
                } 
            echo "</div>"; 
        }

        elseif($do == 'Approve'){

            echo "<h1 class='text-center'>Approve Item</h1>";
            echo "<div class='container'>";

                //Check If The Get Request Is Numeric & Get The Integer Value Of It
                $itemid = isset($_GET['itemId']) && is_numeric($_GET['itemId']) ? intval($_GET['itemId']) : 0; 
                
                //Select All Data From Database Depend on UserId
                $check = checkItem('Item_Id', 'items', $itemid);

                //If There's Such Id Show the form
                if($check > 0){ 
                    
                    $stmt = $conn->prepare("UPDATE items SET Approve = 1 WHERE Item_ID = ? ");
                    $stmt->execute(array($itemid));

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