<?php

include_once('./_common.php');

if (G5_IS_MOBILE) { 
    include_once(G5_THEME_MSHOP_PATH.'/index.php');
    return;
}

define("_INDEX_", TRUE);

// 뉴스
$news_sql = " SELECT * from g5_write_media where wr_ismain = 1 order by wr_id desc limit 0, 2";
$news_res = sql_query( $news_sql );

$paper_sql = " SELECT * from g5_write_papers where wr_ismain = 1 order by wr_id desc limit 0, 6";
$paper_res = sql_query( $paper_sql );

$banner_sql = " SELECT * from g5_shop_banner where bn_position='테마2' order by bn_order asc ";
$banner_res = sql_query( $banner_sql );

// Research Centers under U-AIM
$research_centers_res = sql_query(" SELECT * FROM g5_content_research_centers");

include_once(G5_PATH."/bbs/newwin.inc.php");
?>

<!--필요한 외부 파일-->
<!--link rel="stylesheet" href="/dist/css/uaim2.css">
<script src="/dist/jquery/uaim_2.js"></script-->
<!-- 제이쿼리 불러오기 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
 
<!-- Slick 불러오기 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">

<div id="main_visual_box" class="section">
	<div id="slider_div02" class="main_visual theme02"><!---wide(height:700px)--->
		<?php while($banner = sql_fetch_array( $banner_res ) ){?>
		<div class="visual_01 size" style="background: url('/data/banner/<?php echo $banner['bn_id'];?>')no-repeat;background-size: cover;">
			<div class="main_text">
				<div class="tit">
					<p><span><?php echo $banner['bn_text1'];?></span></p>
					<p class="margin_t"><span><?php echo $banner['bn_text2'];?></span></p>
				</div>
				<p class="text"><?php echo $banner['bn_text3'];?><br/><?php echo $banner['bn_text4'];?><br/><?php echo $banner['bn_text5'];?></p>
			</div>
		</div>
		<?php }?>
	</div><!---//wide(height:700px)--->
</div>

<div id="section01" class="section bg_color">
	<div class="content flex cont conp">
		<div class="box img_area">
			<img class="ob_img" src="<?php echo $cont['img'];?>" alt="content"/>
		</div>
		<div class="box text_area">
			<span><?php echo $cont['title'];?></span>
			<h2><?php if( $cont['title1'] ){ echo $cont['title1']."<br/>";}?>
				<?php if( $cont['title2'] ){ echo $cont['title2']."<br/>";}?>
				<?php if( $cont['title3'] ){ echo $cont['title3'];}?></h2>
			<p><?php echo $cont['content'];?></p>
			<a href="<?php echo $cont['link'];?>" class="more_btn">VIEW MORE →</a>
		</div>
	</div>
</div>

<?php if( $cont['use1'] || $cont['use2'] || $cont['use3'] ){?>
<div id="section06" class="">
	<div class="content cont">
		<div class="box_text_area">
			<ul class="img_flex2">
				<?php if( $cont['use1'] == 1 ){?>
				<li class="item2"><a href="<?php echo $cont['url1'];?>">
				<div class="list_item">
					<div class="img_area">
						<img class="ob_img" src="<?php echo $cont['img1'];?>" alt="content" title="">
					</div>
					<div class="text_area">
						<h4><?php echo $cont['txt1'];?></h4>
						<p style="margin-bottom:10px;"><?php echo $cont['description1'];?></p>
						<span>View More →</span>
					</div>
				</div>
				</a>
				</li>
				<?php }?>
				<?php if( $cont['use2'] == 1 ){?>
				<li class="item2"><a href="<?php echo $cont['url2'];?>">
				<div class="list_item">
					<div class="img_area">
						<img class="ob_img" src="<?php echo $cont['img2'];?>" alt="content">
					</div>
					<div class="text_area">
						<h4><?php echo $cont['txt2'];?></h4>
						<p style="margin-bottom:10px;"><?php echo $cont['description2'];?></p>
						<span>View More →</span>
					</div>
				</div>
				</a>
				</li>
				<?php }?>
				<?php if( $cont['use3'] == 1 ){?>
				<li class="item2"><a href="<?php echo $cont['url3'];?>"> 
				<div class="list_item">
					<div class="img_area">
						<img class="ob_img" src="<?php echo $cont['img3'];?>" alt="content" title="">
					</div>
					<div class="text_area">
						<h4><?php echo $cont['txt3'];?></h4>
						<p style="margin-bottom:10px;"><?php echo $cont['description3'];?></p>
						<span>View More →</span>
					</div>
				</div>
				</a>
				</li>
				<?php }?>
			</ul>
		</div>
	</div>
</div>
<?php }?>

