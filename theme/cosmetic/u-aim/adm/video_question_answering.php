<?php
$sub_menu = "900526";
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

auth_check($auth[$sub_menu], 'r');

if ($is_admin != 'super')
    alert('최고관리자만 접근 가능합니다.');


$g5['title'] = 'video_question_answering 페이지 내용관리';
include_once ('./admin.head.php');

$sql = " SELECT * from g5_content WHERE co_id='video_question_answe' ";
$row = sql_fetch($sql);

?>

<form name="fconfigform" id="fconfigform" method="post" onsubmit="return fconfigform_submit(this);">
<input type="hidden" name="field" id="field" value="video_question_answe">
<input type="hidden" name="token" value="" id="token">

<section id="anc_cf_basic">
    <h2 class="h2_frm">내용관리</h2>
    
    <div class="tbl_frm01 tbl_wrap">
        <table>
        <caption>홈페이지 기본환경 설정</caption>
        <colgroup>
            <col>
        </colgroup>
        <tbody>
			<tr>
				<td><?php echo editor_html('co_content', get_text(html_purifier($row['co_content']), 0)); ?></td>
			</tr>
        </tbody>
        </table>
    </div>
</section>

<div class="btn_fixed_top btn_confirm">
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>

</form>

<script>

function fconfigform_submit(f)
{
	<?php echo get_editor_js('co_content'); ?>

    f.action = "./provision_form_update.php";
    return true;
}
</script>

<?php
include_once ('./admin.tail.php');
?>
