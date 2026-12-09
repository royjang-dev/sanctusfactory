<?php
$sub_menu = '100320';
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

auth_check($auth[$sub_menu], "w");

$nw_id = preg_replace('/[^0-9]/', '', $nw_id);

$html_title = "Intranet 설정";

if ($w == "u")
{
    $html_title .= " 수정";
    $sql = " select * from intranet_setting where id = 1 ";
    $nw = sql_fetch($sql);
}
else
{
    $html_title .= " 입력";
    $nw['nw_device'] = 'both';
    $nw['nw_disable_hours'] = 24;
    $nw['nw_left']   = 10;
    $nw['nw_top']    = 10;
    $nw['nw_width']  = 450;
    $nw['nw_height'] = 500;
    $nw['nw_content_html'] = 2;
}

$g5['title'] = $html_title;
include_once (G5_ADMIN_PATH.'/admin.head.php');
?>

<form name="frmnewwin" action="./intranet_setting_update.php" method="post">
<input type="hidden" name="w" value="<?php echo $w; ?>">
<input type="hidden" name="id" value="<?php echo $id; ?>">
<input type="hidden" name="token" value="">

<div class="tbl_frm01 tbl_wrap">
    <table>
    <caption><?php echo $g5['title']; ?></caption>
    <colgroup>
        <col class="grid_4">
        <col>
    </colgroup>
    <tbody>
    <tr>
        <th scope="row"><label for="nw_begin_time">새창<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="checkbox" name="new_window" value="1" id="new_window" <?php if( $nw['new_window'] == 1 ){ echo "checked='checked'";}?>>
            <label for="new_window">새창으로</label>
        </td>
    </tr>
    <tr>
        <th scope="row"><label for="url">링크<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="url" value="<?php echo $nw['url']; ?>" id="url" required class="frm_input required" size="80">
        </td>
    </tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>
</form>

<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
