<?php
/****************************************
*  로고관리 /shop_admin
*******************************/
$sub_menu = '500400';
include_once('./_common.php');
include_once(G5_EDITOR_LIB);

$g5['title'] = "로고관리";
include_once (G5_ADMIN_PATH.'/admin.head.php');

$sql = " SELECT * from g5_logo WHERE l_id= 1 ";
$it = sql_fetch($sql);
?>
<form name="fitemform" action="./logo_manage_formupdate.php" method="post" enctype="MULTIPART/FORM-DATA" autocomplete="off" onsubmit="return fitemformcheck(this)">
<input type="hidden" name="w" id="w" value="<?php echo $w;?>">
<input type="hidden" name="m_id" id="m_id" value="<?php echo $m_id;?>">
<section id="anc_sitfrm_ini">
    <div class="tbl_frm01 tbl_wrap">
        <table>
			<caption>로고관리</caption>
			<colgroup>
				<col class="grid_4">
				<col>
				<col class="grid_3">
			</colgroup>
			<tbody>
				<tr>
					<th scope="row"><label for="l_theme1_logo">테마1_메인로고</label></th>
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
					<th scope="row"><label for="l_theme1_sub">테마1_서브로고</label></th>
					<td>
						<input type="file" name="l_theme1_sub" id="l_theme1_sub">
						<?php if($it['l_theme1_sub']){?>
						<div id="limg<?php echo $i; ?>" class="banner_or_img">
							<img src="<?php echo $it['l_theme1_sub']; ?>" style="height:100px;">
						</div>
						<?php }?>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="l_theme2_logo">테마2_메인로고</label></th>
					<td>
						<input type="file" name="l_theme2_logo" id="l_theme2_logo">
						<?php if($it['l_theme2_logo']){?>
						<div id="limg<?php echo $i; ?>" class="banner_or_img">
							<img src="<?php echo $it['l_theme2_logo']; ?>" style="height:100px;">
						</div>
						<?php }?>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="l_theme2_sub">테마2_서브로고</label></th>
					<td>
						<input type="file" name="l_theme2_sub" id="l_theme2_sub">
						<?php if($it['l_theme2_sub']){?>
						<div id="limg<?php echo $i; ?>" class="banner_or_img">
							<img src="<?php echo $it['l_theme2_sub']; ?>" style="height:100px;">
						</div>
						<?php }?>
					</td>
				</tr>   
			</tbody>
        </table>
    </div>
</section>

<div class="btn_fixed_top">
    <input type="submit" value="확인" class="btn_submit btn" accesskey="s">
</div>
</form>


<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
