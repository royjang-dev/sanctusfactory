<?php
/****************************************
*  로고관리 /shop_admin
*******************************/
$sub_menu = '500400';
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

@mkdir(G5_DATA_PATH."/logo", G5_DIR_PERMISSION);
@chmod(G5_DATA_PATH."/logo", G5_DIR_PERMISSION);

$target_dir = G5_DATA_PATH."/logo";
$allowed_ext = array('jpg','jpeg','png','gif');

$flag = false;
$sql = " UPDATE  g5_logo SET ";

if( $_FILES['l_theme1_logo']['tmp_name'] ){
	$tmp_file   = $_FILES['l_theme1_logo']['tmp_name'];
	$name       = $_FILES['l_theme1_logo']['name'];
	$ext        = array_pop(explode('.', $name));

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;
	$sql .= " l_theme1_logo = '/data/logo/".$name.".".$ext."' ";
	$flag = true;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

if( $_FILES['l_theme1_sub']['tmp_name'] ){
	$tmp_file   = $_FILES['l_theme1_sub']['tmp_name'];
	$name       = $_FILES['l_theme1_sub']['name'];
	$ext        = array_pop(explode('.', $name));

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;

	if( $flag ){
		$sql .= " , ";
	}
	$sql .= " l_theme1_sub = '/data/logo/".$name.".".$ext."' ";
	$flag = true;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

if( $_FILES['l_theme2_logo']['tmp_name'] ){
	$tmp_file   = $_FILES['l_theme2_logo']['tmp_name'];
	$name       = $_FILES['l_theme2_logo']['name'];
	$ext        = array_pop(explode('.', $name));

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;

	if( $flag ){
		$sql .= " , ";
	}
	$sql .= " l_theme2_logo = '/data/logo/".$name.".".$ext."' ";
	$flag = true;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

if( $_FILES['l_theme2_sub']['tmp_name'] ){
	$tmp_file   = $_FILES['l_theme2_sub']['tmp_name'];
	$name       = $_FILES['l_theme2_sub']['name'];
	$ext        = array_pop(explode('.', $name));

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;

	if( $flag ){
		$sql .= " , ";
	}
	$sql .= " l_theme2_sub = '/data/logo/".$name.".".$ext."' ";
	$flag = true;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

$sql .= " WHERE l_id = 1 ";
if( $flag ){
	sql_query( $sql );	
}

alert("수정하였습니다", "./logo_manage.php");

?>

