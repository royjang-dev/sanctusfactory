<?php
$sub_menu = '100001';
include_once('./_common.php');

check_admin_token();

$co_content = $_POST['co_content'];
$field = $_POST['field'];

$sql = " UPDATE  g5_content SET co_content='".$co_content."' WHERE co_id='".$field."' ";

sql_query($sql);

if( $field == 'professor' )
{  
	$pdf_del = $_POST['pdf_del']; 

	
	@mkdir(G5_DATA_PATH."/professor", G5_DIR_PERMISSION);
	@chmod(G5_DATA_PATH."/professor", G5_DIR_PERMISSION);

	$target_dir = G5_DATA_PATH."/professor";

	if( $_FILES['l_theme1_logo']['tmp_name'] ){
		$tmp_file   = $_FILES['l_theme1_logo']['tmp_name'];
		$name       = $_FILES['l_theme1_logo']['name'];
		$ext        = array_pop(explode('.', $name));


		$regtime = date("YmdHis",time()).rand(0,9999);

		$name = $regtime;
		$dest_path = $target_dir."/".$name.".".$ext;
		$sql = "UPDATE g5_professor SET l_theme1_logo = '/data/professor/".$name.".".$ext."' WHERE l_id = 1";
		sql_query( $sql );
// echo $sql;exit;
		$r = move_uploaded_file( $tmp_file, $dest_path);
		@chmod($dest_path, G5_FILE_PERMISSION);
	}

	$pdf_link = $_POST['pdf_link'];
	$flag = false;

	$sql = "UPDATE g5_professor_pdf SET ";
	if( !empty( $pdf_link ) )
	{
		$sql .= " pdf_link = '".$pdf_link."'  ";
		$flag = true;
	}
	
	if( $pdf_del == '1' )
	{ echo 'here';exit;
		if( $flag ){ $sql .= ", "; }
		$sql .= " pdf_file = '' ";
		sql_query( $sql );

	}else	if( $_FILES['pdf_file']['tmp_name'] ){
		$tmp_file   = $_FILES['pdf_file']['tmp_name'];
		$name       = $_FILES['pdf_file']['name'];
		$ext        = array_pop(explode('.', $name));


		$regtime = date("YmdHis",time()).rand(0,9999);

		$name = $regtime;
		$dest_path = $target_dir."/".$name.".".$ext;
		if( $flag ){ $sql .= ", "; }
		$sql .= " pdf_file = '".$name.".".$ext."' ";
		sql_query( $sql );

		$r = move_uploaded_file( $tmp_file, $dest_path);
		@chmod($dest_path, G5_FILE_PERMISSION);
		$flag = true;
	}

	$sql .= " WHERE id = 1"; // echo $sql;exit;
	if( $flag )
	{
		sql_query( $sql );
	}
}

if( $field=='video_question_answe' ){ $field = 'video_question_answering'; }
if( $field=='video_moment_retriev' ){ $field = 'video_moment_retrieval'; }
if( $field=='distance_metric_lear' ){ $field = 'distance_metric_learning'; }
if( $field=='blind_source_separat' ){ $field = 'blind_source_separation'; }

goto_url("./".$field.".php");
?>
