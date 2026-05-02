<?php

    /*
    ================================================
    == Manage Categories Page
    == You Can Add | Edit | Delete Categories From Here
    ================================================
    */

    session_start();
    $pageTitle = 'Categories';

    if(isset($_SESSION['username'])){

        include 'init.php';

        $do = isset($_GET['do']) ?  $_GET['do'] : 'Manage';

        //Start Manage Page
        if($do == 'Manage'){//Manage Users Page 

            $sort = 'ASC';
            $sort_array = array('ASC', 'DESC');

            if(isset($_GET['sort']) && in_array($_GET['sort'], $sort_array)){
                $sort = $_GET['sort'];
            }
            
            $stmt2 = $conn->prepare("SELECT * FROM categories WHERE parent = 0 ORDER BY Ordering $sort");
            $stmt2->execute();
            $cats = $stmt2->fetchAll();
            ?>

            <h1 class="text-center">Manage Categories</h1>
            <div class="container categories">
                <div class="card">
                    <div class="card-header">
                        <i class='fa fa-edit'></i>Manage Categories
                        <div class="option fa-pull-right">
                            <i class='fa fa-sort'></i>Ordering: [
                            <a class="<?php if($sort == 'ASC') {echo 'active';} ?>" href="?sort=ASC">Asc</a> |
                            <a class="<?php if($sort == 'DESC') {echo 'active';} ?>" href="?sort=DESC">Desc</a> ]
                            <i class='fa fa-eye'></i>View: [
                            <span class="active" data-view="full">Full</span> |
                            <span data-view="classic">Classic</span> ]
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        foreach($cats as $cat){
                            echo "<div class='cat'>";
                                echo "<div class='hidden-buttons'>";
                                    echo "<a href='categories.php?do=Edit&catId=".$cat['ID']."' class='btn btn-primary btn-sm'><i class='fa fa-edit'></i>Edit</a>";
                                    echo "<a href='categories.php?do=Delete&catId=".$cat['ID']."' onclick='return confirm('Are you sure you want to delete this item?');' class='confirm btn btn-danger btn-sm'><i class='fa fa-close'></i>Delete</a>";
                                echo "</div>";
                                echo '<h3>' . $cat['Name'] . '</h3>';
                                echo "<div class='full-view'>";
                                    echo "<p>"; if($cat['Description'] == '')  { echo 'This Category has no description'; } else {echo $cat['Description'];}   echo "</p>";
                                    if($cat['Visibility'] == 1) { echo '<span class="visibility"><i class="fa fa-eye"></i>Hidden</span>';} 
                                    if($cat['Allow_Comment'] == 1) { echo '<span class="commenting"><i class="fa fa-close"></i>Comment Disabled</span>';} 
                                    if($cat['Allow_Ads'] == 1) { echo '<span class="advertises"><i class="fa fa-close"></i>Ads Disabled</span>';} 
                                echo "</div>";

                                //Child categories

                                $childCats = getAllFrom("*", "categories", "where parent = {$cat['ID']}", "", "ID", "ASC");
                                if(!empty($childCats)){
                                    echo "<h4 class='child-head'>Child Categories</h4>";
                                    echo "<ul class='list-unstyled child-cats'>";
                                    foreach($childCats as $child){
                                        echo "<li class='child-link'>
                                            <a href='categories.php?do=Edit&catId=".$child['ID']."'>" .$child['Name']. "</a>
                                            <a href='categories.php?do=Delete&catId=".$child['ID']."' onclick='return confirm('Are you sure you want to delete this item?');' class='show-delete confirm'>Delete</a>
                                        </li>";
                                    }
                                    echo "</ul>";
                                }

                            echo "</div>";
                            echo "<hr>";
                        }
                        ?>
                    </div>
                </div>
                <a href="categories.php?do=Add" class="btn btn-primary mt-2 mb-3"><i class="fa fa-plus-circle"></i> Add New Category</a>
            </div>

        <?php
        }

        elseif($do == 'Add'){ ?>
            
            <!--Add Categories Page-->
            <h1 class='text-center'>Add New Category</h1>
            <div class='container'>
                <form action="?do=Insert" method="POST" class="form-horizontal fw-semibold">
                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" auto-complete="off" required placeholder="Name Of Category">
                        </div>
                    </div> <!--name-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Description</label>
                        <div class="col-sm-10 ">
                            <input type="text" name="description" class="form-control" placeholder="Describe The Category">
                        </div>
                    </div> <!--description-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Ordering</label>
                        <div class="col-sm-10 ">
                            <input type="text" name="ordering" class="form-control" placeholder="Number To Arrange The Categories">
                        </div>
                    </div> <!--ordering-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Parent?</label>
                        <div class="col-sm-10 ">
                            <select name="parent">
                                <option value="0">None</option>
                                <?php
                                    $allcats = getAllFrom("*", "categories", "WHERE parent = 0", "", "ID","ASC");
                                    foreach($allcats as $cat){
                                        echo "<option value=" .$cat['ID']. ">" .$cat['Name']. "</option>";
                                    }
                                ?>
                            </select>
                        </div>
                    </div> <!--parent-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Visible</label>
                        <div class="col-sm-10">
                            <div>
                                <input id="vis-yes" type="radio" name="visibility" value="0" checked>
                                <label for="vis-yes">Yes</label>
                            </div>
                            <div>
                                <input id="vis-no" type="radio" name="visibility" value="1">
                                <label for="vis-no">No</label>
                            </div>
                        </div>
                    </div> <!--Visibility-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Allow Commenting</label>
                        <div class="col-sm-10">
                            <div>
                                <input id="com-yes" type="radio" name="commenting" value="0" checked>
                                <label for="com-yes">Yes</label>
                            </div>
                            <div>
                                <input id="com-no" type="radio" name="commenting" value="1">
                                <label for="com-no">No</label>
                            </div>
                        </div>
                    </div> <!--Allow Commenting-->

                    <div class="form-group form-group-lg">
                        <label class="col-sm-2 col-form-label">Allow Ads</label>
                        <div class="col-sm-10">
                            <div>
                                <input id="ads-yes" type="radio" name="ads" value="0" checked>
                                <label for="ads-yes">Yes</label>
                            </div>
                            <div>
                                <input id="ads-no" type="radio" name="ads" value="1">
                                <label for="ads-no">No</label>
                            </div>
                        </div>
                    </div> <!--Allow Ads-->

                    <div class="form-group form-group-lg">
                        <div class="col-sm-offset-2 col-sm-10 mt-3">
                            <input type="submit" value="Add Category" class="btn btn-primary btn-sm">
                        </div>
                    </div> <!--button-->
                </form>
            </div>

        <?php    
        }

        elseif($do == 'Insert'){
            
            if($_SERVER['REQUEST_METHOD'] == 'POST'){

                echo "<h1 class='text-center'>Insert Category</h1>";
                echo "<div class='container'>";

                //Get Variable From The Form
                $name = $_POST['name'];
                $desc = $_POST['description'];
                $parent = $_POST['parent'];
                $order = $_POST['ordering'];
                $visible = $_POST['visibility'];
                $comment = $_POST['commenting'];
                $ads = $_POST['ads'];

                //Check If Category Exist in Database
                $check = checkItem("Name", "categories", $name);
                if($check == 1){

                    $Msg = "<div class='alert alert-danger'>Sorry This Category Is Exist</div>";
                    redirectHome($Msg, 'back');
                }
                else{
                    //Insert Userinfo Into Database
                    $stmt = $conn->prepare("INSERT INTO categories (Name, Description, parent, Ordering, Visibility, Allow_Comment, Allow_Ads) VALUES(:name, :desc, :parent, :order, :visible, :comment, :ads)");
                    $stmt->execute(array(
                        'name'    => $name,
                        'desc'    => $desc, 
                        'parent'  => $parent, 
                        'order'   => $order,
                        'visible' => $visible, 
                        'comment' => $comment, 
                        'ads'     => $ads, 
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

             //Check If The Get Request CatID Is Numeric & Get The Integer Value Of It
            $catid = isset($_GET['catId']) && is_numeric($_GET['catId']) ? intval($_GET['catId']) : 0; 
            
            //Select All Data From Database Depend on catId
            $stmt = $conn->prepare("SELECT * FROM categories WHERE ID = ? LIMIT 1");
            $stmt->execute(array($catid));
            $cat = $stmt->fetch();
            $count = $stmt->rowCount();

            //If There's Such Id Show the form
            if($count > 0){ ?>

                <!--Edit Categories Page-->
                <h1 class='text-center'>Edit Category</h1>
                <div class='container'>
                    <form action="?do=Update" method="POST" class="form-horizontal fw-semibold">
                        <input type="hidden" name="catid" value="<?php echo $catid ?>">
                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                <input type="text" name="name" value="<?php echo $cat['Name']?>" class="form-control" auto-complete="off" required placeholder="Name Of Category">
                            </div>
                        </div> <!--name-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Description</label>
                            <div class="col-sm-10 ">
                                <input type="text" name="description" value="<?php echo $cat['Description']?>" class="form-control" placeholder="Describe The Category">
                            </div>
                        </div> <!--description-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Ordering</label>
                            <div class="col-sm-10 ">
                                <input type="text" name="ordering" value="<?php echo $cat['Ordering']?>" class="form-control" placeholder="Number To Arrange The Categories">
                            </div>
                        </div> <!--ordering-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Parent?</label>
                            <div class="col-sm-10 ">
                                <select name="parent">
                                    <option value="0">None</option>
                                    <?php
                                        $allcats = getAllFrom("*", "categories", "WHERE parent = 0", "", "ID","ASC");
                                        foreach($allcats as $c){
                                            echo " <option value=".$c['ID']." ";
                                            if($cat['parent'] == $c['ID']) { echo 'selected'; }
                                            echo ">" .$c['Name']. "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div> <!--parent-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Visible</label>
                            <div class="col-sm-10">
                                <div>
                                    <input id="vis-yes" type="radio" name="visibility" value="0" <?php if($cat['Visibility'] == 0) {echo 'checked';} ?> >
                                    <label for="vis-yes">Yes</label>
                                </div>
                                <div>
                                    <input id="vis-no" type="radio" name="visibility" value="1" <?php if($cat['Visibility'] == 1) {echo 'checked';} ?> >
                                    <label for="vis-no">No</label>
                                </div>
                            </div>
                        </div> <!--Visibility-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Allow Commenting</label>
                            <div class="col-sm-10">
                                <div>
                                    <input id="com-yes" type="radio" name="commenting" value="0" <?php if($cat['Allow_Comment'] == 0) {echo 'checked';} ?> >
                                    <label for="com-yes">Yes</label>
                                </div>
                                <div>
                                    <input id="com-no" type="radio" name="commenting" value="1" <?php if($cat['Allow_Comment'] == 1) {echo 'checked';} ?> >
                                    <label for="com-no">No</label>
                                </div>
                            </div>
                        </div> <!--Allow Commenting-->

                        <div class="form-group form-group-lg">
                            <label class="col-sm-2 col-form-label">Allow Ads</label>
                            <div class="col-sm-10">
                                <div>
                                    <input id="ads-yes" type="radio" name="ads" value="0" <?php if($cat['Allow_Ads'] == 0) {echo 'checked';}?> >
                                    <label for="ads-yes">Yes</label>
                                </div>
                                <div>
                                    <input id="ads-no" type="radio" name="ads" value="1" <?php if($cat['Allow_Ads'] == 1) {echo 'checked';}?> >
                                    <label for="ads-no">No</label>
                                </div>
                            </div>
                        </div> <!--Allow Ads-->

                        <div class="form-group form-group-lg">
                            <div class="col-sm-offset-2 col-sm-10 mt-3">
                                <input type="submit" value="Save Category" class="btn btn-primary btn-sm">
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

            echo "<h1 class='text-center'>Update Category</h1>";
            echo "<div class='container'>";

            if($_SERVER['REQUEST_METHOD'] == 'POST'){

                //Get Variable From The Form
                $id = $_POST['catid'];
                $name = $_POST['name'];
                $desc = $_POST['description'];
                $order = $_POST['ordering'];
                $parent = $_POST['parent'];
                $visible = $_POST['visibility'];
                $comment = $_POST['commenting'];
                $ads = $_POST['ads'];

                //Update the database with this info
                $stmt = $conn->prepare("UPDATE categories SET Name = ?, Description = ?, Ordering = ?, parent = ?, Visibility = ?, Allow_Comment =?, Allow_Ads =? WHERE ID = ?");
                $stmt->execute(array($name, $desc, $order, $parent, $visible, $comment, $ads, $id));

                $Msg =  "<div class='alert alert-success'>" . $stmt->rowCount() . ' Record Updated</div>';
                redirectHome($Msg , 'back');
                

            }
            else{
                $Msg = '<div class="alert alert-danger">Sorry You Cant Browse This Page Directly</div>';
                redirectHome($Msg);
            }
            echo "</div>";


        }

        elseif($do == 'Delete'){ //Delete Category Page

            echo "<h1 class='text-center'>Delete Category</h1>";
            echo "<div class='container'>";

            //Check If The Get Request CatId Is Numeric & Get The Integer Value Of It
            $catid = isset($_GET['catId']) && is_numeric($_GET['catId']) ? intval($_GET['catId']) : 0; 
            
            //Select All Data From Database Depend on UserId
            $check = checkItem('ID', 'categories', $catid);

            // //If There's Such Id Show the form
            if($check > 0){ 
                
                $stmt = $conn->prepare("DELETE FROM categories WHERE ID = :id ");
                $stmt->bindParam(":id", $catid);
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

        include $tpl . 'footer.php';
    }
    else{
        
        header('Location: index.php');
        exit();
    }