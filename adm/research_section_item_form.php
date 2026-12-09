<?php

$sub_menu = '100350';
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

$html_title = "Research Section Item";

if ($w == "u")
{
    $html_title .= " 수정";
    $sql = " select * from g5_research_section_item where id = '$id' ";
    $nw = sql_fetch($sql);
    if (!$nw['id']) alert("등록된 자료가 없습니다.");
}
else
{
    $html_title .= " 추가";
}

$g5['title'] = $html_title;
include_once (G5_ADMIN_PATH.'/admin.head.php');

$results = sql_query("SELECT * FROM g5_research_section ORDER BY serial DESC");
?>

<form name="frmnewwin" action="./research_section_item_formupdate.php" onsubmit="return frmnewwin_check(this);" method="post" enctype= "multipart/form-data">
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
			<th scope="row"><label for="cate">Section</label></th>
			<td>
				<select name="cate" id="cate">
					<?php while( $res = sql_fetch_array( $results ) ){?>
					<option value="<?php echo $res['id'];?>" <?php if( $nw['cate'] == $res['id'] ){ echo "selected"; } ?>><?php echo $res['title'];?></option>
					<?php }?>
				</select>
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
		<tr>
			<td colspan='2'><?php echo editor_html('content', get_text(html_purifier($nw['content']), 0)); ?></td>
		</tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <a href="./research_section_item.php" class=" btn btn_02">목록</a>
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>
</form>

<script>
function frmnewwin_check(f)
{
	<?php echo get_editor_js('content'); ?>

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
