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

$color1			= $_POST['color1'];
$background1			= $_POST['background1'];
$text1			= $_POST['text1'];
$color2			= $_POST['color2'];
$background2			= $_POST['background2'];
$text2			= $_POST['text2'];
$color3			= $_POST['color3'];
$background3			= $_POST['background3'];
$text3			= $_POST['text3'];
$color4			= $_POST['color4'];
$background4			= $_POST['background4'];
$text4			= $_POST['text4'];
$color5			= $_POST['color5'];
$background5			= $_POST['background5'];
$text5			= $_POST['text5'];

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
if( $field == 'international_conferences'  || $field == 'domestic_conferences'  || $field == 'international_journals'  || $field == 'domestic_journals' ){
$sql .= " , `year`	='".$year."' ";
}
$sql .= " , `color1`	='".$color1."' ";
$sql .= " , `background1`	='".$background1."' ";
$sql .= " , `text1`	='".$text1."' ";
$sql .= " , `color2`	='".$color2."' ";
$sql .= " , `background2`	='".$background2."' ";
$sql .= " , `text2`	='".$text2."' ";
$sql .= " , `color3`	='".$color3."' ";
$sql .= " , `background3`	='".$background3."' ";
$sql .= " , `text3`	='".$text3."' ";
$sql .= " , `color4`	='".$color4."' ";
$sql .= " , `background4`	='".$background4."' ";
$sql .= " , `text4`	='".$text4."' ";
$sql .= " , `color5`	='".$color5."' ";
$sql .= " , `background5`	='".$background5."' ";
$sql .= " , `text5`	='".$text5."' ";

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
