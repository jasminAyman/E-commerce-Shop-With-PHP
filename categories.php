<?php 
   session_start();
   $pageTitle = 'Categories';
   include 'init.php';
?>

<div class="container">
    <h1 class="text-center">Show Category Items</h1>
    <div class="row">
    <?php
        // $category = isset($_GET['pageid']) && is_numeric($_GET['pageid']) ? intval($_GET['pageid']) : 0;

        if(isset($_GET['pageid']) && is_numeric($_GET['pageid'])){
            $category = intval($_GET['pageid']);
            $allItems = getAllFrom("*", "items", "where Cat_ID = {$category}", "AND Approve = 1", "Item_ID");
            foreach($allItems as $item){
                echo "<div class='col-md-4 col-sm-6'>";
                    echo "<div class='card item-box'>";
                        echo "<span class='price-tag'>". $item['Price'] ."</span>";
                        echo "<img class='image-resposive' src='me.png' alt=''>";
                        echo "<div class='card-body'>";
                            echo '<h3><a href="items.php?itemId='.$item['Item_ID'].'">'. $item['Name'] ."</a></h3>";
                            echo "<p>". $item['Description'] ."</p>";
                            echo "<div class='date'>". $item['Add_Date'] ."</div>";
                        echo "</div>";
                    echo "</div>";
                echo "</div>";
                
            }
        }
        else{
            echo "<div class='alert alert-danger'>";
                echo "<p>You Must Add Page ID</p>";
            echo "</div>";
        }
    ?>
    </div>
</div>

<?php
    include $tpl . 'footer.php'; 
?>