<?php
$sub_menu = '100001';
include_once('./_common.php');

check_admin_token();

$w			= $_REQUEST['w'];
$id		= $_REQUEST['id'];
$field		= $_REQUEST['field'];

$title		= $_POST['title'];
$writter	= $_POST['writter'];
$order		= $_POST['order'];

if( $w=='d' ){	

	$sql = " DELETE from  g5_publications_".$field." ";
	$sql .= " WHERE id=".$id;

	sql_query($sql);

	goto_url("./publications2.php?field=".$field);
	exit;

}else if( $w=='u' ){	
	$sql = " UPDATE  g5_publications_".$field." SET ";
}else{
	$sql = " INSERT INTO  g5_publications_".$field." SET ";
}


$sql .= " title		='".$title."' ";
$sql .= " , writter	='".$writter."' ";
$sql .= " , `order`	=".$order." ";

if( $w=='u' ){	
	$sql .= " WHERE id=".$id;
}else{
	$sql .= " , wdate='".date( "Y-m-d H:i:s", time() )."' ";
}

sql_query($sql);

if( $w=='u' ){	
	goto_url("./publication2_form.php?w=u&id=".$id."&field=".$field);
}else{
	goto_url("./publication2_form.php?field=".$field);
}
?>
