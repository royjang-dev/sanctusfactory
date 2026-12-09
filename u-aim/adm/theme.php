<?php
$sub_menu = "100280";
include_once('./_common.php');

if ($is_admin != 'super')
    alert('최고관리자만 접근 가능합니다.');

// 테마 필드 추가
if(!isset($config['cf_theme'])) {
    sql_query(" ALTER TABLE `{$g5['config_table']}`
                    ADD `cf_theme` varchar(255) NOT NULL DEFAULT '' AFTER `cf_title` ", true);
}

$theme = get_theme_dir();
if($config['cf_theme'] && in_array($config['cf_theme'], $theme))
    array_unshift($theme, $config['cf_theme']);
$theme = array_values(array_unique($theme));
$total_count = count($theme);
$total_count = 2;

// 설정된 테마가 존재하지 않는다면 cf_theme 초기화
if($config['cf_theme'] && !in_array($config['cf_theme'], $theme))
    sql_query(" update {$g5['config_table']} set cf_theme = '' ");

$g5['title'] = "테마설정";
include_once('./admin.head.php');
?>


<div class="local_wr">
    <span class="btn_ov01"><span class="ov_txt">설치된 테마</span><span class="ov_num"> 2 </span></span>

</div>

<?php if($total_count > 0) { ?>
<ul id="theme_list">
    <?php
    for($i=0; $i<$total_count; $i++) {
		$j = $i + 1;
        $info = get_theme_info($theme[$i]);

        $name = '템플렛'.$j;
        $screenshot = '<img src="'.G5_ADMIN_URL.'/img/theme0'.$j.'.png" alt="">';

        if($config['cf_theme_number'] == $j ) {
            $btn_active = '<span class="theme_sl theme_sl_use">사용중</span>';
        } else {
            $btn_active = '<button type="button" class="theme_sl theme_active" onclick="change_theme('.$j.');">템플렛적용</button>';
        }
    ?>
    <li>
        <div class="tmli_if">
            <?php echo $screenshot; ?>
            <div class="tmli_tit">
                <p><?php echo $name; ?></p>
            </div>
        </div>
        <?php echo $btn_active; ?>
        <!--a href="./theme_preview.php?theme=<?php echo $theme[$i]; ?>" class="theme_pr" target="theme_preview">미리보기</a>
        <button type="button" class="tmli_dt theme_preview" data-theme="<?php echo $theme[$i]; ?>">상세보기</button-->
    </li>
    <?php
    }
    ?>
</ul>
<?php } else { ?>
<p class="no_theme">설치된 테마가 없습니다.</p>
<?php } ?>

<?php
include_once ('./admin.tail.php');
?>
<script>
function change_theme( j )
{
	var x = confirm("해당 테마를 적용하시겠습니까?");

	if( x == false ){
		return false;
	}
	location.href = './action_change_theme.php?no=' + j;
}
</script>