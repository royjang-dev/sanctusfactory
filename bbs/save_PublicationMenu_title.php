<?php
include_once('./_common.php');

$id		= $_REQUEST['id'];
$val		= $_REQUEST['val'];

$sql = " UPDATE g5_content_publications_menu SET title='".$val."' WHERE id=".$id;
sql_query( $sql );

$result = array();
$result['status'] ='ok';
$result['sql'] =$sql;

echo json_encode( $result );
?>