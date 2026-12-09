<?php
	
	// Local dev check: skip the https redirect and use relative links on localhost
	$is_local = in_array(preg_replace('/:\d+$/', '', (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '')), array('localhost', '127.0.0.1'));
	if(!$is_local && !isset($_SERVER["HTTPS"])) { header('Location: https://sanctusfactory.com/'); }
	//Check Mobile
    $mAgent = array("iPhone","iPod","Android","Blackberry", 
        "Opera Mini", "Windows ce", "Nokia", "sony" );
    $chkMobile = false;
    for($i=0; $i<sizeof($mAgent); $i++){
        if(stripos( $_SERVER['HTTP_USER_AGENT'], $mAgent[$i] )){
            $chkMobile = true;
            break;
        }
    }
?>
<html lang="en">
	<head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="/css/entrance.css?ver=20230419002">
        <title>Sanctusfactory</title>
    </head>
    <body>
        <div id="mainWrap">
            <div class="loginArea">
				<div class="entrance_middle">
					<?php if( $chkMobile ){?>
					<div class="loginBox loginBox1">			
					<?php }else{?>
					<div class="loginBox loginBox1" onmouseover="zoomIn(this);" onmouseout="zoomOut(this);">		
					<?php }?>
						<h2><strong>Homepage</strong> </h2>
						<h1><img src="/data/logo/202212151811424888.png" style="width:80%;margin-top:1rem;"></h1>
						<button onclick="location.href='<?php echo $is_local ? '/u-aim/' : 'https://sanctusfactory.com/u-aim'; ?>';">Click</button>
					</div>

					<?php if( $chkMobile ){?>
					<div class="loginBox">
					<?php }else{?>
					<div class="loginBox" onmouseover="zoomIn(this);" onmouseout="zoomOut(this);">
					<?php }?>
						<h2><strong>CAUSALSENSE</strong></h2>
						<h1><img src="/data/logo/san.png" style="width:80%;margin-top:1rem;"></h1>
						<button onclick="alert('Coming Soon!');">Click</button>

					</div>
				</div>
            </div>
        </div>
	</body>
</html>
<script>
  function zoomIn(event) {
    event.style.transform = "scale(1.2)";
    event.style.zIndex = 1;
    event.style.transition = "all 0.5s";
  }

  function zoomOut(event) {
    event.style.transform = "scale(1)";
    event.style.zIndex = 0;
    event.style.transition = "all 0.5s";
  }
</script>