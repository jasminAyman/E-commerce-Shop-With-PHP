<?php 
   session_start();
   $pageTitle = 'Items Tag';
   include 'init.php';
?>

<div class="container">
    <div class="row">
    <?php
        if(isset($_GET['name'])){
            $tag = $_GET['name'];
            echo "<h1 class='text-center'>" . $tag . "</h1>";
            $tagItems = getAllFrom("*", "items", "where tags like '%$tag%'", "AND Approve = 1", "Item_ID");
            foreach($tagItems as $item){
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
                echo "<p>You Must Enter Tag Name</p>";
            echo "</div>";
        }
    ?>
    </div>
</div>

<?php
    include $tpl . 'footer.php'; 
?>