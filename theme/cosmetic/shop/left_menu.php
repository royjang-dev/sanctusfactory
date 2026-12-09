<?php
	$sql1 = "SELECT * FROM g5_name WHERE id = 1";
	$nw1 = sql_fetch( $sql1 );

	// 2. 레프트 메뉴 관리 테이블에서 폰트 설정 가져오기
	$sql_menu_style = "select font_size from left_menu_manage order by id asc limit 1";
	$menu_style_config = sql_fetch($sql_menu_style);

	// DB 설정값이 없으면 기본값 13px로 셋팅
	$db_font_size = (isset($menu_style_config['font_size']) && $menu_style_config['font_size']) ? (int)$menu_style_config['font_size'] : 15;
?>
<style>
	ul.left_menu li a,
	ul.left_menu li ul.left_sub_menu li a {
		font-size: <?php echo $db_font_size; ?>px !important;
	}
	/* 태그 필터 전체 컨테이너 */
	.tag_filter_zone {
		margin: 15px 0 25px 0;
		padding: 12px 15px;
		background: #f8fafc;
		border: 1px solid #e2e8f0;
		border-radius: 6px;
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 8px;
	}
	.tag_filter_zone .tag_title {
		font-size: 13px;
		font-weight: bold;
		color: #475569;
		margin-right: 5px;
	}

	/* 개별 태그 공통 스타일 */
	.btn_tag_filter {
		display: inline-block;
		padding: 5px 12px;
		font-size: 12px;
		font-weight: 600;
		border-radius: 20px;
		cursor: pointer;
		border: 2px solid transparent;
		transition: all 0.2s ease;
		user-select: none;
		opacity: 0.55; /* 비활성 태그는 흐리게 처리 */
	}
	.btn_tag_filter:hover {
		opacity: 1;
	}

	/* 태그가 선택되었을 때 (Active) */
	.btn_tag_filter.active {
		opacity: 1 !important;
		border-color: #1e3a8a !important; /* 진한 남색/검정 테두리로 강조 */
		box-shadow: 0 2px 6px rgba(0,0,0,0.15);
		transform: translateY(-1px);
	}

	/* Show All 전용 스타일 */
	.btn_tag_all {
		background: #e2e8f0;
		color: #333333;
		opacity: 1; /* 상시 선명 */
	}
	.btn_tag_all.active {
		background: #2563eb !important; /* 탭과 동일한 블루 */
		color: #ffffff !important;
		border-color: transparent !important;
	}

	/* JS 필터링을 위한 아이템 숨김 클래스 */
	.pub-item.hidden-tag {
		display: none !important;
	}
</style>
<!------family menu------>
<?php if ($company=="professor"||$company=="Research Associate Professor"||$company=="members"||$company=="Visiting Students"||$company=="alumni"||$bo_table=="activity") { ?>
<ul class="left_menu">
	<li <?php if($company=="professor") { ?> class="left_on" <?php } ?>><a href="/family.php">Professor</a></li>
	<li <?php if($company=="Research Associate Professor") { ?> class="left_on" <?php } ?>><a href="/family_01.php">Research Associate Professor</a></li>
	<li <?php if($company=="members") { ?> class="left_on" <?php } ?>><a href="/family_02.php">Members</a></li>
	<li <?php if($company=="Visiting Students") { ?> class="left_on" <?php } ?>><a href="/family_03.php">Visiting Students</a></li>
	<li <?php if($company=="alumni") { ?> class="left_on" <?php } ?>><a href="/family_04.php">Alumni</a></li>
	<li <?php if($bo_table=="activity") { ?> class="left_on" <?php } ?>><a href="/bbs/board.php?bo_table=activity">Activity</a></li>
</ul>
<?php } ?>

