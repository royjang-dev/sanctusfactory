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

if( $_FILES['bn_bimg']['tmp_name'] ){
	$bn_bimg      = $_FILES['bn_bimg']['tmp_name'];
	$bn_bimg_name = $_FILES['bn_bimg']['name'];

	$target_dir = G5_DATA_PATH."/content_img";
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

$sql = " update g5_shop_content
			set link        = '$link',
				title        = '$title',
				title1     = '$title1',
				title2   = '$title2',
				title3     = '$title3',
				content    = '$content' ";
if( $imgpath ){
	$sql .= " , img = '".$imgpath."' ";
}
$sql .= "	  where id = '$id' ";
sql_query($sql);


if ($w == "" || $w == "u")
{
    goto_url("./contentform.php?w=u&amp;id=$id");
} else {
    goto_url("./contentlist.php");
}
?>
