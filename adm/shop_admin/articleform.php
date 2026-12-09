<?php
$sub_menu = '500700';
include_once('./_common.php');

auth_check($auth[$sub_menu], "w");

$bn_id = preg_replace('/[^0-9]/', '', $bn_id);

$html_title = '논문소개';
$g5['title'] = $html_title;

if ($w=="u")
{
    $html_title .= ' 수정';
    $sql = " select * from g5_shop_article where id = '$id' ";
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

<form name="fbanner" action="./articleformupdate.php" method="post" enctype="multipart/form-data">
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
        <th scope="row"><label for="link">링크</label></th>
        <td>
            <?php echo help("더보기 클릭시 이동하는 주소입니다."); ?>
            <input type="text" name="link" size="80" value="<?php echo get_sanitize_input($bn['link']); ?>" id="link" class="frm_input">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">타이틀</label></th>
        <td>
           <input type="text" name="title" value="<?php echo get_text($bn['title']); ?>" id="title" class="frm_input" size="80"></br>
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">텍스트</label></th>
        <td>
		   <input type="text" name="title1" value="<?php echo get_text($bn['title1']); ?>" id="title1" class="frm_input" size="200"></br>
		   <input type="text" name="title2" value="<?php echo get_text($bn['title2']); ?>" id="bn_text1" class="frm_input" size="200"></br>
		   <input type="text" name="title3" value="<?php echo get_text($bn['title3']); ?>" id="bn_text1" class="frm_input" size="200"></br>
        </td>
    </tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <!--a href="./contentlist.php" class="btn_02 btn">목록</a-->
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>

</form>

<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