<div id="section06" class="">
	<div class="content cont conp">
		<h2 class="tit" onclick="location.href='https://sanctusfactory.com/bbs/board.php?bo_table=media';">News</h2>
		<div class="box_text_area">
			<ul class="masonry img_flex">
				<?php while( $media = sql_fetch_array( $news_res ) ){?>
				<?php 
					$bffile_sql = " SELECT * from g5_board_file WHERE bo_table='media' AND wr_id=".$media['wr_id']." AND bf_no = 0 ";
					$bffile_res = sql_fetch( $bffile_sql );
				?>
				<li class="item"><a href="/bbs/board.php?bo_table=media&wr_id=<?php echo $media['wr_id'];?>">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="<?php echo '/data/file/media/'.$bffile_res['bf_file'];?>" alt="content"/>
						</div>
						<div class="text_area">
							<h4 class="text_length_h"><?php echo $media['wr_subject'];?></h4>
							<p class="text_length"><?php echo utf8_strcut(strip_tags($media['wr_content']), 48, '...'); ?></p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<?php }?>
				<?php while( $media = sql_fetch_array( $paper_res ) ){?>
				<?php 
					$bffile_sql = " SELECT * from g5_board_file WHERE bo_table='papers' AND wr_id=".$media['wr_id']." AND bf_no = 0 ";
					$bffile_res = sql_fetch( $bffile_sql );
				?>
				<li class="item"><a href="/bbs/board.php?bo_table=papers&wr_id=<?php echo $media['wr_id'];?>">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="<?php echo '/data/file/papers/'.$bffile_res['bf_file'];?>" alt="content"/>
						</div>
						<div class="text_area">
							<h4 class="text_length_h"><?php echo $media['wr_subject'];?></h4>
							<p class="text_length"><?php echo $media['wr_content'];?></p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<?php }?>
			</ul>
		</div>
	</div>
</div>


<div id="section03" class="section">
	<div class="content cont conp">
		<h2 class="tit">Research Centers under U-AIM</h2>
		<div class="box_text_area">
			<ul class="img_flex">
			<?php
				while( $research_centers = sql_fetch_array( $research_centers_res ) )
				{
			?>
				<li>
					<a href="<?php echo $research_centers['link'];?>" target="_blank">
						<div class="img_area">
							<img class="ob_img_cov" src="<?php echo $research_centers['img'];?>" onerror="this.src='/img/no_img.png';" alt="content"/>
						</div>
						<h4><?php echo $research_centers['title'];?></h4>
					</a>
				</li>
			<?php }?>
				<!--li>
					<a href="https://sites.google.com/view/vtt-ai-center/home?authuser=0" target="_blank">
						<div class="img_area">
							<img class="ob_img_cov" src="/img/img_area02.png" alt="content"/>
						</div>
						<h4>VTT-AI CENTER</h4>
					</a>
				</li>
				<li>
					<a href="http://swstarlab.kr/page/page02_02.php?c=lab39" target="_blank">
						<div class="img_area">
							<img class="ob_img_cov" src="/img/img_area03.png" alt="content"/>
						</div>
						<h4>SW STAR LAB</h4>
					</a>
				</li-->
			</ul>
		</div>
	</div>
</div>

