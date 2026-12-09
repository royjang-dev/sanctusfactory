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
			<h2 class="sub_title">Major AI Publication</h2>	
			<!--h3>Major AI Conferences</h3-->
			<?php 
				// 연도 최대치와 최소치를 구한다. 
				$max_sql = "SELECT MAX(year) AS max_year FROM g5_publications_international_conferences  WHERE category = 1 OR  category = 3";
				$max = sql_fetch( $max_sql );
				$max = $max['max_year'];

				$min_sql = "SELECT MIN(year) AS max_year FROM g5_publications_international_conferences  WHERE category = 1  OR  category = 3";
				$min = sql_fetch( $min_sql );
				$min = $min['max_year'];

				$sql = " SELECT * from g5_publications_international_conferences WHERE category = 1  OR  category = 3 order by `order` desc ";
				$res = sql_query( $sql );

				$info_arr = array();
				while( $data = sql_fetch_array( $res ) ){
					$info[$data['year']][] = $data;
				}

				$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_conferences WHERE category = 1";
				$count_res = sql_fetch( $count_sql );

				$count1 = $count_res['cnt']; $count1--;

				$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_conferences WHERE category = 3";
				$count_res = sql_fetch( $count_sql );

				$count2 = $count_res['cnt'];

				 for( $i=$max; $i>=$min; $i-- ) {
                               $count = count( $info[$i] );
										if( $count > 0 ){
			?>
							<div class="s_title">
                                <h3><?php echo $i;?></h3>
                            </div>
							<?php }?>
			<div class="pub detail_text_box">
				<ol>
					<?php 
						$count = count( $info[$i] );
						if( $count > 0 ){
						foreach( $info[$i] as $pub ){                  
							if( $pub['category'] == 1 ){ $char = "C"; $count_all = $count1; $count1--;}else{ $char = "J"; $count_all = $count2; $count2--;}
					?>
						<li class="pub-item">
							<div class="pub-header">
								<h5>[<?php echo $char.$count_all;?>]<?php echo " ".$pub['title'];?></h5> 
								<?php
									if( !empty( $pub['pdf_link'] ) ){ $pub['pdf'] = $pub['pdf_link']; }
									if( !empty( $pub['text1'] ) || !empty( $pub['github'] ) || !empty( $pub['youtube'] ) || !empty( $pub['slide'] ) ){
								?>
								<div>
									<?php if( !empty( $pub['text1'] ) ){?>
									<div class="tag1" style="background:<?php echo $pub['background1'];?>;color:<?php echo $pub['color1'];?>;"><?php echo $pub['text1'];?></div>
									<?php }?>
									<?php if( !empty( $pub['text2'] ) ){?>
									<div class="tag2" style="background:<?php echo $pub['background2'];?>;color:<?php echo $pub['color2'];?>;"><?php echo $pub['text2'];?></div>
									<?php }?>
									<?php if( !empty( $pub['text3'] ) ){?>
									<div class="tag3" style="background:<?php echo $pub['background3'];?>;color:<?php echo $pub['color3'];?>;"><?php echo $pub['text3'];?></div>
									<?php }?>
									<?php if( !empty( $pub['text4'] ) ){?>
									<div class="tag3" style="background:<?php echo $pub['background4'];?>;color:<?php echo $pub['color4'];?>;"><?php echo $pub['text4'];?></div>
									<?php }?>
									<?php if( !empty( $pub['text5'] ) ){?>
									<div class="tag3" style="background:<?php echo $pub['background5'];?>;color:<?php echo $pub['color5'];?>;"><?php echo $pub['text5'];?></div>
									<?php }?>
									<?php if( !empty( $pub['text6'] ) ){?>
									<div class="tag1" style="background:<?php echo $pub['background6'];?>;color:<?php echo $pub['color6'];?>;"><?php echo $pub['text6'];?></div>
									<?php }?>
								</div>
								<?php }?>
							</div>
							<?php echo $pub['writter'];?> 
							<?php
								if( !empty( $pub['pdf'] ) || !empty( $pub['github'] ) || !empty( $pub['youtube'] ) || !empty( $pub['slide'] ) ){
							?>
							<div class="down_btn_box" >
								<?php if( !empty( $pub['pdf'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['pdf'];?>')" >PDF</button>
								<?php }?>
								<?php if( !empty( $pub['github'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['github'];?>')">GITHUB</button>
								<?php }?>
								<?php if( !empty( $pub['youtube'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['youtube'];?>')">YOUTUBE</button>
								<?php }?>
								<?php if( !empty( $pub['slide'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['slide'];?>')">SLIDE</button>
								<?php }?>
								<?php if( !empty( $pub['openriview'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['openriview'];?>')">OPENRIVIEW</button>
								<?php }?>
								<?php if( !empty( $pub['project'] ) ){?>
								<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['project'];?>')">PROJECT</button>
								<?php }?>
							</div>
							<?php }?>								
							
						</li>
					<?php $count--;} }?>
				</ol>
			</div>
			<?php }?>
		</div>
</div></div>
	</div>
</div>