<?php
$sub_menu = '500610';
include_once('./_common.php');

auth_check($auth[$sub_menu], "r");

$g5['title'] = 'Research Centers Management';
include_once (G5_ADMIN_PATH.'/admin.head.php');
?>

<div class="tbl_head01 tbl_wrap">
    <table>
    <caption><?php echo $g5['title']; ?> 목록</caption>
    <thead>
    <tr>
        <th scope="col" id="th_loc">이미지</th>
        <th scope="col" id="th_st">TITLE</th>
        <th scope="col" id="th_end">LINK</th>
		<th scope="col" id="th_end">관리</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $sql = " select * from g5_content_research_centers order by id ";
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
        <td headers="th_hit"><?php echo $row['link']; ?></td>
        <td headers="th_mng" class="td_mng td_mns_m">
            <a href="./research_centers_form.php?w=u&amp;id=<?php echo $row['id']; ?>" class="btn btn_03">수정</a>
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
