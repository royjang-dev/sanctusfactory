<style>
ol {
    list-style: none;
}
::marker {
		display:none;
	}
</style>
<?php
    $type = $_GET['type'];
	if( empty( $type  ) ){ $type = "Y";}
?>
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
					<?php if( $type=='C'){?>
					<h3>International Conferences</h3>
					<?php }else if( $type=='J'){?>
					<h3>International Journals</h3>
					<?php }?>
					<!--텝시작-->
						<div class="tab_menu">
							<ul>
								<li class="second_li <?php if( $type=='Y'){echo 'active';}?>" onclick="reload_page('Y');">Years</li>
								<li class="second_li <?php if( $type=='J'){echo 'active';}?>" onclick="reload_page('J');">Jounals</li>
								<li class="second_li <?php if( $type=='C'){echo 'active';}?>" onclick="reload_page('C');">Conferences</li>
							</ul>
						</div>
						
						

					<?php 
                        // 연도 최대치와 최소치를 구한다. 
                        $max_sql = "SELECT MAX(year) AS max_year
                                    FROM (
                                        SELECT year FROM g5_publications_international_conferences
                                        UNION ALL
                                        SELECT year FROM g5_publications_international_journals
                                    ) AS combined_years;";
                        $max = sql_fetch( $max_sql );
						$max = $max['max_year'];

                        $min_sql = "SELECT MIN(year) AS max_year
                                    FROM (
                                        SELECT year FROM g5_publications_international_conferences
                                        UNION ALL
                                        SELECT year FROM g5_publications_international_journals
                                    ) AS combined_years;";
                        $min = sql_fetch( $min_sql );
						$min = $min['max_year'];

                        if( $type == 'Y' ){
                            $sql = " SELECT * FROM ( 
                                        SELECT *, 'C' as cate from g5_publications_international_conferences WHERE category = 2 
                                            UNION ALL
                                        SELECT *, 'J' as cate from g5_publications_international_journals ) AS COMBINED_YEAR ";
                            $res = sql_query( $sql ); 
                            
                            $info_arr = array();
                            while( $data = sql_fetch_array( $res ) ){
                                $info[$data['year']][] = $data;
                            }

                            for( $i=$max; $i>=$min; $i-- ){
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
											
                                    ?>
                                        <li><h5>[<?php echo $pub['cate'];?><?php echo $count;?>]<?php echo " ".$pub['title'];?></h5> <?php echo $pub['writter'];?> 
                                            <?php
                                                if( !empty( $pub['pdf'] ) || !empty( $pub['github'] ) || !empty( $pub['youtube'] ) || !empty( $pub['slide'] ) ){
                                            ?>
                                            <div class="down_btn_box">
                                                <?php if( !empty( $pub['pdf'] ) ){?>
                                                <button class="down_btn" type="button" onclick="window.open('<?php echo $pub['pdf'];?>')" ><img src="/img/pdf_icon.png" alt="pdf_down"/></button>
                                                <?php }?>
                                                <?php if( !empty( $pub['github'] ) ){?>
                                                <button class="down_btn" type="button" onclick="window.open('<?php echo $pub['github'];?>')"><img src="/img/git.png" alt="git_down"/></button>
                                                <?php }?>
                                                <?php if( !empty( $pub['youtube'] ) ){?>
                                                <button class="down_btn" type="button" onclick="window.open('<?php echo $pub['youtube'];?>')"><img src="/img/video_icon.png" alt="youtube_down"/></button>
                                                <?php }?>
                                                <?php if( !empty( $pub['slide'] ) ){?>
                                                <button class="down_btn" type="button" onclick="window.open('<?php echo $pub['slide'];?>')"><img src="/img/slide_icon.png" alt="slide_down"/></button>
                                                <?php }?>
                                            </div>
                                            <?php }?>
                                        </li>
                                    <?php $count--;} }?>
                                </ol>
					        </div>
                    <?php 
                            }
                        }
                        if( $type == "C" ){
						$sql = " SELECT *, 'C' as cate from g5_publications_international_conferences WHERE category = 2 order by `order` desc ";
						$res = sql_query( $sql );

						$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_conferences WHERE category = 2";
						$count_res = sql_fetch( $count_sql );

						$count = $count_res['cnt'];
					?>
					<div class="pub detail_text_box" style="margin-top:20px;">
						<ol>
							<?php while( $data = sql_fetch_array( $res ) ){?>	
								<li><h5>[<?php echo $data['cate'];?><?php echo $count;?>]<?php echo " ".$data['title'];?></h5> <?php echo $data['writter'];?> 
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
                    <?php }?>
                    <?php if( $type == "J" ){?>
					<!--h3>International Journals</h3-->
					<?php 
						$sql = " SELECT *, 'J' as cate from g5_publications_international_journals order by `order` desc ";
						$res = sql_query( $sql );

						$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_journals";
						$count_res = sql_fetch( $count_sql );

						$count = $count_res['cnt'];
					?>
					<div class="pub detail_text_box" style="margin-top:20px;">
						<ol>
							<?php while( $data = sql_fetch_array( $res ) ){?>	
								<li><h5>[<?php echo $data['cate'];?><?php echo $count;?>]<?php echo " ".$data['title'];?></h5> <?php echo $data['writter'];?> 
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
                    <?php }?>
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

function reload_page( char )
{
    var currentUrl = window.location.href;
    // 새로운 URL로 이동합니다.
    window.location.href = "/temp.php?type=" + char;
}

</script>