<div id="section04" class="section hidden">
	<div class="content cont pt100">
		<h2 class="tit">Recently Accepted Papers</h2>
		
		<div class="box_text_area conp_wpj">
			<ul class="img_flex">
				<?php 
					$ii = 1;
					while( $paper = sql_fetch_array( $paper_res ) ){
				?>
				<?php 
					$bffile_sql = " SELECT * from g5_board_file WHERE bo_table='papers' AND wr_id=".$paper['wr_id']." AND bf_no = 0 ";
					$bffile_res = sql_fetch( $bffile_sql );
				?>
				<li><a href="/bbs/board.php?bo_table=papers&wr_id=<?php echo $paper['wr_id'];?>">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="<?php echo '/data/file/papers/'.$bffile_res['bf_file'];?>" alt="content"/>
						</div>
						<div class="text_area">
							<h4 class="text_length"><?php echo $paper['wr_subject'];?></h4>
							<p class="text_length_2"><?php echo $paper['wr_content'];?></p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<?php 
					$ii++;
					}
				?>
			</ul>
		</div>
	</div>
</div>

<div id="section01" class="section bg_color">
	<div class="content cont conp">
		<div class="box text_area">
			<h2><?php echo $article['title'];?></h2>
			<?php if( !empty( $article['title1'] ) ){?><p><?php echo $article['title1'];?></p><?php }?>
			<?php if( !empty( $article['title2'] ) ){?><p><?php echo $article['title2'];?></p><?php }?>
			<?php if( !empty( $article['title3'] ) ){?><p><?php echo $article['title3'];?></p><?php }?>
			<a href="<?php echo $article['link'];?>" class="more_btn">VIEW MORE →</a>
		</div>
	</div>
</div>

<div id="section05" class="section theme01 bg_black">
	<div class="content cont conp">
		<ul class="uaim_menu_map">
			<li><a href="/family.php">Family</a>
				<ul class="uaim_sub_menu">
					<li><a href="/family.php">Professor</a></li>
					<li><a href="/family_01.php">Research Associate Professor</a></li>
					<li><a href="/family_02.php">Members</a></li>
					<li><a href="/family_03.php">Visiting Students</a></li>
					<li><a href="/family_04.php">Alumni</a></li>
					<li><a href="/bbs/board.php?bo_table=activity">Activity</a></li>
				</ul>
			</li>
			<li><a href="/research.php">Research</a>
				<ul class="uaim_sub_menu">
					<li><a href="/research.php">Research Areas</a></li>
					<li><a href="/bbs/board.php?bo_table=project">Projects</a></li>
					<li><a href="/bbs/board.php?bo_table=demovideo">Demo Videos</a></li>
					<li><a href="/research_01.php">Related Links</a></li>
					<li><a href="/research_02.php">Software</a></li>
				</ul>
			</li>
			<li><a href="/publications.php">Publications</a>
				<ul class="uaim_sub_menu">
					<li><a href="/publications.php">International Conferences</a></li>
					<li><a href="/publications_04.php">Domestic Conferences</a></li>
					<li><a href="/publications_01.php">International Journals</a></li>
					<li><a href="/publications_03.php">Domestic Journals</a></li>
					<li><a href="/publications_02.php">International Patents</a></li>
					<li><a href="/publications_05.php">Domestic Patents</a></li>
					<li><a href="/publications_06.php">Book Chapters</a></li>
					<li><a href="/publications_07.php">Softwares</a></li>
				</ul>
			</li>
			<li><a href="/bbs/board.php?bo_table=media">Media</a></li>
			<li><a href="/lectures.php">Lectures</a></li>
			<li><a href="https://slsp.kaist.ac.kr/wiki/" target="_blank">Intranet</a></li>
		</ul>
	</div>
</div>

<?php
include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
?>
<script src="/js/masonry.pkgd.js"></script>

<script>
$(document).ready(function() { 
	$('.grid').masonry({
	  // options
	  itemSelector: '.grid-item',
	  columnWidth: 150, 
	});
});
</script>