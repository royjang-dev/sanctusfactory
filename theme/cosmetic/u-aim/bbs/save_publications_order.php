<?php
include_once('./_common.php');

$field		= $_REQUEST['field'];
$id		= $_REQUEST['id'];
$val		= $_REQUEST['val'];

$sql = " UPDATE g5_publications_".$field." SET `order`=".$val." WHERE id=".$id;
sql_query( $sql );

$result = array();
$result['status'] ='ok';
$result['sql'] =$sql;

echo json_encode( $result );
?>