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
			<h3>Enrollment</h3>
			<?php 
				$sql = " SELECT * from g5_publications_international_patents order by `order` desc ";
				$res = sql_query( $sql );
			?>
			<div class="pub detail_text_box">
				<ol>			
					<?php while( $data = sql_fetch_array( $res ) ){?>	
						<li class="pub-item">
							<div class="pub-header">
								<h5><?php if( !empty( $data['cate'] ) ){?>[<?php echo $data['cate'];?><?php 
									if( $data['cate'] == 'C' ){
										echo $count_c;
										$count_c--;
									}else if( $data['cate'] == 'J' ){
										echo $count_j;
										$count_j--;
									}
									// echo $count;
								?>]<?php } ?><?php echo " ".$data['title'];?></h5> 
								<?php
									if( !empty( $data['pdf_link'] ) ){ $data['pdf'] = $data['pdf_link']; }
									if( !empty( $data['text1'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
								?>
								<div>
									<?php if( !empty( $data['text1'] ) ){?>
									<div class="tag1" style="background:<?php echo $data['background1'];?>;color:<?php echo $data['color1'];?>;"><?php echo $data['text1'];?></div>
									<?php }?>
									<?php if( !empty( $data['text2'] ) ){?>
									<div class="tag2" style="background:<?php echo $data['background2'];?>;color:<?php echo $data['color2'];?>;"><?php echo $data['text2'];?></div>
									<?php }?>
									<?php if( !empty( $data['text3'] ) ){?>
									<div class="tag3" style="background:<?php echo $data['background3'];?>;color:<?php echo $data['color3'];?>;"><?php echo $data['text3'];?></div>
									<?php }?>
									<?php if( !empty( $data['text4'] ) ){?>
									<div class="tag3" style="background:<?php echo $data['background4'];?>;color:<?php echo $data['color4'];?>;"><?php echo $data['text4'];?></div>
									<?php }?>
									<?php if( !empty( $data['text5'] ) ){?>
									<div class="tag3" style="background:<?php echo $data['background5'];?>;color:<?php echo $data['color5'];?>;"><?php echo $data['text5'];?></div>
									<?php }?>
									<?php if( !empty( $data['text6'] ) ){?>
									<div class="tag1" style="background:<?php echo $data['background6'];?>;color:<?php echo $data['color6'];?>;"><?php echo $data['text6'];?></div>
									<?php }?>
								</div>
								<?php }?>
							</div>												
							<?php echo $data['writter'];?> 
							<?php
								if( !empty( $data['pdf_link'] ) ){ $data['pdf'] = $data['pdf_link']; }
								if( !empty( $data['pdf'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
							?>
							<div class="down_btn_box" >
								<?php if( !empty( $data['pdf'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['pdf'];?>')" >PDF</button>
								<?php }?>
								<?php if( !empty( $data['github'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['github'];?>')">GITHUB</button>
								<?php }?>
								<?php if( !empty( $data['youtube'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['youtube'];?>')">YOUTUBE</button>
								<?php }?>
								<?php if( !empty( $data['slide'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['slide'];?>')">SLIDE</button>
								<?php }?>
								<?php if( !empty( $data['openriview'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['openriview'];?>')">OPENRIVIEW</button>
								<?php }?>
								<?php if( !empty( $data['project'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $data['project'];?>')">PROJECT</button>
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