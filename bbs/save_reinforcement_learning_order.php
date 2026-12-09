<?php
include_once('./_common.php');

$id		= $_REQUEST['id'];
$val		= $_REQUEST['val'];

$sql = " UPDATE c_reinforcement_learning SET `seq`=".$val." WHERE id=".$id;
sql_query( $sql );

$result = array();
$result['status'] ='ok';
$result['sql'] =$sql;

echo json_encode( $result );
?>