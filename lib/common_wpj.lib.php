<?php
if (!defined('_GNUBOARD_')) exit;

/*************************************************************************
**
**  일반 함수 모음
**
*************************************************************************/

// 날짜별 방문횟수 계산
function get_visit_count($date)
{
	$sql_count = " SELECT count(*) as cnt from g5_visit WHERE vi_date='".$date."' ";
	$sql_res = sql_fetch($sql_count);

	return $sql_res['cnt'];
}

function get_uaim_content($co_id)
{
	$sql_count = " SELECT * from g5_content WHERE co_id='".$co_id."' ";
	$sql_res = sql_fetch($sql_count);

	return $sql_res['co_content'];
}


?>