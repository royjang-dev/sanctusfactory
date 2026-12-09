<?php
include_once('./_common.php');

// 페이지 제목
$g5['title'] = "Family";
$g5['sub_title'] = "Research Associate Professor";
$company = 'Research Associate Professor';

$theme = $config['cf_theme_number']; 

$basename=basename($_SERVER["PHP_SELF"]);

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

include_once(G5_THEME_SHOP_PATH.'/shop.head.php');

if($basename!='index.php'){
	include_once(G5_THEME_SHOP_PATH."/".$basename);
}

include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
return;
?>