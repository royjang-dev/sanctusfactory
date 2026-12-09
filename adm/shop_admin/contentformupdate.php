<?php
$sub_menu = '500600';
include_once('./_common.php');

check_demo();

if ($W == 'd')
    auth_check($auth[$sub_menu], "d");
else
    auth_check($auth[$sub_menu], "w");

check_admin_token();

@mkdir(G5_DATA_PATH."/content_img", G5_DIR_PERMISSION);
@chmod(G5_DATA_PATH."/content_img", G5_DIR_PERMISSION);

$target_dir = G5_DATA_PATH."/content_img";

if( $_FILES['bn_bimg']['tmp_name'] ){
	$bn_bimg      = $_FILES['bn_bimg']['tmp_name'];
	$bn_bimg_name = $_FILES['bn_bimg']['name'];

	
	$allowed_ext = array('jpg','jpeg','png','gif');

	$tmp_file   = $_FILES['bn_bimg']['tmp_name'];
	$name       = $_FILES['bn_bimg']['name'];
	$ext        = array_pop(explode('.', $name));


	//이미지 업로드

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;
	$imgpath = "/data/content_img/".$name.".".$ext;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

$allowed_ext = array('jpg','jpeg','png','gif');

$sql_img = '';

if( $_FILES['file1']['tmp_name'] ){
	$tmp_file   = $_FILES['file1']['tmp_name'];
	$name       = $_FILES['file1']['name'];
	$ext        = array_pop(explode('.', $name));

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;
	$sql_img .= " , img1 = '/data/content_img/".$name.".".$ext."' ";
	$flag = true;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

if( $_FILES['file2']['tmp_name'] ){
	$tmp_file   = $_FILES['file2']['tmp_name'];
	$name       = $_FILES['file2']['name'];
	$ext        = array_pop(explode('.', $name));

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;
	$sql_img .= " , img2 = '/data/content_img/".$name.".".$ext."' ";
	$flag = true;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

if( $_FILES['file3']['tmp_name'] ){
	$tmp_file   = $_FILES['file3']['tmp_name'];
	$name       = $_FILES['file3']['name'];
	$ext        = array_pop(explode('.', $name));

	// 확장자 확인
	if( !in_array($ext, $allowed_ext) ) {
		echo "<script>alert('허용되지 않는 확장자입니다.');</script>";
		exit;
	}

	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;
	$sql_img .= " , img3 = '/data/content_img/".$name.".".$ext."' ";
	$flag = true;

	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

$use1 = 2;
$use2 = 2;
$use3 = 2;

if( $_POST['use1'] == 1 ){ $use1 = 1; }
if( $_POST['use2'] == 1 ){ $use2 = 1; }
if( $_POST['use3'] == 1 ){ $use3 = 1; }

$txt1 = $_POST['txt1'];
$txt2 = $_POST['txt2'];
$txt3 = $_POST['txt3'];

$url1 = $_POST['url1'];
$url2 = $_POST['url2'];
$url3 = $_POST['url3'];

$description1 = $_POST['description1'];
$description2 = $_POST['description2'];
$description3 = $_POST['description3'];

$sql = " update g5_shop_content
			set link        = '$link',
				title        = '$title',
				title1     = '$title1',
				title2   = '$title2',
				title3     = '$title3',
				use1             = '$use1',
				use2            = '$use2',
				use3             = '$use3',
				txt1             = '$txt1',
				txt2             = '$txt2',
				txt3             = '$txt3',
				url1             = '$url1',
				url2             = '$url2',
				url3             = '$url3',
				description1             = '$description1',
				description2             = '$description2',
				description3             = '$description3',
				content    = '$content' ".$sql_img;
if( $imgpath ){
	$sql .= " , img = '".$imgpath."' ";
}
$sql .= "	  where id = '$id' "; //echo $sql;exit;
sql_query($sql);


if ($w == "" || $w == "u")
{
    goto_url("./contentform.php?w=u&amp;id=$id");
} else {
    goto_url("./contentlist.php");
}
?>
