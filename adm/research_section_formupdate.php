<?php

$sub_menu = '100340';
include_once('./_common.php');

$title = $_POST['title'];
$serial = $_POST['serial'];
$w = $_POST['w'];
$id = $_POST['id'];

@mkdir(G5_DATA_PATH."/common", G5_DIR_PERMISSION);
@chmod(G5_DATA_PATH."/common", G5_DIR_PERMISSION);

$target_dir = G5_DATA_PATH."/common";

if( $_FILES['thumbnail']['tmp_name'] ){
	$tmp_file   = $_FILES['thumbnail']['tmp_name'];
	$name       = $_FILES['thumbnail']['name'];
	$ext        = array_pop(explode('.', $name));


	$regtime = date("YmdHis",time()).rand(0,9999);

	$name = $regtime;
	$dest_path = $target_dir."/".$name.".".$ext;
	$thumbnail = '/data/common/'.$name.".".$ext;
	
// echo $sql;exit;
	$r = move_uploaded_file( $tmp_file, $dest_path);
	@chmod($dest_path, G5_FILE_PERMISSION);
}

if( $w == '' ){
	$sql = " INSERT INTO g5_research_section SET ";
	$sql .= " title = '".$title."' ";
	$sql .= " , serial = ".$serial." ";
	if( $thumbnail ){
		$sql .= " , thumbnail = '".$thumbnail."' ";
	}
	sql_query( $sql );
}else if( $w == 'u' ) {
	$sql = " UPDATE g5_research_section SET ";
	$sql .= " title = '".$title."' ";
	$sql .= " , serial = ".$serial." ";
	if( $thumbnail ){
		$sql .= " , thumbnail = '".$thumbnail."' ";
	}
	$sql .= " WHERE id = ".$id;
	sql_query( $sql );
}else if( $w == 'd' ) {
	$sql = " DELETE FROM g5_research_section WHERE id = ".$id;
	sql_query( $sql );
}

goto_url("./research_section.php");
?>