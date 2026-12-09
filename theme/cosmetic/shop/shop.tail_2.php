<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
    return;
}

$admin = get_admin("super");

// 사용자 화면 우측과 하단을 담당하는 페이지입니다.
// 우측, 하단 화면을 꾸미려면 이 파일을 수정합니다.
?>

<div class="footer">
    <div class="cont flexnone">
        <div class="info">
            <ul>
                <li>Address. LG Hall(N24) 2106, KAIST, 291 Daehak-ro, Yuseong-gu, Daejeon-si (34141), Korea</li>
				<li>TEL. 82-42-350-5470, 8070</li>
			</ul>
			<span>Copyright(c) 2022 AIM Lab. All rights reserved.</span>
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
