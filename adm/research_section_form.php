<?php

$sub_menu = '100340';
include_once('./_common.php');

$html_title = "Research 섹션";

if ($w == "u")
{
    $html_title .= " 수정";
    $sql = " select * from g5_research_section where id = '$id' ";
    $nw = sql_fetch($sql);
    if (!$nw['id']) alert("등록된 자료가 없습니다.");
}
else
{
    $html_title .= " 추가";
}

$g5['title'] = $html_title;
include_once (G5_ADMIN_PATH.'/admin.head.php');
?>

<form name="frmnewwin" action="./research_section_formupdate.php" onsubmit="return frmnewwin_check(this);" method="post" enctype= "multipart/form-data">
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
			<th scope="row"><label for="thumbnail">썸네일</label></th>
			<td>
				<input type="file" name="thumbnail" id="thumbnail">
				<?php if($nw['thumbnail']){?>
				<div id="limg<?php echo $i; ?>" class="banner_or_img">
					<img src="<?php echo $nw['thumbnail']; ?>" style="height:100px;">
				</div>
				<?php }?>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="title">제목<strong class="sound_only"> 필수</strong></label></th>
			<td>
				<input type="text" name="title" value="<?php echo $nw['title']; ?>" id="title" required class="frm_input required" size="255">
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="serial">순서<strong class="sound_only"> 필수</strong></label></th>
			<td>
				<input type="text" name="serial" value="<?php echo $nw['serial']+0; ?>" id="serial" class="frm_input" size="255">
			</td>
		</tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <a href="./research_section.php" class=" btn btn_02">목록</a>
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>
</form>

<script>
function frmnewwin_check(f)
{
    errmsg = "";
    errfld = "";

    check_field(f.title, "제목을 입력하세요.");

    if (errmsg != "") {
        alert(errmsg);
        errfld.focus();
        return false;
    }
    return true;
}
</script>

<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
