<?php
$field = $_GET['field'];

if( $field == 'domestic_conferences' ){
	$sub_menu = '400100';
}else if( $field == 'domestic_journals' ){
	$sub_menu = '400440';
}else if( $field == 'domestic_patents' ){
	$sub_menu = '400300';
}else if( $field == 'softwares' ){
	$sub_menu = '400660';
}

include_once('./_common.php');

if( $field == 'domestic_conferences' ){ 
	$g5['title'] = 'Domestic Conferences 관리';
}else if( $field == 'domestic_journals' ){ 
	$g5['title'] = 'Domestic Journals 관리';
}else if( $field == 'domestic_patents' ){ 
	$g5['title'] = 'Domestic Patents 관리';
}else if( $field == 'softwares' ){
	$g5['title'] = 'Softwares 관리';
}

$html_title = $g5['title'];

if ($w == "u")
{
    $html_title .= " 수정";
    $sql = " select * from g5_publications_".$field." where id = '$id' ";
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

<form name="frmnewwin" action="./publication2_formupdate.php" onsubmit="return frmnewwin_check(this);" method="post">
<input type="hidden" name="w" value="<?php echo $w; ?>">
<input type="hidden" name="id" value="<?php echo $id; ?>">
<input type="hidden" name="field" value="<?php echo $field; ?>">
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
        <th scope="row"><label for="title">제목<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="title" value="<?php echo $nw['title']; ?>" id="title" required class="frm_input required" size="255">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="writter">작가<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="writter" value="<?php echo $nw['writter']; ?>" id="writter" required class="frm_input required" size="255">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="order">순서<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="order" value="<?php echo $nw['order']; ?>" id="order" class="frm_input" size="255">
        </td>
    </tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <a href="./publications2.php?field=<?php echo $field;?>" class=" btn btn_02">목록</a>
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
