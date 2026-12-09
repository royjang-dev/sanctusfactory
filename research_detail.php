<?php
include_once('./_common.php');

// 페이지 제목
$g5['title'] = "Research Detail";
$g5['sub_title'] = "Research Areas";
$company = 'Research Areas';

$ttl = $_GET['ttl'];
$id = $_GET['id'];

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