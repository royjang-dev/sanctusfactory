<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

if(G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.head.php');
    return;
}

$basename=basename($_SERVER["PHP_SELF"]);

$sql_logo = " SELECT * from g5_logo WHERE l_id = 1 ";
$logos = sql_fetch( $sql_logo );

$sql_article = " SELECT * from g5_shop_article WHERE id = 1 ";
$article = sql_fetch( $sql_article );



if( $theme > 1 ){
	
	if( $basename == 'index.php' ){
		if( !isset( $company ) ){ $company = ''; }
		if( !isset( $bo_table ) ){ $bo_table = ''; }
		include_once(G5_THEME_SHOP_PATH.'/shop.head_'.$theme.'2.php'); 
		return;
	}else{
		include_once(G5_THEME_SHOP_PATH.'/shop.head_'.$theme.'2.php');
	}
	return;
}else{
	
	include_once(G5_THEME_SHOP_PATH.'/shop.head.php');

}


include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
include_once(G5_LIB_PATH.'/latest.lib.php');



set_cart_id(0);
$tmp_cart_id = get_session('ss_cart_id');
add_javascript('<script src="'.G5_JS_URL.'/jquery.bxslider.js"></script>', 0);

$phpself=$_SERVER["PHP_SELF"];

$on = " on";
if( $phpself == '/index.php' )
{
	$on = "";
}
?>

<div id="header_wrap">
	<div class="pc_head_menu">
		<div class="cont">
			<h1 class="head_logo">
				<a href="/index.php"><img src="<?php echo $logos['l_theme1_logo'];?>" alt="u-aim"/></a>
			</h1>
			<nav class="main_menu_wrap">
				<?php include(G5_THEME_SHOP_PATH.'/main_menu.php'); ?>		
			</nav>
		</div>
	</div><!---mob_head_menu--->
	<div class="mob_head_menu">
		<nav class="main_menu_wrap">
			<div class="mob_btn">
				<img id="open_btn" src="/img/mob_btn.svg" alt="mob_btn"/>
				<img id="close_btn" src="/img/close_ic.svg" alt="mob_btn"/>
			</div>
			<div class="mob_menu">
				<?php include(G5_THEME_SHOP_PATH.'/main_menu.php'); ?>
			</div>
		</nav>
	</div><!---mob_head_menu--->
</div>