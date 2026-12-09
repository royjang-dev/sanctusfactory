<?php
$sub_menu = '500600';
include_once('./_common.php');

auth_check($auth[$sub_menu], "w");

$bn_id = preg_replace('/[^0-9]/', '', $bn_id);

$html_title = '콘텐츠';
$g5['title'] = $html_title;

if ($w=="u")
{
    $html_title .= ' 수정';
    $sql = " select * from g5_shop_content where id = '$id' ";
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

<form name="fbanner" action="./contentformupdate.php" method="post" enctype="multipart/form-data">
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
        <th scope="row">이미지</th>
        <td>
            <input type="file" name="bn_bimg">
            <?php
            $bimg_str = "";
            $bimg =$bn['img'];
            if ( $bimg ) {
                $width = 750;
                $bimg_str = '<img src="'.$bn['img'].'" width="'.$width.'">';
            }
            if ($bimg_str) {
                echo '<div class="banner_or_img">';
                echo $bimg_str;
                echo '</div>';
            }
            ?>
        </td>
    </tr>
    <tr>
        <th scope="row"><label for="link">링크</label></th>
        <td>
            <?php echo help("배너클릭시 이동하는 주소입니다."); ?>
            <input type="text" name="link" size="80" value="<?php echo get_sanitize_input($bn['link']); ?>" id="link" class="frm_input">
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">텍스트</label></th>
        <td>
           <input type="text" name="title" value="<?php echo get_text($bn['title']); ?>" id="title" class="frm_input" size="80"></br>
		   <input type="text" name="title1" value="<?php echo get_text($bn['title1']); ?>" id="title1" class="frm_input" size="80"></br>
		   <input type="text" name="title2" value="<?php echo get_text($bn['title2']); ?>" id="bn_text1" class="frm_input" size="80"></br>
		   <input type="text" name="title3" value="<?php echo get_text($bn['title3']); ?>" id="bn_text1" class="frm_input" size="80"></br>
		   <textarea name="content" id="content"><?php echo get_text($bn['content']); ?></textarea></br>
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">부가내용1</label></th>
        <td>
           <input type="checkbox" name="use1" value="1" <?php if( $bn['use1'] == 1 ){ echo 'checked'; } ?> id="use1"><label for="use1">사용</label></br></br>
		   <input type="file" name="file1" id="file1" ></br></br>
		   <?php if($bn['img1']){?>
			<div id="limg<?php echo $i; ?>" class="banner_or_img">
				<img src="<?php echo $bn['img1']; ?>" style="height:100px;">
			</div>
			<?php }?>
		   Title:&nbsp;<input type="text" name="txt1" value="<?php echo get_text($bn['txt1']); ?>" id="txt1" class="frm_input" size="80" style="padding:5px;"></br></br>
		   Link:&nbsp;<input type="text" name="url1" value="<?php echo get_text($bn['url1']); ?>" id="url1" class="frm_input" size="80" style="padding:5px;"></br></br>
		   Description:&nbsp;<input type="text" name="description1" value="<?php echo get_text($bn['description1']); ?>" id="description1" class="frm_input" size="80" style="padding:5px;"></br>
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">부가내용2</label></th>
        <td>
           <input type="checkbox" name="use2" value="1" <?php if( $bn['use2'] == 1 ){ echo 'checked'; } ?> id="use2"><label for="use2">사용</label></br></br>
		   <input type="file" name="file2" id="file2" ></br></br>
		   <?php if($bn['img2']){?>
			<div id="limg<?php echo $i; ?>" class="banner_or_img">
				<img src="<?php echo $bn['img2']; ?>" style="height:100px;">
			</div>
			<?php }?>
		   Title:&nbsp;<input type="text" name="txt2" value="<?php echo get_text($bn['txt2']); ?>" id="txt2" class="frm_input" size="80" style="padding:5px;"></br></br>
		   Link:&nbsp;<input type="text" name="url2" value="<?php echo get_text($bn['url2']); ?>" id="url2" class="frm_input" size="80" style="padding:5px;"></br></br>
		   Description:&nbsp;<input type="text" name="description2" value="<?php echo get_text($bn['description2']); ?>" id="description2" class="frm_input" size="80" style="padding:5px;"></br>
        </td>
    </tr>
	<tr>
        <th scope="row"><label for="bn_text">부가내용3</label></th>
        <td>
           <input type="checkbox" name="use3" value="1" <?php if( $bn['use3'] == 1 ){ echo 'checked'; } ?> id="use3"><label for="use3">사용</label></br>
		   <input type="file" name="file3" id="file3" ></br></br>
		   <?php if($bn['img3']){?>
			<div id="limg<?php echo $i; ?>" class="banner_or_img">
				<img src="<?php echo $bn['img3']; ?>" style="height:100px;">
			</div>
			<?php }?>
		   Title:&nbsp;<input type="text" name="txt3" value="<?php echo get_text($bn['txt3']); ?>" id="txt3" class="frm_input" size="80" style="padding:5px;"></br></br>
		   Link:&nbsp;<input type="text" name="url3" value="<?php echo get_text($bn['url3']); ?>" id="url3" class="frm_input" size="80" style="padding:5px;"></br></br>
		   Description:&nbsp;<input type="text" name="description3" value="<?php echo get_text($bn['description3']); ?>" id="description3" class="frm_input" size="80" style="padding:5px;"></br>
        </td>
    </tr>
    </tbody>
    </table>
</div>

<div class="btn_fixed_top">
    <a href="./contentlist.php" class="btn_02 btn">목록</a>
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>

</form>

<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
