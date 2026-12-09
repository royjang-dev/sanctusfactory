<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
    return;
}

if( 0 ){//$theme > 1 ){
	include_once(G5_THEME_SHOP_PATH.'/shop.tail_'.$theme.'.php');
	return;
}

$admin = get_admin("super");

// 사용자 화면 우측과 하단을 담당하는 페이지입니다.
// 우측, 하단 화면을 꾸미려면 이 파일을 수정합니다.
?>

<div class="footer">
    <div class="cont ft_info conp_wpj">
        <div class="box">
            <ul>
                <li>Address. LG Hall(N24) 2106, KAIST, 291 Daehak-ro, Yuseong-gu, Daejeon-si (34141), Korea</li>
				<li>TEL. 82-42-350-5470, 8070</li>
			</ul>
			<span>Copyright(c) 2022 AIM Lab. All rights reserved.</span>
        </div>
		<div class="box map">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3212.6269717184196!2d127.3570717516792!3d36.36981344940759!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x35654bb616ae884f%3A0x9fa607e06759a2c9!2zS0FJU1QgfCDtlZzqta3qs7ztlZnquLDsiKDsm5Ag67O47JuQ!5e0!3m2!1sko!2skr!4v1672900262830!5m2!1sko!2skr" width="" height="" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
    </div>
</div>
	
</div>
<!----메인 끝---->

</body>
</html>
<!-- } 하단 끝 -->

<?php
include_once(G5_THEME_PATH.'/tail.sub.php');
?>
