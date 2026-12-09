<?php
$sub_menu = '100001';
include_once('./_common.php');

check_admin_token();

$w					= $_REQUEST['w'];
$id				= $_REQUEST['id'];
$field				= $_REQUEST['field'];

$title				= $_POST['title'];
$writter			= $_POST['writter'];
$pdf				= $_POST['pdf'];
$pdf_link		= $_POST['pdf_link'];
$github			= $_POST['github'];
$slide				= $_POST['slide'];
$dataset			= $_POST['dataset'];
$category		= $_POST['category'];
$youtube		= $_POST['youtube'];
$openriview	= $_POST['openriview'];
$project			= $_POST['project'];
$order			= $_POST['order'];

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

@mkdir(G5_DATA_PATH."/publications", G5_DIR_PERMISSION);
@chmod(G5_DATA_PATH."/publications", G5_DIR_PERMISSION);

if( $_FILES['pdf_file']['tmp_name'] ){
	if ($fm_himg_del)  @unlink(G5_DATA_PATH."/publications/{$fm_id}_h");
	if ($fm_timg_del)  @unlink(G5_DATA_PATH."/publications/{$fm_id}_t");

	$target_dir = G5_DATA_PATH."/file/publications";
	$allowed_ext = array('pdf');

	$tmp_file   = $_FILES['pdf_file']['tmp_name'];
	$name       = $_FILES['pdf_file']['name'];
	$ext        = array_pop(explode('.', $name));


	//이미지 업로드

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date( "YmdHis",time() ).rand( 1000,9999 );

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);

	$pdf = "/data/file/publications/".$name.".".$ext;
}

if( $w=='d' ){	

	$sql = " DELETE from  g5_publications_".$field." ";
	$sql .= " WHERE id=".$id;

	sql_query($sql);

	goto_url("./publications1.php?field=".$field);
	exit;

}else if( $w=='u' ){	
	$sql = " UPDATE  g5_publications_".$field." SET ";
}else{
	$sql = " INSERT INTO  g5_publications_".$field." SET ";
}

$sql .= " title		='".$title."' ";
$sql .= " , writter	='".$writter."' ";
$sql .= " , pdf		='".$pdf."' ";
$sql .= " , pdf_link		='".$pdf_link."' ";
$sql .= " , github	='".$github."' ";
$sql .= " , slide	='".$slide."' ";
if( $field == 'international_conferences' ){ 
$sql .= " , dataset	='".$dataset."' ";
}
$sql .= " , openriview	='".$openriview."' ";
$sql .= " , project	='".$project."' ";
if( $field == 'international_conferences' ){ 
$sql .= " , category	=".$category." ";
}
$sql .= " , youtube	='".$youtube."' ";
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
// echo $sql;exit;
sql_query($sql);
// echo $sql;exit;
if( $w=='u' ){	
	goto_url("./publication1_form.php?w=u&id=".$id."&field=".$field);
}else{
	goto_url("./publication1_form.php?field=".$field);
}
?>
