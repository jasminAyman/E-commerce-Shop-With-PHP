<?php 

    session_start();
    $pageTitle = 'Create New Item';
    include 'init.php';

    if(isset($_SESSION['user'])){
        
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $formErrors = array();

            $name     = preg_replace('/[^a-zA-Zء-ي\s]/u', '', $_POST['name']);
            $desc     = preg_replace('/[^a-zA-Zء-ي\s]/u', '', $_POST['description']);
            $price    = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_INT);
            $country  = preg_replace('/[^a-zA-Zء-ي\s]/u', '', $_POST['country']);
            $status   = filter_var($_POST['status'], FILTER_SANITIZE_NUMBER_INT);
            $category = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
            $tags     =  $_POST['tags'];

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
            if($category == 0){
                $formErrors[] = 'You Must Be Choose The <strong>Category</strong>';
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
                    'cat'     => $category,
                    'user'    => $_SESSION['uid'],
                    'tags'    => $tags
                ));

                //Echo Success Message
                if($stmt){
                    $successMsg= 'Item Has Been Added';
                }
            }

        }

?>

    <h1 class="text-center"><?php echo $pageTitle ?></h1>
    <div class="create-ad block">
        <div class="container">
            <div class="card">
                <div class="card-header bg-primary-subtle"><?php echo $pageTitle ?></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <form action="<?php echo $_SERVER['PHP_SELF']?>" method="POST" class="form-horizontal fw-semibold">
                                <div class="form-group form-group-lg">
                                    <label class="col-sm-2 col-form-label">Name</label>
                                    <div class="col-sm-10">
                                        <input 
                                        pattern=".{4,}"
                                        title="This Field Require At Least 4 Characters"
                                        type="text" 
                                        name="name" 
                                        class="form-control live"
                                        placeholder="Name of The Item"
                                        data-class=".live-title"
                                        required>
                                    </div>
                                </div> <!--name-->
                                <div class="form-group form-group-lg">
                                    <label class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <input 
                                        pattern=".{10,}"
                                        title="This Field Require At Least 10 Characters"
                                        type="text" 
                                        name="description" 
                                        class="form-control live"
                                        placeholder="Description of The Item"
                                        data-class=".live-desc"
                                        required>
                                    </div>
                                </div> <!--Description-->
                                <div class="form-group form-group-lg">
                                    <label class="col-sm-2 col-form-label">Price</label>
                                    <div class="col-sm-10">
                                        <input 
                                        type="text" 
                                        name="price" 
                                        class="form-control live" 
                                        placeholder="Price of The Item"
                                        data-class=".live-price"
                                        required>
                                    </div>
                                </div> <!--Price-->
                                <div class="form-group form-group-lg">
                                    <label class="col-sm-2 col-form-label">Country</label>
                                    <div class="col-sm-10">
                                        <input 
                                        type="text" 
                                        name="country" 
                                        class="form-control" 
                                        placeholder="Country of Made"
                                        required>
                                    </div>
                                </div> <!--Country-->
                                <div class="form-group form-group-lg">
                                    <label class="col-sm-2 col-form-label">Status</label>
                                    <div class="col-sm-10">
                                        <select name="status" required>
                                            <option value="">.....</option>
                                            <option value="1">New</option>
                                            <option value="2">Like New</option>
                                            <option value="3">Used</option>
                                            <option value="3">Very Old</option>
                                        </select>
                                    </div>
                                </div> <!--Status-->
                                <div class="form-group form-group-lg">
                                    <label class="col-sm-2 col-form-label">Category</label>
                                    <div class="col-sm-10">
                                        <select name="category" required>
                                            <option value="">.....</option>
                                            <?php 
                                                $categories = getAllFrom('*', 'categories', '', '', 'ID');
                                                foreach($categories as $category){
                                                    echo "<option value='" . $category['ID'] ."'>" . $category['Name'] . "</option>";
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
                        <div class="col-md-4">
                            <div class='card item-box live-preview'>
                                <span class='price-tag'>
                                    $ <span class="live-price">0</span>
                                </span>
                                <img class='image-resposive' src='me.png' alt=''>
                                <div class='card-body'>
                                    <h3 class="live-title">Title</h3>
                                    <p class="live-desc">Description </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Start Looping through errors -->
                    <?php
                        if(!empty($formErrors)){
                            foreach($formErrors as $error){
                                echo '<div class="alert alert-danger">'. $error . '</div>';
                            }
                        }

                        if(isset($successMsg)){
                            echo '<div class="alert alert-success">' . $successMsg . '</div>';
                        }
                    ?>
                    <!--End Looping through errors -->
                </div>
            </div>

        </div>
    </div>
<?php  
    }
    else{
        header('Location:login.php');
        exit();
    }

    include $tpl . 'footer.php'; 
?>