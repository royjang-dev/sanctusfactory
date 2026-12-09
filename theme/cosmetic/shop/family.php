<div id="sub_page">
	<div class="sub_bg">
		<div>
			<h2><?php echo $g5['title'] ?></h2>
			<span><?php echo $g5['title'] ?> - <?php echo $g5['sub_title'] ?></span>
		</div>
	</div>
	
	<div class="content">
		<div class="sub_cont">
			
			<div class="float_box">
				<div class="fl_left">
					<?php include(G5_THEME_SHOP_PATH.'/left_menu.php'); ?>
				</div>
				<?php
					$sql = " SELECT * from g5_professor WHERE l_id= 1 ";
					$it = sql_fetch($sql);

					$sql = " SELECT * from g5_professor_pdf WHERE id= 1 ";
					$nw = sql_fetch($sql);
				?>
				<div class="fl_right"><h2 class="sub_title"><?php echo $g5['sub_title'] ?></h2>
					<div>
						<img src="<?php echo $it['l_theme1_logo']; ?>" width="350" height="350" title="" alt="">
					</div>
					<div class="box right">
						<h4><br></h4><h4>Chang D. Yoo (유창동)</h4>
						<div class="text_link">
							<a href="/family2.php" target="_blank" rel="noreferrer noopener">Bio Page</a>
							<?php if( !empty( $nw['pdf_file'] ) ){?>
							<a href="<?php echo "/data/professor/".$nw['pdf_file'];?>" target="_blank" rel="nofollow noreferrer noopener">CV</a>
							<?php }else if( !empty( $nw['pdf_link'] ) ){?>
							<a href="<?php echo $nw['pdf_link'];?>" target="_blank" rel="nofollow noreferrer noopener">CV</a>
							<?php }else{?>
							<a>CV</a>
							<?php }?>
						</div>
						<?php 
							$uaim_content = get_uaim_content('professor');
							echo $uaim_content;
						?>
				</div>
			</div>
		</div>
	</div>
</div>