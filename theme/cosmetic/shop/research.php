<?php
	$sql2 = "SELECT * FROM g5_name WHERE id = 2";
	$nw2 = sql_fetch( $sql2 );
?>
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
				<div class="fl_right"><h2 class="sub_title"></h2>
					<?php
						$cates = sql_query("SELECT * FROM g5_research_section order by serial DESC");
						while( $cate = sql_fetch_array( $cates ) ){
					?>
					<div class="text_wrap">
						<div class="box img">
							<img src="<?php echo $cate['thumbnail'];?>" height="140" title="<?php echo $cate['thumbnail'];?>" alt="<?php echo $cate['thumbnail'];?>"><br style="clear:both;"><br></div>
						<div class="box txt">
							<h3><?php echo $cate['title'];?></h3>
							<?php
								$res_machine_learning = sql_query("SELECT * from g5_research_section_item WHERE cate=".$cate['id']." order by serial desc");
							?>
							<ul>
								<?php while($cont=sql_fetch_array($res_machine_learning)){?>
								<li><?php if(!empty($cont['content'])){?><a href="/research_detail.php?ttl=c_machine_learning&id=<?php echo $cont['id'];?>"><?php }?><?php echo $cont['title'];?><?php if(!empty($cont['content'])){?></a><?php }?> </li>
								<?php }?>								
							</ul>
						</div>
					</div>
					<?php }?>					
				</div>
			</div>
		</div>
	</div>
</div>