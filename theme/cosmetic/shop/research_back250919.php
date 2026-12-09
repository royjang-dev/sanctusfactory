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
					<div class="text_wrap">
						<div class="box img">
							<img src="http://sanctusfactory.com/data/editor/2307/25d8c7e073eec51602f4b74444ce8434_1690093006_3714.JPG" height="140" title="25d8c7e073eec51602f4b74444ce8434_1690093006_3714.JPG" alt="25d8c7e073eec51602f4b74444ce8434_1690093006_3714.JPG"><br style="clear:both;"><br></div>
						<div class="box txt">
							<h3><?php echo $nw2['pre'];?></h3>
							<?php
								$res_machine_learning = sql_query("SELECT * from c_machine_learning order by seq desc");
							?>
							<ul>
								<?php while($cont=sql_fetch_array($res_machine_learning)){?>
								<li><?php if(!empty($cont['content'])){?><a href="/research_detail.php?ttl=c_machine_learning&id=<?php echo $cont['id'];?>"><?php }?><?php echo $cont['title'];?><?php if(!empty($cont['content'])){?></a><?php }?> </li>
								<?php }?>								
							</ul>
						</div>
					</div>
					<div class="text_wrap">
						<div class="box img"><img src="http://sanctusfactory.com/data/editor/2403/96cba87668276f7579da95b16711702d_1710944724_4873.png" title="96cba87668276f7579da95b16711702d_1710944724_4873.png" alt="96cba87668276f7579da95b16711702d_1710944724_4873.png"><br style="clear:both;"></div>
						<div class="box txt">
							<h3>Computer Vision</h3>
							<?php
								$res_computer_vision = sql_query("SELECT * from computer_vision order by seq desc");
							?>
							<ul>
								<?php while($cont=sql_fetch_array($res_computer_vision)){?>
								<li><?php if(!empty($cont['content'])){?><a href="/research_detail.php?ttl=computer_vision&id=<?php echo $cont['id'];?>"><?php }?><?php echo $cont['title'];?><?php if(!empty($cont['content'])){?></a><?php }?> </li>
								<?php }?>
							</ul></div>
					</div>
					<div class="text_wrap">
						<div class="box img">
							<img src="http://sanctusfactory.com/data/editor/2307/f5fdec1901f6c688473d9959524f39f7_1690260283_7396.jpeg" height="140" title="f5fdec1901f6c688473d9959524f39f7_1690260283_7396.jpeg" alt="f5fdec1901f6c688473d9959524f39f7_1690260283_7396.jpeg"><br></div>
						<div class="box txt">
							<h3>Language Model</h3>
							<?php
								$res_language_model = sql_query("SELECT * from c_language_model order by seq desc");
							?>
							<ul>
								<?php while($cont=sql_fetch_array($res_language_model)){?>
								<li><?php if(!empty($cont['content'])){?><a href="/research_detail.php?ttl=c_language_model&id=<?php echo $cont['id'];?>"><?php }?><?php echo $cont['title'];?><?php if(!empty($cont['content'])){?></a><?php }?> </li>
								<?php }?>
							</ul></div>
					</div>
					<div class="text_wrap">
						<div class="box img">
							<img src="/img/re_04.png" alt="info_img"></div>
						<div class="box txt">
							<h3>Speech/Audio Processing</h3>
							<?php
								$res_speech_processing = sql_query("SELECT * from c_speech_processing order by seq desc");
							?>
							<ul>
								<?php while($cont=sql_fetch_array($res_speech_processing)){?>
								<li><?php if(!empty($cont['content'])){?><a href="/research_detail.php?ttl=c_speech_processing&id=<?php echo $cont['id'];?>"><?php }?><?php echo $cont['title'];?><?php if(!empty($cont['content'])){?></a><?php }?> </li>
								<?php }?>
							</ul></div>
					</div>

					
					<div class="text_wrap">
						<div class="box img">
							<img src="http://sanctusfactory.com/data/editor/2307/f5fdec1901f6c688473d9959524f39f7_1690260281_829.jpeg" height="140" title="f5fdec1901f6c688473d9959524f39f7_1690260281_829.jpeg" alt="f5fdec1901f6c688473d9959524f39f7_1690260281_829.jpeg"><br style="clear:both;"></div>
						<div class="box txt">
							<h3>Reinforcement Learning</h3>
							<?php
								$res_reinforcement_learning = sql_query("SELECT * from c_reinforcement_learning order by seq desc");
							?>
							<ul>
								<?php while($cont=sql_fetch_array($res_reinforcement_learning)){?>
								<li><?php if(!empty($cont['content'])){?><a href="/research_detail.php?ttl=c_reinforcement_learning&id=<?php echo $cont['id'];?>"><?php }?><?php echo $cont['title'];?><?php if(!empty($cont['content'])){?></a><?php }?> </li>
								<?php }?>
							</ul></div>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>