<?php
$sub_menu = '500620';
include_once('./_common.php');

auth_check($auth[$sub_menu], "r");

$g5['title'] = 'Bio Page Content Management';
include_once (G5_ADMIN_PATH.'/admin.head.php');
?>

<div class="local_ov01 local_ov">
	<div class="local_desc01 local_desc">
		<p>1. 교수님의 소개내용은 삭제할 수 없습니다(Type: introduce).</p>
		<p>2. 교수님의 소개내용은 수정이 가능합니다(Type: introduce).</p>
		<p>3. Biosketch내용은 추가/수정/삭제가 가능합니다(Type: sketch).</p>
		<p>4. Biosketch 내용은 ORDER 숫자 크기에 따라 정렬됩니다(수정 페이지에서 수정 가능).</p>
	</div>
</div>

<div class="btn_fixed_top">
    <a href="./biopage_content_form.php" class="btn_01 btn">내용추가</a>
</div>

<div class="tbl_head01 tbl_wrap">
    <table>
    <caption><?php echo $g5['title']; ?> 목록</caption>
    <thead>
    <tr>
        <th scope="col" id="th_loc">이미지</th>
        <th scope="col" id="th_st">TITLE</th>
		<th scope="col" id="th_st">Content</th>
        <th scope="col" id="th_end">TYPE</th>
		<th scope="col" id="th_end">관리</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $sql = " SELECT * FROM g5_content_biopage ORDER BY type ASC, seq DESC; ";
    $result = sql_query($sql);
    for ($i=0; $row=sql_fetch_array($result); $i++) {

        $bimg = $row['img'];
        if( $bimg ) {           
            $bn_img .= '<img src="'.$row['img'].'" height="300" onerror="this.src=\'/img/no_img.png\'">';
        }
		

        $bg = 'bg'.($i%2);
    ?>

    <tr class="<?php echo $bg; ?>">
        <td headers="th_dvc"><?php echo $bn_img; ?></td>
        <td headers="th_loc">
			<?php echo $row['title']; ?>
		</td>
		<td headers="th_loc">
			<?php echo $row['content']; ?>
		</td>
        <td headers="th_hit"><?php echo $row['type']; ?></td>
        <td headers="th_mng" class="td_mng td_mns_m">
            <a href="./biopage_content_form.php?w=u&amp;id=<?php echo $row['id']; ?>" class="btn btn_03">수정</a>
			<?php if( $row['type'] == 'sketch' ){ ?>
			<a href="./biopage_content_formupdate.php?w=d&amp;id=<?php echo $row['id']; ?>" onclick="return delete_confirm(this);" class="btn btn_02">삭제</a>
			<?php } ?>
        </td>
    </tr>

    <?php
		$bn_img = '';
    }
    if ($i == 0) {
    echo '<tr><td colspan="8" class="empty_table">자료가 없습니다.</td></tr>';
    }
    ?>
    </tbody>
    </table>

</div>

<?php echo get_paging(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, "{$_SERVER['SCRIPT_NAME']}?$qstr&amp;page="); ?>

<script>
jQuery(function($) {
    $(".sbn_img_view").on("click", function() {
        $(this).closest(".td_img_view").find(".sbn_image").slideToggle();
    });
});
</script>

<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
