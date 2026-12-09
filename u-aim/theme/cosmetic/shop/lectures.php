<div id="sub_page">
	<div class="sub_bg">
		<div>
			<h2><?php echo $g5['title'] ?></h2>
			<span>Home - <?php echo $g5['title'] ?></span>
		</div>
	</div>
	<div class="content">
		<?php 
			$uaim_content = get_uaim_content('lectures');
			echo $uaim_content;
		?>
	</div>
</div>