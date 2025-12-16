<?php
if(isset($_POST["delete"])){
    switch($currentSection){
    case 'members':
        $result=$_POST["delete"];
        $condition = "mid='$result'";
        delete('member',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
    case 'coaches':
        $result=$_POST["delete"];
        $condition = "cid='$result'";
        delete('coach',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
    case 'products':
        $result=$_POST["delete"];
        $condition = "product_id='$result'";
        delete('product',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
    case 'section':
          $result=$_POST["delete"];
        $condition = "section_id='$result'";
        delete('section',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
}
}
?>