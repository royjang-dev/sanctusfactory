<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
include_once(G5_LIB_PATH.'/thumbnail.lib.php');
include_once($board_skin_path.'/skin.lib.php');


?>

<script src="/skin/board/uaim_activity/masonry.pkgd.min.js"></script>
<script src="/skin/board/uaim_activity/imagesloaded.pkgd.min.js"></script>
<link rel="stylesheet" href="/skin/board/uaim_activity/style.css">

<!-- 게시판 목록 시작 { -->
<div id="sub_page">
	<div class="sub_bg">
		<div>
			<h2>
				<?php 
					if( $bo_table=='activity' )
					{ echo 'Family';}
					else if( $bo_table=='papers' )
					{ echo 'Publications';}
					else{echo $board['bo_subject'] ;}
				?>
			</h2>
			<span><?php 
					if( $bo_table=='activity' )
					{ echo 'Family';}
					else if( $bo_table=='papers' )
					{ echo 'Publications';}
					else{echo $board['bo_subject'] ;}
				  ?> - <?php echo $board['bo_subject'] ?>
			</span>
		</div>
	</div>

    <?php if ($is_category) { ?>
    <nav id="bo_cate">
        <h2><?php echo $board['bo_subject'] ?> 카테고리</h2>
        <ul id="bo_cate_ul">
            <?php echo $category_option ?>
        </ul>
    </nav>
    <?php } ?>
	
<div class="content sub_cont">
	<div class="float_box">
	<div class="fl_left">
		<?php include(G5_THEME_SHOP_PATH.'/left_menu.php'); ?>
	</div>
	<div class="fl_right">
	<h2 class="sub_title"><?php echo $board['bo_subject'] ?></h2>
	
	<form name="fboardlist"  id="fboardlist" action="<?php echo G5_BBS_URL; ?>/board_list_update.php" onsubmit="return fboardlist_submit(this);" method="post">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="sfl" value="<?php echo $sfl ?>">
    <input type="hidden" name="stx" value="<?php echo $stx ?>">
    <input type="hidden" name="spt" value="<?php echo $spt ?>">
    <input type="hidden" name="sst" value="<?php echo $sst ?>">
    <input type="hidden" name="sod" value="<?php echo $sod ?>">
    <input type="hidden" name="page" value="<?php echo $page ?>">
    <input type="hidden" name="sw" value="">

    <!-- 게시판 페이지 정보 및 버튼 시작 { -->
    <div id="bo_btn_top">
        <div id="bo_list_total">
            <span>Total <?php echo number_format($total_count) ?>건</span>
            <?php echo $page ?> 페이지
        </div>

        <?php if ($rss_href || $write_href) { ?>
        <ul class="btn_bo_user">
        	<?php if ($admin_href) { ?><li class="list_btn_admin"><a href="<?php echo $admin_href ?>" class="btn_admin btn" title="관리자"><i class="fa fa-cog fa-spin fa-fw"></i><span>관리자</span></a></li><?php } ?>
            <?php if ($rss_href) { ?><li class="list_btn_rss"><a href="<?php echo $rss_href ?>" class="btn_b01 btn" title="RSS"><i class="fa fa-rss" aria-hidden="true"></i><span>RSS</span></a></li><?php } ?>
        	<li>
        		<button type="button" class="btn_more_opt is_list_btn btn_b01 btn" title="게시판 리스트 옵션"><i class="fa fa-ellipsis-v" aria-hidden="true"></i><span>게시판 옵션</span></button>
        		<?php if ($is_checkbox) { ?>	
		        <ul class="more_opt is_list_btn">  
		            <li><button type="submit" name="btn_submit" value="선택삭제" onclick="document.pressed=this.value"><i class="fa fa-trash-o" aria-hidden="true"></i> 선택삭제</button></li>
		            <li><button type="submit" name="btn_submit" value="선택복사" onclick="document.pressed=this.value"><i class="fa fa-files-o" aria-hidden="true"></i> 선택복사</button></li>
		            <li><button type="submit" name="btn_submit" value="선택이동" onclick="document.pressed=this.value"><i class="fa fa-arrows" aria-hidden="true"></i> 선택이동</button></li>
		        </ul>
		        <?php } ?>
        	</li>
        	<?php }  ?>
            <?php if ($write_href) { ?><li class="list_btn_write"><a href="<?php echo $write_href ?>" class="btn_b01 btn" title="글쓰기"><i class="fa fa-pencil" aria-hidden="true"></i><span>글쓰기</span></a></li><?php } ?>
        	<?php if ($is_admin == 'super' || $is_auth) {  ?>
        </ul>
        <?php } ?>
    </div>
    <!-- } 게시판 페이지 정보 및 버튼 끝 -->

	<?php if ($is_checkbox) { ?>
    <div id="gall_allchk" class="all_chk chk_box">
        <input type="checkbox" id="chkall" onclick="if (this.checked) all_checked(true); else all_checked(false);" class="selec_chk">
    	<label for="chkall">
        	<span></span>
        	<b class="sound_only">현재 페이지 게시물 </b>전체선택
        </label>
    </div>
    <?php } ?>

	<div class="gw_gl_s_box">
		<ul id="gw_gl_s" class="gall_row">
			<?php for ($i=0; $i<count($list); $i++) {

				$classes = array();
				
				$classes[] = 'gw_gl_li';
				$classes[] = 'col-gn-'.$bo_gallery_cols;

				if( $wr_id && $wr_id == $list[$i]['wr_id'] ){
					$classes[] = 'gall_now';
				}
			 ?>
			<li class="<?php echo implode(' ', $classes); ?>">
				<div class="box">
					<div class="gall_chk chk_box">
						<?php if ($is_checkbox) { ?>
						<input type="checkbox" name="chk_wr_id[]" value="<?php echo $list[$i]['wr_id'] ?>" id="chk_wr_id_<?php echo $list[$i]['wr_id'] ?>" class="selec_chk">
						<label for="chk_wr_id_<?php echo $list[$i]['wr_id'] ?>">
							<span></span>
							<b class="sound_only"><?php echo $list[$i]['subject'] ?></b>
						</label>
						
						<?php } ?>
						<span class="sound_only">
							<?php
							if ($wr_id == $list[$i]['wr_id'])
								echo "<span class=\"bo_current\">열람중</span>";
							else
								echo $list[$i]['num'];
							 ?>
						</span>
					</div>
					<div class="con">
						<span class="more"><?php echo $event_str; ?></span>	
							<div class="img">
								<a href="<?php echo $list[$i]['href'] ?>">
								<!-- 썸네일 이미지 없을 때 -->
								<?php
								$thumb = get_list_thumbnail2($board['bo_table'], $list[$i]['wr_id'], $board['bo_gallery_width'], 0, false, true);
								if ($list[$i]['is_notice']) { // 공지사항
									if($thumb['src']) {
										$img_content = '<img src="'.$thumb['src'].'" alt="'.$thumb['alt'].'" >';
									} else {
										$img_content = '<div class="no_thumb"><i class="fa fa-bookmark"></i><span>공지</span></div>';
									}
								} else if ($list[$i]['icon_secret']) { // 비밀글
									$img_content = '<div class="no_thumb"><i class="fa fa-lock"></i><span>Secret</span></div>';
								} else {
									if($thumb['src']) {
										$img_content = '<img src="'.$thumb['src'].'" alt="'.$thumb['alt'].'" >';
									} else {
										$img_content = '<div class="no_thumb"><i class="fa fa-picture-o"></i><span>No Image</span></div>';
									}
								}
								echo $img_content;
								?>
								</a>
							</div>
						<div class="txt">
							<div class="title">
								<?php if ($is_category && $list[$i]['ca_name']) { ?>
								<span class="bo_cate_link"><?php echo $list[$i]['ca_name'] ?></span>
								<?php } ?>
								<a href="<?php echo $list[$i]['href'] ?>" class="bo_tit"> 
									<?php //echo $list[$i]['icon_reply']; ?>
									<!-- 갤러리 댓글기능 사용시 주석을 제거하세요. -->
									<span class="bo_tit_sub"><?php echo $list[$i]['subject'] ?></span>                   
									<?php
									// if ($list[$i]['file']['count']) { echo '<'.$list[$i]['file']['count'].'>'; }
									if ($list[$i]['icon_new']) echo "<span class=\"new_icon\">N<span class=\"sound_only\">새글</span></span>";
									if (isset($list[$i]['icon_hot'])) echo rtrim($list[$i]['icon_hot']);
									//if (isset($list[$i]['icon_file'])) echo rtrim($list[$i]['icon_file']);
									//if (isset($list[$i]['icon_link'])) echo rtrim($list[$i]['icon_link']);
									if (isset($list[$i]['icon_secret'])) echo rtrim($list[$i]['icon_secret']);
									?>
									<?php if ($list[$i]['comment_cnt']) { ?><span class="sound_only">댓글</span><span class="cnt_cmt">+<?php echo $list[$i]['wr_comment']; ?></span><span class="sound_only">개</span><?php } ?>
								 </a>
							</div>
							<a href="<?php echo $list[$i]['href'] ?>" class="subs"><?php echo utf8_strcut(strip_tags($list[$i]['wr_content']), 68, '..'); ?></a>
							<a href="<?php echo $list[$i]['href'] ?>" class="more_btn">More</a>
						</div>
					</div>
					<!-- .con 끝 -->
				</div>
				<!-- .box 끝 -->
			</li>
			<?php } ?>
			<?php if (count($list) == 0) { echo "<li class=\"gw_gl_empty\">게시물이 없습니다.</li>"; } ?>
		</ul>
	</div>
	
	<?php if ($list_href || $is_checkbox || $write_href) { ?>
    <div class="bo_fx">
        <?php if ($list_href || $write_href) { ?>
        <ul class="btn_bo_user">
        	<?php if ($admin_href) { ?><li><a href="<?php echo $admin_href ?>" class="btn_admin btn" title="관리자"><i class="fa fa-cog fa-spin fa-fw"></i><span class="sound_only">관리자</span></a></li><?php } ?>
            <?php if ($rss_href) { ?><li><a href="<?php echo $rss_href ?>" class="btn_b01 btn" title="RSS"><i class="fa fa-rss" aria-hidden="true"></i><span class="sound_only">RSS</span></a></li><?php } ?>
            <?php if ($write_href) { ?><li><a href="<?php echo $write_href ?>" class="btn_b01 btn" title="글쓰기"><i class="fa fa-pencil" aria-hidden="true"></i><span>글쓰기</span></a></li><?php } ?>
        </ul>
        <?php } ?>
    </div>
    <?php } ?> 
    </form>
</div>
</div>
</div>
</div>

<script>
var page = 1;
$(window).load(function(){

	var ajaxLoaded = false;
	
	var $grid = $('#bo_gall .gall_row').masonry();

	var offset = $(".gw_gl_s_box").offset();
	$(window).scroll(function() {
		/*
		if($(this).scrollTop()> offset.top) {
			$('.bo_gall').css({position: 'fixed', top: '0px', left: '0px'});
			$(".gw_gl_s_box").css({"margin-top":"50px"});
		} else {
			$('.bo_gall').css({position: 'static'});
			$(".gw_gl_s_box").css({"margin-top":"0px"});
		}
		*/
		
		if($(this).scrollTop() + $(window).height() > ($(document).height() - 200)) {
			if(ajaxLoaded == true){return false;}
			ajaxLoaded = true;

			page++;
			var curr_page = page;
			var tmpNum = "";

			var data = {
				bo_table: '<?php echo $bo_table; ?>', 
				page: curr_page,
				sod : '<?php echo $sod; ?>', 
				sop: '<?php echo $sop; ?>', 
				sst : '<?php echo $sst; ?>', 
				sca: '<?php echo $sca; ?>', 
				sfl: '<?php echo $sfl; ?>', 
				stx: '<?php echo $stx; ?>', 
				loaded: tmpNum
			};

			//console.log(data);

			$.ajax({
				url: '<?php echo $board_skin_url;?>/list.skin.ajax.php',
				type: 'post',
				dataType: 'html',
				data: {
					bo_table: '<?php echo $bo_table; ?>', 
					page: curr_page, 
					sod : '<?php echo $sod; ?>',
					sop: '<?php echo $sop; ?>',
					sst : '<?php echo $sst; ?>',
					sca: '<?php echo $sca; ?>',
					sfl: '<?php echo $sfl; ?>',
					stx: '<?php echo $stx; ?>',
					loaded: tmpNum
				},
				success: function(html){
					$grid.append( html ).masonry( 'appended', $('#bo_gall .gall_row li[data-page='+curr_page+']') );

					$grid.imagesLoaded().progress( function() {
						$grid.masonry('layout');
					});
				},
				error: function(err,stat,msg) {
					alert('통신에러 발생 : ' + msg);
				}, 
				complete : function(){
					ajaxLoaded = false;
				}
			});
		}
		
		
	});
});
</script>

<?php if($is_checkbox) { ?>
<noscript>
<p>자바스크립트를 사용하지 않는 경우<br>별도의 확인 절차 없이 바로 선택삭제 처리하므로 주의하시기 바랍니다.</p>
</noscript>
<?php } ?>

<?php if ($is_checkbox) { ?>
<script>
function all_checked(sw) {
    var f = document.fboardlist;

    for (var i=0; i<f.length; i++) {
        if (f.elements[i].name == "chk_wr_id[]")
            f.elements[i].checked = sw;
    }
}

function fboardlist_submit(f) {
    var chk_count = 0;

    for (var i=0; i<f.length; i++) {
        if (f.elements[i].name == "chk_wr_id[]" && f.elements[i].checked)
            chk_count++;
    }

    if (!chk_count) {
        alert(document.pressed + "할 게시물을 하나 이상 선택하세요.");
        return false;
    }

    if(document.pressed == "선택복사") {
        select_copy("copy");
        return;
    }

    if(document.pressed == "선택이동") {
        select_copy("move");
        return;
    }

    if(document.pressed == "선택삭제") {
        if (!confirm("선택한 게시물을 정말 삭제하시겠습니까?\n\n한번 삭제한 자료는 복구할 수 없습니다\n\n답변글이 있는 게시글을 선택하신 경우\n답변글도 선택하셔야 게시글이 삭제됩니다."))
            return false;

        f.removeAttribute("target");
        f.action = g5_bbs_url+"/board_list_update.php";
    }

    return true;
}

// 선택한 게시물 복사 및 이동
function select_copy(sw) {
    var f = document.fboardlist;

    if (sw == 'copy')
        str = "복사";
    else
        str = "이동";

    var sub_win = window.open("", "move", "left=50, top=50, width=500, height=550, scrollbars=1");

    f.sw.value = sw;
    f.target = "move";
    f.action = g5_bbs_url+"/move.php";
    f.submit();
}

// 게시판 리스트 관리자 옵션
jQuery(function($){
    $(".btn_more_opt.is_list_btn").on("click", function(e) {
        e.stopPropagation();
        $(".more_opt.is_list_btn").toggle();
    });
    $(document).on("click", function (e) {
        if(!$(e.target).closest('.is_list_btn').length) {
            $(".more_opt.is_list_btn").hide();
        }
    });
});
</script>
<?php } ?>
<!-- } 게시판 목록 끝 -->