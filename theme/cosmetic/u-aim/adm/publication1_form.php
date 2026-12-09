<?php
$field = $_GET['field'];

if( $field == 'international_conferences' ){
	$sub_menu = '400010';
}else if( $field == 'international_journals' ){
	$sub_menu = '400400';
}else if( $field == 'international_patents' ){
	$sub_menu = '400200';
}else if( $field == 'book_chapters' ){
	$sub_menu = '400650';
}

include_once('./_common.php');

if( $field == 'international_conferences' ){ 
	$g5['title'] = 'International Conferences';
}else if( $field == 'international_journals' ){ 
	$g5['title'] = 'International Conferences';
}else if( $field == 'international_patents' ){ 
	$g5['title'] = 'International Patents';
}else if( $field == 'book_chapters' ){
	$g5['title'] = 'Book Chapters';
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

<form name="frmnewwin" action="./publication1_formupdate.php" onsubmit="return frmnewwin_check(this);" method="post" enctype= "multipart/form-data">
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
	<?php if( $field == 'international_conferences' ){ ?>
	<tr>
        <th scope="row"><label for="category">구분<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <select name="category" id="category" >
				<option value='1' <?php if( $nw['category']==1){echo 'selected';}?>>Major AI Conferences</option>
				<option value='2' <?php if( $nw['category']==2 || empty( $nw['category'] ) ){echo 'selected';}?>>International Conferences</option>
			</select>
        </td>
    </tr>
	<?php }?>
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
        <th scope="row"><label for="pdf">PDF<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="pdf" value="<?php echo $nw['pdf']; ?>" id="pdf"  class="frm_input" size="255">
			<input type="file" name="pdf_file" id="pdf_file" accept=".pdf">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="github">Github<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="github" value="<?php echo $nw['github']; ?>" id="github"  class="frm_input" size="255">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="youtube">Youtube<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="youtube" value="<?php echo $nw['youtube']; ?>" id="youtube" class="frm_input" size="255">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="slide">Slide<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="slide" value="<?php echo $nw['slide']; ?>" id="slide" class="frm_input" size="255">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="order">순서<strong class="sound_only"> 필수</strong></label></th>
        <td>
            <input type="text" name="order" value="<?php echo $nw['order']+0; ?>" id="order" class="frm_input" size="255">
        </td>
    </tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <a href="./publications1.php?field=<?php echo $field;?>" class=" btn btn_02">목록</a>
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
