<div id="sub_page">
	<div class="content">
		<div class="sub_cont">
			<div class="biosketch professor_info info mb50">
				<?php
					$prof = sql_fetch("SELECT * FROM g5_content_biopage WHERE type='introduce'");
				?>
				<div class="box left">
					<img src="<?php echo $prof['img'];?>" alt="Professor_img" onerror="this.src='/img/no_img.png'"/>
				</div>
				<?php echo $prof['content'];?>
				<!--div class="box right">
					<h4>Chang D. Yoo (유창동)</h4>
					<p>Professor<br/>
					Statistical Learning for Signal Processing lab</p>
					<ul>
						<li>School of Electrical Engineering / Department of Computer Science<br/>
							Korea Advanced Institute of Science and Technology<br/>
							291, Daehak-ro, Yuseong-gu, Daejeon 34141</li>
						<li>Tel : +82-42-350-3470</li>
						<li>Fax : +82-42-350-0559</li>
						<li>Email : <a href="mailto:cd_yoo@kaist.ac.kr">cd_yoo@kaist.ac.kr</a></li>
					</ul>
				</div-->
			</div>
			<h2 class="sub_title">Biosketch</h2>
			<?php
				$res = sql_query("SELECT * FROM g5_content_biopage WHERE type='sketch' ORDER BY seq DESC");
				while( $sketch = sql_fetch_array( $res ) ){
			?>
			<div class="bio_text_box">
				<p class="box img_area"><img src="<?php echo $sketch['img'];?>" alt="" onerror="this.src='/img/no_img.png'"/><?php echo $sketch['title'];?></p>
				<?php echo $sketch['content'];?>
			</div>
			<?php }?>
			<!--div class="bio_text_box">
				<p class="box img_area"><img src="/img/bio_02.png" alt=""/>with Alan Oppenheim</p>
				<p class="box txt_area">Dr. Yoo has been a consultant for many firms and is currently a consultant for the Korean Foundation for Advance Studies (one of the oldest and largest scholarship foundations in Korea). He is also Director of Korea Institute of Electrical Engineers (KIEE) and Director of the Acoustical Society of Korea (ASK). From March 2005 to March 2006, he was a visiting scholar to the Research Laboratory of Electronics (RLE) at MIT. In March 2015, he returned to MIT and spent another sabbatical year at RLE. He is Member of Tau Beta Pi and Sigma Xi. He was on the technical committee member of IEEE machine learning for signal processing society from 2009 to 2011. He had also served as Associated Editor of IEEE Signal Processing Letters (2011-2012), IEEE Transactions on Information Forensics and Security (2012-2013), IEEE Transactions on Audio, Speech and Language Processing (2011-2014). From Nov. 2015, he has been on the Editorial Board of the Journal of Signal Processing Systems.</p>
			</div>
			
			<div class="bio_text_box">
				<p class="box img_area"><img src="/img/bio_03.png" alt=""/>with Alex Smola</p>
				<p class="box txt_area">To this date, he has supervised 55 MS and 15 Ph.D students and is currently supervising 8 MS and 8 Ph.D students. He has taught Digital Signal Processing, Digital Speech Processing, Machine learning for a number of years. His current research interests include the application of digital signal processing and machine learning theories in multimedia processing and digital communications. Dr. Yoo was born in Bonn Germany and grew up in Pakistan, Korea, US and UK. He is married and has two sons. He enjoys various outdoor activities and occasionally runs the marathon.</p>
			</div-->
			
			<div class="bio_gallery">
				<ul>
					<?php 
						$res = sql_query("SELECT * FROM g5_content_biopage_gallery ORDER BY seq DESC");
						while( $gallery = sql_fetch_array( $res ) ){
					?>
					<li><p class="box img_area"><img src="<?php echo $gallery['img'];?>" alt="" onerror="this.src='/img/no_img.png'"/><br/><?php echo $gallery['title'];?></p></li>
					<?php }?>
					<!--li><p class="box img_area"><img src="/img/bio_05.png" alt=""/>with Ton Kalker</p></li>
					<li><p class="box img_area"><img src="/img/bio_06.png" alt=""/>with Hanna Jang</p></li>
					<li><p class="box img_area"><img src="/img/bio_07.png" alt=""/>with Tuley Adali</p></li>
					<li><p class="box img_area"><img src="/img/bio_08.png" alt=""/>with Yee Whye Teh</p></li>
					<li><p class="box img_area"><img src="/img/bio_09.png" alt=""/>with David Blei</p></li>
					<li><p class="box img_area"><img src="/img/bio_10.png" alt=""/>with Arnaud Doucet</p></li>
					<li><p class="box img_area"><img src="/img/bio_11.png" alt=""/>with Klaus-Robert Muller</p></li>
					<li><p class="box img_area"><img src="/img/bio_12.png" alt=""/>with Andrew Hamilton</p></li>
					<li><p class="box img_area"><img src="/img/bio_13.png" alt=""/>with Juergen Schmidhuber</p></li>
					<li><p class="box img_area"><img src="/img/bio_14.png" alt=""/>with David Miller and Danilo Mandic</p></li>
					<li><p class="box img_area"><img src="/img/bio_15.png" alt=""/>with Graham Quirk and Hongchul Yum</p></li>
					<li><p class="box img_area"><img src="/img/bio_16.png" alt=""/>with Tomas Mikolov</p></li>
					<li><p class="box img_area"><img src="/img/bio_17.png" alt=""/>with Elad Hazan and Gwangsu Kim</p></li-->

				</ul>
			</div>
		</div>
	</div>
</div>