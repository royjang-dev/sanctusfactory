<?php
/********************
    상수 선언
	1. search_action()
********************/

// 2023-08-30 논문에 년도 추가 DB칼럼 추가 프론트 년도 Sorting 추가 
// g5_publications_domestic_conferences
// g5_publications_domestic_journals
// g5_publications_international_conferences
// g5_publications_international_journals
// 위 4개 테이블에 year varchar 4를 추가 
// 관리자에 year 저장 input 추가 

// '주문', '입금', '준비', '배송', '완료'
define('G5_ORDER_ORDER',		'주문');
define('G5_ORDER_DEPOSIT',		'입금');
define('G5_ORDER_READY',		'준비');
define('G5_ORDER_DELIVERY',	'배송');
define('G5_ORDER_DONE',			'완료');

// 메인페이지 메뉴 /u-aim/theme/cosmetic/shop/main_menu_2.php 모바일 /u-aim/theme/cosmetic/shop/main_menu.php
// 서브페이지 메뉴 /theme/cosmetic/shop/main_menu_2.php 모바일 /theme/cosmetic/shop/main_menu.php

?>