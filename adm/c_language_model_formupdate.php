<?php
$sub_menu = '900545';
include_once('./_common.php');

check_admin_token();

$w					= $_REQUEST['w'];
$id				= $_REQUEST['id'];
$title				= $_POST['title'];
$content		= $_POST['content'];
$seq				= $_POST['seq'];
$cate				= $_POST['cate'];

if( $w=='d' ){	

	$sql = " DELETE from c_language_model ";
	$sql .= " WHERE id=".$id;

	sql_query($sql);

	goto_url("./language_model_list.php");
	exit;

}else if( $w=='u' ){	
	$sql = " UPDATE  c_language_model SET ";
}else{
	$sql = " INSERT INTO c_language_model SET ";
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
	goto_url("./c_language_model.php?w=u&id=".$id );
}else{
	goto_url("./language_model_list.php");
}
?>
