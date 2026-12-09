<style>
ol {
    list-style: none;
}
::marker {
		display:none;
	}
</style>
<div id="sub_page">
	<div class="sub_bg">
		<div>
			<h2><?php echo $g5['title'] ?></h2>
			<span><?php echo $g5['title'] ?> - <?php echo $g5['sub_title'] ?></span>
		</div>
	</div>
	<div class="content">
		<div class="top_menu">
			<?php include(G5_THEME_SHOP_PATH.'/sub_topmenu.php'); ?>
		</div>
		<div class="sub_cont">
			<div class="float_box">
				<div class="fl_left">
					<?php include(G5_THEME_SHOP_PATH.'/left_menu.php'); ?>
				</div>
				<div class="fl_right">
					<h2 class="sub_title">Conferences/Journals</h2>
					<h3>International Conferences</h3>
					<!--텝시작-->
						<div class="tab_menu">
							<ul>
								<li class="second_li active">Years</li>
								<li class="second_li">Jounals</li>
								<li class="second_li">Conferences</li>
							</ul>
						</div>
						
						<div class="s_title">
							<h3>2023</h3>
						</div>

					<?php 
						$sql = " SELECT * from g5_publications_international_conferences WHERE category = 2 order by `order` desc ";
						$res = sql_query( $sql );

						$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_conferences WHERE category = 2";
						$count_res = sql_fetch( $count_sql );

						$count = $count_res['cnt'];
					?>
					<div class="pub detail_text_box">
						<ol>
							<?php while( $data = sql_fetch_array( $res ) ){?>	
								<li><h5>[C<?php echo $count;?>]<?php echo " ".$data['title'];?></h5> <?php echo $data['writter'];?> 
									<?php
										if( !empty( $data['pdf'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
									?>
									<div class="down_btn_box">
										<?php if( !empty( $data['pdf'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['pdf'];?>')" ><img src="/img/pdf_icon.png" alt="pdf_down"/></button>
										<?php }?>
										<?php if( !empty( $data['github'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['github'];?>')"><img src="/img/git.png" alt="git_down"/></button>
										<?php }?>
										<?php if( !empty( $data['youtube'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['youtube'];?>')"><img src="/img/video_icon.png" alt="youtube_down"/></button>
										<?php }?>
										<?php if( !empty( $data['slide'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['slide'];?>')"><img src="/img/slide_icon.png" alt="slide_down"/></button>
										<?php }?>
									</div>
									<?php }?>
								</li>					
							<?php $count--; }?>
						</ol>
					</div>
					<h3>International Journals</h3>
					<?php 
						$sql = " SELECT * from g5_publications_international_journals order by `order` desc ";
						$res = sql_query( $sql );

						$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_journals";
						$count_res = sql_fetch( $count_sql );

						$count = $count_res['cnt'];
					?>
					<div class="pub detail_text_box">
						<ol>
							<?php while( $data = sql_fetch_array( $res ) ){?>	
								<li><h5>[J<?php echo $count;?>]<?php echo " ".$data['title'];?></h5> <?php echo $data['writter'];?> 
									<?php
										if( !empty( $data['pdf'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
									?>
									<div class="down_btn_box">
										<?php if( !empty( $data['pdf'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['pdf'];?>')" ><img src="/img/pdf_icon.png" alt="pdf_down"/></button>
										<?php }?>
										<?php if( !empty( $data['github'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['github'];?>')"><img src="/img/git.png" alt="git_down"/></button>
										<?php }?>
										<?php if( !empty( $data['youtube'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['youtube'];?>')"><img src="/img/video_icon.png" alt="youtube_down"/></button>
										<?php }?>
										<?php if( !empty( $data['slide'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['slide'];?>')"><img src="/img/slide_icon.png" alt="slide_down"/></button>
										<?php }?>
									</div>
									<?php }?>
								</li>					
							<?php $count--;}?>
						</ol>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	
$(document).ready(function(){

$('.second_li').click(function() {
		$('.second_li').removeClass('active');
		$(this).addClass('active');
		
		$('.history2').hide();
		$('#' + $(this).attr('id') + '_page').show();
	});

});

</script>

