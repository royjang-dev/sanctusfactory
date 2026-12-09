<div id="sub_page">
	<div class="content">
		<?php
			$data = sql_fetch("SELECT * from g5_research_section_item WHERE id=".$id);
			// echo "SELECT * from ".$ttl." WHERE id=".$id;
			$cate = sql_fetch("SELECT * from g5_research_section WHERE id=".$data['cate']);
		?>
		<div class="sub_cont">
			<h2 class="sub_title"><?php echo $cate['title'];?></h2>	
			<?php echo $data['content'];?>
		</div>
	</div>
</div>