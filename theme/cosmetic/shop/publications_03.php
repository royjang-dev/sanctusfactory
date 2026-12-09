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
			<h3>Domestic Conferences</h3>
			<?php 
				$sql = " SELECT * from g5_publications_domestic_conferences order by `order` desc ";
				$res = sql_query( $sql );

				$count_sql = " SELECT COUNT(*) as cnt from g5_publications_domestic_conferences ";
				$count_res = sql_fetch( $count_sql );

				$count = $count_res['cnt'];
			?>
			<div class="pub detail_text_box">
				<ol class="kor_text">
					<?php while( $data = sql_fetch_array( $res ) ){?>	
						<li><h5>[C<?php echo $count;?>]<?php echo " ".$data['title'];?></h5> <?php echo $data['writter'];?>	</li>					
					<?php $count--;}?>
				</ol>
			</div>
			<h3>Domestic Journals</h3>
			<?php 
				$sql = " SELECT * from g5_publications_domestic_journals order by `order` desc ";
				$res = sql_query( $sql );

				$count_sql = " SELECT COUNT(*) as cnt from g5_publications_domestic_journals ";
				$count_res = sql_fetch( $count_sql );

				$count = $count_res['cnt'];
			?>
			<div class="pub detail_text_box">
				<ol class="kor_text">
					<?php while( $data = sql_fetch_array( $res ) ){?>	
						<li><h5>[J<?php echo $count;?>]<?php echo " ".$data['title'];?></h5> <?php echo $data['writter'];?>	</li>					
					<?php $count--;}?>
				</ol>
			</div>
		</div>
		</div>
		</div>
	</div>
</div>