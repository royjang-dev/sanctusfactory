<?php

$sub_menu = '900547';

include_once('./_common.php');

$g5['title'] = 'Reinforcement Learning 관리';

include_once (G5_ADMIN_PATH.'/admin.head.php');

$sql_common = " from c_reinforcement_learning ";

// 테이블의 전체 레코드수만 얻음
$sql = " select count(*) as cnt " . $sql_common;
$row = sql_fetch($sql);
$total_count = $row['cnt'];

$sql = "select * $sql_common order by seq desc ";
$result = sql_query($sql);
?>

<div class="local_ov01 local_ov"><span class="btn_ov01"><span class="ov_txt">전체 </span><span class="ov_num">  <?php echo $total_count; ?>건</span></span></div>

<div class="btn_fixed_top ">
    <a href="./c_reinforcement_learning.php" class="btn btn_01">내용추가</a>
</div>

<div class="tbl_head01 tbl_wrap">
    <table>
    <caption><?php echo $g5['title']; ?> 목록</caption>
    <thead>
    <tr>
        <th scope="col">번호</th>
        <th scope="col">제목</th>
		<th scope="col">카테고리</th>
		<th scope="col">순서</th>
        <th scope="col">관리</th>
    </tr>
    </thead>
    <tbody>
    <?php
    for ($i=0; $row=sql_fetch_array($result); $i++) {
        $bg = 'bg'.($i%2);

        switch($row['nw_device']) {
            case 'pc':
                $nw_device = 'PC';
                break;
            case 'mobile':
                $nw_device = '모바일';
                break;
            default:
                $nw_device = '모두';
                break;
        }
    ?>
    <tr class="<?php echo $bg; ?>">
        <td class="td_num"><?php echo $i+1; ?></td>
        <td class="td_left"><?php echo $row['title']; ?></td>
		<td class="td_left"><?php echo $row['cate']; ?></td>
		<td class=""><input type="text" name="order_<?php echo $i;?>" data-id="<?php echo $row['id'];?>" data-i="<?php echo $i;?>"value="<?php echo $row['seq']; ?>"></td>
        <td class="td_mng td_mng_m">
            <a href="./c_reinforcement_learning.php?w=u&amp;id=<?php echo $row['id']; ?>" class="btn btn_03">수정</a>
            <a href="./c_reinforcement_learning_formupdate.php?w=d&amp;id=<?php echo $row['id']; ?>" onclick="return delete_confirm(this);" class="btn btn_02">삭제</a>
        </td>
    </tr>
    <?php
    }

    if ($i == 0) {
        echo '<tr><td colspan="11" class="empty_table">자료가 한건도 없습니다.</td></tr>';
    }
    ?>
    </tbody>
    </table>
</div>


<?php
include_once (G5_ADMIN_PATH.'/admin.tail.php');
?>
<script>
$("[name^=order]").keyup( function(key){
	$(this).val($(this).val().replace(/[^-0-9]/g,""));
});

$("[name^=order]").keydown( function(key){
	if( key.keyCode == 13 ){
		var id = $(this).data('id');
		var val = $(this).val();
		var i = $(this).data('i');

		console.log("id:"+id);
		console.log("val:"+val);
		if( val=='' ){
			alert("순서를 입력해주세요");
			return false;
		}
		$.ajax({
			url: "/bbs/save_reinforcement_learning_order.php",
			type: "POST",
			data: {
				"id": id,
				"val": val
			},
			dataType: "json",
			success: function(data, textStatus) {
				console.log( data );
				
				$("[name=order_"+(i+1)+"]").focus();
			}
		});
	}
});
</script>