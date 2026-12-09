<?php
$sub_menu = '500620';
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

auth_check($auth[$sub_menu], "w");

$bn_id = preg_replace('/[^0-9]/', '', $bn_id);

$html_title = 'BioPage 콘텐츠';
$g5['title'] = $html_title;

if ($w=="u")
{
    $html_title .= ' 수정';
    $sql = " select * from g5_content_biopage where id = '$id' ";
    $bn = sql_fetch($sql);
}
else
{
    $html_title .= ' 입력';
    $bn['bn_url']        = "http://";
    $bn['bn_begin_time'] = date("Y-m-d 00:00:00", time());
    $bn['bn_end_time']   = date("Y-m-d 00:00:00", time()+(60*60*24*31));
}

include_once (G5_ADMIN_PATH.'/admin.head.php');
?>

<form name="fbanner" action="./biopage_content_formupdate.php" method="post" enctype="multipart/form-data" onsubmit="return fconfigform_submit(this);">
<input type="hidden" name="w" value="<?php echo $w; ?>">
<input type="hidden" name="id" value="<?php echo $id; ?>">

<div class="tbl_frm01 tbl_wrap">
    <table>
    <caption><?php echo $g5['title']; ?></caption>
    <colgroup>
        <col class="grid_4">
        <col>
    </colgroup>
    <tbody>
    <tr>
        <th scope="row">이미지</th>
        <td>
            <input type="file" name="bn_bimg">
            <?php
            $bimg_str = "";
            $bimg =$bn['img'];
            if ( $bimg ) {
                $width = 750;
                $bimg_str = '<img src="'.$bn['img'].'" width="'.$width.'">';
            }
            if ($bimg_str) {
                echo '<div class="banner_or_img">';
                echo $bimg_str;
                echo '</div>';
            }
            ?>
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">TITLE</label></th>
        <td>
           <input type="text" name="title" value="<?php echo get_text($bn['title']); ?>" id="title" class="frm_input" size="80"></br>
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">ORDER</label></th>
        <td>
           <input type="text" name="seq" value="<?php echo get_text($bn['seq']); ?>" id="seq" class="frm_input" size="80"></br>
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="co_content">Content</label></th>
        <td>
			<?php echo editor_html('co_content', get_text(html_purifier($bn['content']), 0)); ?>
        </td>
    </tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <a href="./BioPageContentList.php" class="btn_02 btn">목록</a>
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>

</form>

<script>

function fconfigform_submit(f)
{
	<?php echo get_editor_js('co_content'); ?>

    f.action = "./biopage_content_formupdate.php";
    return true;
}
</script>

<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