<!------Research menu------>
<?php if($company=="Research Areas" || $bo_table=="project"||$bo_table=="project_2"|| $bo_table=="demovideo"|| $company=="Related Links"|| $company=="Software"|| $company=="Research Areas") { ?>
<ul class="left_menu">
	<li <?php if($company=="Research Areas") { ?> class="left_on" <?php } ?>><a href="/research.php">Research Areas</a></li>
	<li class="r_sub_menu <?php if( $bo_table=="project" ) { ?> left_on <?php } ?>"><a href="/bbs/board.php?bo_table=project">Projects</a>
		<ul class="left_sub_menu">
			<li <?php if($sca=="Current Projects") { ?> class="s_left_on" <?php } ?>><a href="/bbs/board.php?bo_table=project&sca=Current%20Projects">Current</a></li>
			<li <?php if($sca=="Completed Projects") { ?> class="s_left_on" <?php } ?>><a href="/bbs/board.php?bo_table=project&sca=%20Completed%20Projects">Completed</a></li>
		</ul>
	</li>
	<li <?php if($bo_table=="demovideo") { ?> class="left_on" <?php } ?>><a href="/bbs/board.php?bo_table=demovideo">Demo Videos</a></li>
	<li <?php if($company=="Related Links") { ?> class="left_on" <?php } ?>><a href="/research_01.php">Related Links</a></li>
	<li <?php if($company=="Software") { ?> class="left_on" <?php } ?>><a href="/research_02.php">Software</a></li>
</ul>
<?php } ?>

<!------Publications menu------>
<?php if($company=="International Conferences"||$company=="International Journals"||$company=="International Patents"||$company=="Domestic Journals"||$company=="Domestic Conferences"||$company=="Domestic Patents"||$company=="Book Chapters"||$company=="Softwares"||$bo_table=="papers") { ?>
<ul class="left_menu">
	<?php 
		$publication_menu_res = sql_query("SELECT * from g5_content_publications_menu order by seq desc ");
		while( $menuData = sql_fetch_array( $publication_menu_res ) )
		{
	?>
	<?php if( $menuData['id'] == 12 ){?>
	<li class="r_sub_menu"><a <?php if($company=="International Journals"||$company=="Domestic Journals") { ?> class="left_on" <?php } ?> href="/publications_01.php">Conferences/Journals</a>
		<ul class="left_sub_menu">
			<li <?php if($company=="International Journals") { ?> class="s_left_on" <?php } ?>><a href="/publications_01.php">International</a></li>
			<li <?php if($company=="Domestic Journals") { ?> class="s_left_on" <?php } ?>><a href="/publications_03.php">Domestic</a></li>
		</ul>
	</li>
	<?php }else if( $menuData['id'] == 11 ){?>
	<li class="r_sub_menu" ><a <?php if($company=="International Conferences" || $company=="Domestic Conferences") { ?> class="left_on" <?php } ?>href="/publications.php"><?php echo $nw1['pre'];?></a>
	</li>	
	<?php }else if( $menuData['id'] == 10 ){?>
	<li class="r_sub_menu"><a <?php if($company=="International Patents"||$company=="Domestic Patents") { ?> class="left_on" <?php } ?> href="/publications_02.php">Patents</a>
		<ul class="left_sub_menu">
			<li <?php if($company=="International Patents") { ?> class="s_left_on" <?php } ?>><a href="/publications_02.php">International</a></li>
			<li <?php if($company=="Domestic Patents") { ?> class="s_left_on" <?php } ?>><a href="/publications_05.php">Domestic</a></li>
		</ul>
	</li>
	<?php }else if( $menuData['id'] == 9 ){?>
	<li <?php if($company=="Book Chapters") { ?> class="left_on" <?php } ?>><a href="/publications_06.php">Book Chapters</a></li>
	<?php }else if( $menuData['id'] == 8 ){?>
	<li <?php if($company=="Softwares") { ?> class="left_on" <?php } ?>><a href="/publications_07.php">Softwares</a></li>
	<?php }?>
	<?php }?>
	<li <?php if($bo_table=="papers") { ?> class="left_on" <?php } ?>><a href="/bbs/board.php?bo_table=papers">Papers News</a></li>
</ul>
<?php } ?>
