<?php
$sub_menu = '500620';
include_once('./_common.php');

check_demo();

if ($W == 'd')
    auth_check($auth[$sub_menu], "d");
else
    auth_check($auth[$sub_menu], "w");

check_admin_token();

if ($w == "" || $w == "u")
{
	@mkdir(G5_DATA_PATH."/biopage", G5_DIR_PERMISSION);
	@chmod(G5_DATA_PATH."/biopage", G5_DIR_PERMISSION);

	if( $_FILES['bn_bimg']['tmp_name'] ){
		$bn_bimg      = $_FILES['bn_bimg']['tmp_name'];
		$bn_bimg_name = $_FILES['bn_bimg']['name'];

		$target_dir = G5_DATA_PATH."/biopage";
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
		$imgpath = "/data/biopage/".$name.".".$ext;

		$r = move_uploaded_file( $tmp_file, $dest_path);
		@chmod($dest_path, G5_FILE_PERMISSION);
	}

	$seq = $seq + 0;
	
	if( $w == 'u' )
	{
		$sql = " update g5_content_biopage ";
	}else{
		$sql = " INSERT INTO g5_content_biopage ";
	}
		$sql .="	set seq        = '$seq',
					content        = '$co_content',
					title        = '$title' ";
	if( $imgpath ){
		$sql .= " , img = '".$imgpath."' ";
	}
	if( $w == 'u' )
	{
		$sql .= "	  where id = $id ";
	}
	sql_query($sql);
}else if( $w == 'd' )
{
	$sql = "DELETE FROM g5_content_biopage WHERE id=".$id;
	sql_query( $sql );
}

// echo $sql;exit;
if ($w == "" || $w == "u")
{
    goto_url("./biopage_content_form.php?w=u&amp;id=$id");
} else {
    goto_url("./BioPageContentList.php");
}
?>
