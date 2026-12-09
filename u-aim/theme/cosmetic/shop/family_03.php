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
			
				<div class="fl_right"><h2 class="sub_title"><?php echo $g5['sub_title'] ?></h2>		
					<?php 
						$uaim_content = get_uaim_content('visiting_students');
						echo $uaim_content;
					?>
				</div>
			</div>
		</div>
	</div>
</div>