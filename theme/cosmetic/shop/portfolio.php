<?php
	include_once('./_common.php');
?>
<!----------------- HTML 코드 내역------------------->

<script>
    $(function(){
        $('.pc_header').addClass('on')
    })
</script>


<div class="sub">
    <div class="topimg">
        <img src="/img/portfolio.png" alt=""/>
        <p>Portfolio</p>
    </div>
	<div class="cont conp">
		<h2 class="title" data-aos="fade-up" data-aos-duration="1000">
			켄지스의
			<strong class="bold line">프로젝트</strong>
		</h2>
		<p class="text" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">켄지스의 프로젝트를 소개합니다</p>

		<div class="portfolio">
			<ul data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
				<li>
					<a href="./portfolio_detail.php">
						<img src="../../../img/main06_1.png" alt=""/>
						<p class="logo"><img src="/img/kyu.svg" alt=""/></p>
						<p class="text">zoom 을 이용한 온라인교육 및 미팅 솔루션</p>
					</a>
				</li>
				<li>
					<a href="#">
						<img src="../../../img/main06_2.png" alt=""/>
						<p class="logo"><img src="/img/kaist.svg" alt=""/></p>
						<p class="text">동영상을 이용한 온라인 교육, 게시판을 이용한 커뮤니티</p>
					</a>
				</li>
				<li>
					<a href="#">
						<img src="../../../img/main06_3.png" alt=""/>
						<p class="logo circle"><img src="/img/saintpaul.png" alt=""/></p>
						<p class="text">zoom 을 이용한 온라인교육 및 미팅 솔루션</p>
					</a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div class="want-store">
    <a href="javascript:void(0)">
        <span class="hover">프로젝트 문의하기</span>
        <span><img src="/img/letter.png" alt="" style="margin-left:-7px"/></span> 
        <img src="/img/ic_arrow.png" alt=""/>
    </a>
</div>

<!----------------- HTML 코드 내역------------------->