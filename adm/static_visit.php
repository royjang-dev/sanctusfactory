<?php
$sub_menu = '500410';
include_once('./_common.php');

$g5['title'] = '방문통계';
include_once ('./admin.head.php');

$period_array = array(
    '7일전'=>array('일', 7),
    '14일전'=>array('일', 14),
    '이번달'=>array('일', 30),
    '3개월전'=>array('주', 90),
    '6개월전'=>array('주', 180),
);

$period = '이번달';
if( isset($_GET['period']) && !empty($_GET['period']) )
{
	$period = $_GET['period'];
}

$type = "month";
if( $period== '7일전' ){
	$type = 'week';
}else if( $period== '14일전' ){
	$type = '2week';
}else if( $period== '3개월전' ){
	$type = '3month';
}else if( $period== '6개월전' ){
	$type = '6month';
}

$today              = date('Y-m-d',time());
$today_y            = date('Y',time());
$today_m            = date('m',time());
$today_d            = date('d',time());
$today_t            = date('t',time());

$month_1            = date('Y-m-1',time());

$yestody            = date('Y-m-d',strtotime('-1 day'));
$yestody_m          = date('m',strtotime('-1 day'));
$yestody_d          = date('d',strtotime('-1 day'));

$two_day_ago        = date('Y-m-d',strtotime('-2 day'));
$seven_day_ago      = date('Y-m-d',strtotime('-7 day'));

$day_visit_num = array();

$total_d = 0;

if($type=='week'){
	for($i=1;$i<8;$i++){
		$base_date = date( "Y-m-d",strtotime("-".(7-$i)." day") );
		$day_visit_num[$i] = get_visit_count($base_date);
		$x_axis[$i] =  date( "Y년m월d일",strtotime("-".(7-$i)." day") );
		$total_d = 8;
	}
}else if($type=='month'){

	for($i=1;$i<=$today_d;$i++){
		$date = $today_y."-".$today_m."-".$i;
		$date = date("Y-m-d",strtotime($date));
		$day_visit_num[$i] = get_visit_count($date);
		$x_axis[$i] = $date;
	}

}else if($type=='3month'){
	for($i=1;$i<91;$i++){
		$base_date = date( "Y-m-d",strtotime("-".(90-$i)." day") );
		$day_visit_num[$i] = get_visit_count($base_date);
		$x_axis[$i] =  date( "d",strtotime("-".(90-$i)." day") );
		$total_d = 91;
	}
}else if($type=='6month'){
	for($i=1;$i<181;$i++){
		$base_date = date( "Y-m-d",strtotime("-".(180-$i)." day") );
		$day_visit_num[$i] = get_visit_count($base_date);
		$x_axis[$i] =  date( "d",strtotime("-".(180-$i)." day") );
		$total_d = 181;
	}
}else if($type=='2week'){
	for($i=1;$i<15;$i++){
		$base_date = date( "Y-m-d",strtotime("-".(14-$i)." day") );
		$day_visit_num[$i] = get_visit_count($base_date);
		$x_axis[$i] =  date( "Y년m월d일",strtotime("-".(14-$i)." day") );
		$total_d = 15;
	}
}
//var_dump($day_visit_num);exit;
$data = array();
$data["today_d"] = $today_d;
$data["total_d"] = $total_d;
$data["today_t"] = $today_t;
$data["day_visit_num"] = $day_visit_num;

$data["type"] = $type;
?>

<input type="hidden" id="type" value="<?php echo $type;?>">
<input type="hidden" id="today_t" value="<?php echo $today_t;?>">
<input type="hidden" id="today_d" value="<?php echo $today_d;?>">
<input type="hidden" id="total_d" value="<?php echo $total_d;?>">
<?php 
	if($type=='month'){
		for($i=1;$i<=$today_d;$i++){
?>
<input type="hidden" id="day_visit_num<?php echo $i;?>" value="<?php echo $day_visit_num[$i];?>">
	<?php }?>
<?php }else{
	for($i=1;$i<$total_d;$i++){
?>
	<input type="hidden" id="x_axis<?php echo $i;?>" value="<?php echo $x_axis[$i];?>">
	<input type="hidden" id="day_visit_num<?php echo $i;?>" value="<?php echo $day_visit_num[$i];?>">
	<?php }?>
<?php }?>

<style>
canvas {
	-moz-user-select: none;
	-webkit-user-select: none;
	-ms-user-select: none;
}
</style>
<div id="wr_cont">
    <form>

    <select name="period">
    <?php
    foreach($period_array as $key=>$value) {
        echo "<option value=\"{$key}\"";
        if ($key == $period)
            echo " selected=\"selected\"";
        echo ">{$key}</option>\n";
    }
    ?>
    </select>

    <input type="submit" class="btn_submit" value="확인">
    </form>
</div>
<br>
<div id="chart_wr">
	<canvas id="canvas" style="height:500px; width:100%;">
		
	</canvas>
</div>
<?php
include_once ('./admin.tail.php');
?>
<script src="/chatjs/dist/Chart.min.js"></script>
<script src="/chatjs/samples/utils.js"></script>
<script>
var lab = new Array();
var t = $("#today_t").val();
var statics = new Array();

var type = $("#type").val();

if(type=='week' || type=='2week' || type=='3month' || type=='6month'){

	var t = $("#total_d").val();
	t = t * 1 ;
	for(var j=1;j<t;j++)
	{
		lab[j-1] = $("#x_axis"+j).val();
		statics[j-1] = $("#day_visit_num"+j).val();
		statics[j-1] = statics[j-1] * 1;
	}
}else if(type=='month'){

	t = t * 1 ;
	for(var j=1;j<=t;j++)
	{
		lab[j-1] = j+"일";
	}


	var d = $("#today_d").val();
	d = d * 1;

	var m = 0;

	for(var k=0;k<d;k++)
	{
		m = k + 1;
		statics[k] = $("#day_visit_num"+m).val();
		statics[k] = statics[k] * 1;
	}
	for(var l=k; l<t ; l++ )
	{
		statics[l] = 0;
	}
}
var chartData = {
	labels: lab, 
	datasets: [{
		type: 'bar',
		label: '방문자수',
		backgroundColor: "#E3D9AE",
		data: statics,
		borderColor: 'white',
		borderWidth: 2
	}]

};
window.onload = function() {
	var ctx = document.getElementById('canvas').getContext('2d');
	window.myMixedChart = new Chart(ctx, {
		type: 'bar',
		data: chartData,
		options: {
			responsive: true,
			tooltips: {
				mode: 'index',
				intersect: true
			}
		}
	});
};

document.getElementById('randomizeData').addEventListener('click', function() {
	chartData.datasets.forEach(function(dataset) {
		dataset.data = dataset.data.map(function() {
			return randomScalingFactor();
		});
	});
	window.myMixedChart.update();
});
</script>