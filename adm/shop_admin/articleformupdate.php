<?php
$sub_menu = '500700';
include_once('./_common.php');

check_demo();

if ($W == 'd')
    auth_check($auth[$sub_menu], "d");
else
    auth_check($auth[$sub_menu], "w");

check_admin_token();



$sql = " update g5_shop_article
			set link        = '$link',
				title        = '$title',
				title1     = '$title1',
				title2   = '$title2',
				title3     = '$title3' ";
$sql .= "	  where id = '$id' ";
sql_query($sql);


if ($w == "" || $w == "u")
{
    goto_url("./articleform.php?w=u&amp;id=$id");
}
?>