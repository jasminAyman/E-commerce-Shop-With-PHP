<?php

    /*
    ** Get All Function v1.0
    ** Function To Get All Records From Any Database **
    */

    function getAllFrom($field, $table, $where, $and, $orderfield, $ordering="DESC") {

        global $conn;

        $getAll = $conn->prepare("SELECT $field FROM $table $where $and ORDER BY $orderfield $ordering");
        $getAll->execute();
        $all = $getAll->fetchAll();

        return $all;
    }

    /*
    ** Check if User Is Not Activated
    ** Function To Check The RagStatus Of The User
    */

    function checkUserStatus($user){

        global $conn;

        $stmt = $conn->prepare("SELECT Username , RagStatus FROM users WHERE Username = ? AND RagStatus = 0");

        $stmt->execute(array($user));
        $status = $stmt->rowCount();

        return $status;
    }

    /*
        Title Function v1.0
        Title Function That Echo The Page Title In Case The Page
        Has The Variable $pageTitle And Echo Default Title For Other Pages
    */
    
    function getTitle(){
        global $pageTitle;

        if(isset($pageTitle)){
            echo $pageTitle;
        }
        else{
            echo 'Default';
        }
    } 

    /*
    ** Home Redirect v2.0
    ** Function [This Function Accept Parameters]
    ** $Msg = Echo The Message [Error | Success | Warning]
    ** $seconds = Seconds Before Redirecting
    */   

    function redirectHome($Msg, $url = null, $seconds = 3) {

        if ($url === null){
            $url = 'index.php';
            $link = 'Homepage';
        }
        else{

            if(isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== ''){
                $url = $_SERVER['HTTP_REFERER'];
                $link = 'Previous Page';
            }
            else{
                $url = 'index.php';
                $link = 'Homepage';
            }
        }

        echo $Msg;

        echo "<div class='alert alert-info'>You Will Be Redirecting to $link After $seconds Seconds</div>";

        header("refresh:$seconds;url=$url");

        exit();
    }

    /*
    ** Check Items Function v1.0
    ** Function to check Item In Database [Function Accept Parameters]
    ** $select = The Itenm To Select [Ex: user, item, category]
    ** $form = The Table To Select From [Ex: users, items, categories]
    ** $value = The Value Of Select [Ex: Yasmin, Box, Electronics]
    */

    function checkItem($select, $form, $value) {

        global $conn;

        $statement = $conn->prepare("SELECT $select FROM $form WHERE $select = ?");
        $statement->execute(array($value));
        $count = $statement->rowCount();

        return $count;
    }

    /*
    ** Count Number Of Items Function v1.0
    ** Function To Count Number Of Items Rows
    ** $item = The Item To Count
    ** $table = The Table To Choose From
    */

    function countItems($item, $table) {

        global $conn;

        $stmt2 = $conn->prepare("SELECT COUNT($item) FROM $table");
        $stmt2->execute();

        return $stmt2->fetchColumn();
    }


    /*
    ** Get Latest Records Function v1.0
    ** Function To Get Latest Items From Database [Users, Items, Comments]    **
    ** $select = Field To Select
    ** $table = The Table To Choose From
    ** $limit = Number Of Record
    */

    function getLatest($select, $table, $order, $limit = 5) {

        global $conn;

        $getStmt = $conn->prepare("SELECT $select FROM $table ORDER BY $order DESC LIMIT $limit");
        $getStmt->execute();
        $rows = $getStmt->fetchAll();

        return $rows;
    }