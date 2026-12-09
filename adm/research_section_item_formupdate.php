<?php

$sub_menu = '100350';
include_once('./_common.php');

$title = $_POST['title'];
$serial = $_POST['serial'];
$cate = $_POST['cate'];
$w = $_REQUEST['w'];
$id = $_REQUEST['id'];
$content		= $_POST['content'];



if( $w == '' ){
	$sql = " INSERT INTO g5_research_section_item SET ";
	$sql .= " title = '".$title."' ";
	$sql .= " , serial = ".$serial." ";
	$sql .= " , cate = ".$cate." ";
	$sql .= " , content	='".$content."' ";
	sql_query( $sql );
}else if( $w == 'u' ) {
	$sql = " UPDATE g5_research_section_item SET ";
	$sql .= " title = '".$title."' ";
	$sql .= " , serial = ".$serial." ";
	$sql .= " , cate = ".$cate." ";
	$sql .= " , content	='".$content."' ";
	$sql .= " WHERE id = ".$id;
	sql_query( $sql );
}else if( $w == 'd' ) {
	$sql = " DELETE FROM g5_research_section_item WHERE id = ".$id; //echo $sql;exit;
	sql_query( $sql );
}

goto_url("./research_section_item.php");
?>