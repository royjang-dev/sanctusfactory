<?php
include_once('./_common.php');

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/index.php');
    return;
}

define("_INDEX_", TRUE);
?>

<!--필요한 외부 파일-->
<!--link rel="stylesheet" href="/dist/css/uaim2.css">
<script src="/dist/jquery/uaim_2.js"></script-->
<!-- 제이쿼리 불러오기 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
 
<!-- Slick 불러오기 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">

<div id="main_visual_box" class="section">
	<div id="slider_div02" class="main_visual theme02" style="background: url('/img/main_visual01.png')no-repeat;background-size: cover;"><!---wide(height:700px)--->
		<div class="visual_01 size">
			<div class="main_text">
				<div class="tit">
					<p><span>Artificial Intelligence</span></p>
					<p class="margin_t"><span>Machine Learning Lab.</span></p>
				</div>
				<p class="text">was established under the guidance of Professor Chang D. Yoo at KAIST.<br/>Artificial Intelligence & Machine Learning Lab.</p>
			</div>
		</div>
	</div><!---//wide(height:700px)--->
</div>

<div id="section04" class="section">
	<div class="content cont conp">
		<h2 class="tit">Recently Accepted Papers</h2>
		<p class="tit_p">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
		<div class="box_text_area">
			<ul class="img_flex">
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area05.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
			</ul>
			<ul class="img_flex">
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area05.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div id="section01" class="section bg_color">
	<div class="content flex cont conp">
		<div class="box img_area">
			<img class="ob_img" src="/img/content_img.png" alt="content"/>
		</div>
		<div class="box text_area">
			<span>Lorem ipsum</span>
			<h2>Over 20 Years of Experience. <br/>
				We’ll Ensure You Always Get the <br/>
				Best Results.</h2>
			<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusm
				od tempor incididunt ut labore et dolore magna aliqua. Neque conval
				lis a cras semper auctor neque vitae tempus.
				Est placerat in egestas erat imperdiet sed do eiusmod tempssa.</p>
			<a href="" class="more_btn">VIEW MORE →</a>
		</div>
	</div>
</div>
	
<div id="section03" class="section">
	<div class="content cont conp">
		<h2 class="tit">Research Centers under U-AIM</h2>
		<div class="box_text_area">
			<ul class="img_flex">
				<li>
					<a href="">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area01.png" alt="content"/>
						</div>
						<!--div class="cover">
							<em><i class="xi-plus-thin"></i></em>
							<p>READ MORE</p>
						</div-->
						<h4>AI FRIRNESS CENTER</h4>
						<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
						<a href="">READ MORE →</a>
					</a>
				</li>
				<li>
					<a href="">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area02.png" alt="content"/>
						</div>
						<!--div class="cover">
							<em><i class="xi-plus-thin"></i></em>
							<p>READ MORE</p>
						</div-->
						<h4>VTT-AI CENTER</h4>
						<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
						<a href="">READ MORE →</a>
					</a>
				</li>
				<li>
					<a href="">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area03.png" alt="content"/>
						</div>
						<!--div class="cover">
							<em><i class="xi-plus-thin"></i></em>
							<p>READ MORE</p>
						</div-->
						<h4>SW STAR LAB</h4>
						<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
						<a href="">READ MORE →</a>
					</a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div id="section04" class="section theme01 bg_color">
	<div class="content cont conp">
		<h2 class="tit">Recently Accepted Papers</h2>
		<p class="tit_p">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
		<div class="box_text_area">
			<ul class="img_flex">
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area05.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				<li><a href="">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="/img/img_area04.png" alt="content"/>
						</div>
						<div class="text_area">
							<h4>Laboratory services</h4>
							<p>Lorem ipsum dolor sit amet elit adipisci
								ng sed do eiusmod temscing sed do eius
								m por incididnt labore.</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div id="section05" class="section theme01 bg_black">
	<div class="content cont conp">
		<ul class="uaim_menu_map">
			<li><a href="">Family</a>
				<ul class="uaim_sub_menu">
					<li><a href="">Professor</a></li>
					<li><a href="">Research Associate Professor</a></li>
					<li><a href="">Postdoc</a></li>
					<li><a href="">Ph.D Course</a></li>
					<li><a href="">MS Course</a></li>
					<li><a href="">Visiting Students</a></li>
					<li><a href="">Alumni</a></li>
					<li><a href="">Activity</a></li>
				</ul>
			</li>
			<li><a href="">Research</a>
				<ul class="uaim_sub_menu">
					<li><a href="">Research Areas</a></li>
					<li><a href="">Projects</a></li>
					<li><a href="">Demo Videos</a></li>
					<li><a href="">Related Links</a></li>
					<li><a href="">Software</a></li>
				</ul>
			</li>
			<li><a href="">Publications</a>
				<ul class="uaim_sub_menu">
					<li><a href="">International Conferences</a></li>
					<li><a href="">International Journals</a></li>
					<li><a href="">International Patents</a></li>
					<li><a href="">Domestic Journals</a></li>
					<li><a href="">Domestic Conferences</a></li>
					<li><a href="">Domestic Patents</a></li>
					<li><a href="">Book Chapters</a></li>
					<li><a href="">Softwares</a></li>
				</ul>
			</li>
			<li><a href="">Lectures</a></li>
			<li><a href="">Wiki</a></li>
		</ul>
	</div>
</div>

<?php
include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
?>