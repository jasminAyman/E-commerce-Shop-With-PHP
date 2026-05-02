<?php 

    session_start();
    $pageTitle = 'Homepage';
    include 'init.php';
?>

    <div class="container">
        <div class="row">
        <?php
            foreach(getAllFrom('*', 'items', 'where Approve = 1', '', 'Item_ID') as $item){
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
        ?>
        </div>
    </div>

<?php    
    include $tpl . 'footer.php'; 
?>