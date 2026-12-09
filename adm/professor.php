<?php
$sub_menu = "900100";
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

auth_check($auth[$sub_menu], 'r');

if ($is_admin != 'super')
    alert('최고관리자만 접근 가능합니다.');


$g5['title'] = 'Professor 페이지 내용관리';
include_once ('./admin.head.php');

$sql = " SELECT * from g5_content WHERE co_id='professor' ";
$row = sql_fetch($sql);

$sql = " SELECT * from g5_professor WHERE l_id= 1 ";
$it = sql_fetch($sql);

$sql = " SELECT * from g5_professor_pdf WHERE id= 1 ";
$nw = sql_fetch($sql);

?>

<form name="fconfigform" id="fconfigform" method="post" onsubmit="return fconfigform_submit(this);" enctype="MULTIPART/FORM-DATA">
<input type="hidden" name="field" id="field" value="professor">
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
				<th scope="row"><label for="l_theme1_logo">교수님 이미지</label></th>
				<td>
					<input type="file" name="l_theme1_logo" id="l_theme1_logo">
					<?php if($it['l_theme1_logo']){?>
					<div id="limg<?php echo $i; ?>" class="banner_or_img">
						<img src="<?php echo $it['l_theme1_logo']; ?>" style="height:100px;">
					</div>
					<?php }?>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="pdf">PDF<strong class="sound_only"> </strong></label></th>
				<td>
					<input type="text" name="pdf" value="<?php echo $nw['pdf_file']; ?>" id="pdf"  class="frm_input" size="255">
					<input type="file" name="pdf_file" id="pdf_file" accept=".pdf">
					<input type="checkbox" name="pdf_del" id="pdf_del" value="1"><span style="padding:5px;">삭제</span>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="pdf_link">PDF(link)<strong class="sound_only"> </strong></label></th>
				<td>
					<input type="text" name="pdf_link" value="<?php echo $nw['pdf_link']; ?>" id="pdf_link"  class="frm_input" size="255">
				</td>
			</tr>
			<tr>
				<td colspan='2'><?php echo editor_html('co_content', get_text(html_purifier($row['co_content']), 0)); ?></td>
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
