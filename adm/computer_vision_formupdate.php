<?php
$sub_menu = '900544';
include_once('./_common.php');

check_admin_token();

$w					= $_REQUEST['w'];
$id				= $_REQUEST['id'];
$title				= $_POST['title'];
$content		= $_POST['content'];
$seq				= $_POST['seq'];
$cate				= $_POST['cate'];

if( $w=='d' ){	

	$sql = " DELETE from computer_vision ";
	$sql .= " WHERE id=".$id;

	sql_query($sql);

	goto_url("./computer_vision_list.php");
	exit;

}else if( $w=='u' ){	
	$sql = " UPDATE  computer_vision SET ";
}else{
	$sql = " INSERT INTO computer_vision SET ";
}

$sql .= " title		='".$title."' ";
$sql .= " , content	='".$content."' ";
$sql .= " , cate	='".$cate."' ";
$sql .= " , `seq`	=".$seq." ";


if( $w=='u' ){	
	$sql .= " WHERE id=".$id;
}else{
	$sql .= " , wdate='".date( "Y-m-d H:i:s", time() )."' ";
}
// echo $sql;exit;
sql_query($sql);

if( $w=='u' ){	
	goto_url("./computer_vision_list?w=u&id=".$id );
}else{
	goto_url("./computer_vision_list.php");
}
?>
