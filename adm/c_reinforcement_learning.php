<?php
$sub_menu = "900547";
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

auth_check($auth[$sub_menu], 'r');

if ($is_admin != 'super')
    alert('최고관리자만 접근 가능합니다.');


$g5['title'] = 'Reinforcement Learning 페이지 내용관리';
include_once ('./admin.head.php');

if( $_GET['w'] == 'u' ){
	$sql = " SELECT * from c_reinforcement_learning WHERE id=".$_GET['id']." ";
	$row = sql_fetch($sql);
	$id = $_GET['id'];
}
?>

<form name="fconfigform" id="fconfigform" method="post" onsubmit="return fconfigform_submit(this);" action="./c_reinforcement_learning_formupdate.php">
<input type="hidden" name="token" value="" id="token">
<input type="hidden" name="id" value="<?php echo $id;?>" id="id">
<input type="hidden" name="w" value="<?php echo $w;?>" id="w">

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
				<th scope="row"><label for="title">제목<strong class="sound_only"> 필수</strong></label></th>
				<td>
					<input type="text" name="title" value="<?php echo $row['title']; ?>" id="title" required class="frm_input required" size="200">
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="cate">카테고리<strong class="sound_only"> 필수</strong></label></th>
				<td>
					<input type="text" name="cate" value="<?php echo $row['cate']; ?>" id="cate" required class="frm_input required" size="200">
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="seq">순서<strong class="sound_only"> 필수</strong></label></th>
				<td>
					<input type="text" name="seq" value="<?php echo $row['seq']; ?>" id="seq" required class="frm_input required" size="200">
				</td>
			</tr>
			<tr>
				<td colspan='2'><?php echo editor_html('content', get_text(html_purifier($row['content']), 0)); ?></td>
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
	<?php echo get_editor_js('content'); ?>

    return true; 
}
</script>

<?php
include_once ('./admin.tail.php');
?>
