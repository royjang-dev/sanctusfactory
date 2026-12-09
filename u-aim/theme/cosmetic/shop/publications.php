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
			<h2 class="sub_title"><?php echo $g5['sub_title'] ?></h2>	
			<h3>Major AI Conferences</h3>
			<?php 
				$sql = " SELECT * from g5_publications_international_conferences WHERE category = 1 order by `order` desc ";
				$res = sql_query( $sql );
			?>
			<div class="pub detail_text_box">
				<ol>
					<?php while( $data = sql_fetch_array( $res ) ){?>	
						<li><h5><?php echo $data['title'];?></h5> <?php echo $data['writter'];?> 
							<?php
								if( !empty( $data['pdf'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
							?>
							<div class="down_btn_box">
								<?php if( !empty( $data['pdf'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['pdf'];?>')" ><img src="<?php echo $icon1;?>" alt="pdf_down"/></button>
								<?php }?>
								<?php if( !empty( $data['github'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['github'];?>')"><img src="<?php echo $icon2;?>" alt="git_down"/></button>
								<?php }?>
								<?php if( !empty( $data['youtube'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['youtube'];?>')"><img src="<?php echo $icon3;?>" alt="youtube_down"/></button>
								<?php }?>
								<?php if( !empty( $data['slide'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['slide'];?>')"><img src="<?php echo $icon4;?>" alt="slide_down"/></button>
								<?php }?>
							</div>
							<?php }?>
						</li>					
					<?php }?>
				</ol>
			</div>
			<h3>International Conferences</h3>
			<?php 
				$sql = " SELECT * from g5_publications_international_conferences WHERE category = 2 order by `order` desc ";
				$res = sql_query( $sql );
			?>
			<div class="pub detail_text_box">
				<ol>
					<?php while( $data = sql_fetch_array( $res ) ){?>	
						<li><h5><?php echo $data['title'];?></h5> <?php echo $data['writter'];?> 
							<?php
								if( !empty( $data['pdf'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
							?>
							<div class="down_btn_box">
								<?php if( !empty( $data['pdf'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['pdf'];?>')" ><img src="<?php echo $icon1;?>" alt="pdf_down"/></button>
								<?php }?>
								<?php if( !empty( $data['github'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['github'];?>')"><img src="<?php echo $icon2;?>" alt="git_down"/></button>
								<?php }?>
								<?php if( !empty( $data['youtube'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['youtube'];?>')"><img src="<?php echo $icon3;?>" alt="youtube_down"/></button>
								<?php }?>
								<?php if( !empty( $data['slide'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['slide'];?>')"><img src="<?php echo $icon4;?>" alt="slide_down"/></button>
								<?php }?>
							</div>
							<?php }?>
						</li>					
					<?php }?>
				</ol>
			</div>
		</div>
</div></div>
	</div>
</div>