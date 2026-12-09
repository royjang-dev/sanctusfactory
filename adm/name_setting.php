<?php
$sub_menu = '100330';
include_once('./_common.php');

auth_check($auth[$sub_menu], "w");

$nw_id = preg_replace('/[^0-9]/', '', $nw_id);

$html_title = "네이밍 관리";


$g5['title'] = $html_title;
include_once (G5_ADMIN_PATH.'/admin.head.php');

$sql1 = "SELECT * FROM g5_name WHERE id = 1";
$nw1 = sql_fetch( $sql1 );

$sql2 = "SELECT * FROM g5_name WHERE id = 2";
$nw2 = sql_fetch( $sql2 );
?>

<form name="frmnewwin" action="./nameformupdate.php" onsubmit="return frmnewwin_check(this);" method="post">
<input type="hidden" name="w" value="<?php echo $w; ?>">
<input type="hidden" name="nw_id" value="<?php echo $nw_id; ?>">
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
        <th scope="row"><label for="name1"><?php echo $nw1['pre'];?><strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="name1" value="" id="name1" class="frm_input " size="80">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="name2"><?php echo $nw2['pre'];?><strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="name2" value="" id="name2" class="frm_input " size="80">
        </td>
    </tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>
</form>

<script>
function frmnewwin_check(f)
{
    return true;
}
</script>

<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
