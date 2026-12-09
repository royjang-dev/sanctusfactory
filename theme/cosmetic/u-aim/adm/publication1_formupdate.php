<?php
$sub_menu = '100001';
include_once('./_common.php');

check_admin_token();

$w				= $_REQUEST['w'];
$id			= $_REQUEST['id'];
$field			= $_REQUEST['field'];

$title			= $_POST['title'];
$writter		= $_POST['writter'];
$pdf			= $_POST['pdf'];
$github		= $_POST['github'];
$slide			= $_POST['slide'];
$category	= $_POST['category'];
$youtube	= $_POST['youtube'];
$order		= $_POST['order'];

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
$sql .= " , github	='".$github."' ";
$sql .= " , slide	='".$slide."' ";
if( $field == 'international_conferences' ){ 
$sql .= " , category	=".$category." ";
}
$sql .= " , youtube	='".$youtube."' ";
$sql .= " , `order`	=".$order." ";

if( $w=='u' ){	
	$sql .= " WHERE id=".$id;
}else{
	$sql .= " , wdate='".date( "Y-m-d H:i:s", time() )."' ";
}

sql_query($sql);

if( $w=='u' ){	
	goto_url("./publication1_form.php?w=u&id=".$id."&field=".$field);
}else{
	goto_url("./publication1_form.php?field=".$field);
}
?>
