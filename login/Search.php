<?php
if(isset($_POST["searchbtn"])){
    $condition = " WHERE a.Admin_id='$adminid'";

    switch($currentSection){
        case 'members':
            if(!empty($where)) $condition .= " AND t.fname LIKE '%$where%'";
            $membersResult = Search('member', $condition);
            break;

        case 'coaches':
            if(!empty($where)) $condition .= " AND t.fname LIKE '%$where%'";
            $coachesResult = Search('coach', $condition);
            break;

        case 'products':
            if(!empty($where)) $condition .= " AND t.type LIKE '%$where%'";
            $productsResult = Search('product', $condition);
            break;

        case 'section':
            if(!empty($where)) $condition .= " AND t.sectype LIKE '%$where%'";
            $sectionResult = Search('section', $condition);
            break;
    }
}
?>