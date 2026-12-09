<style>
ol {
	list-style: none;
}
::marker {
	display:none;
}

/* ⚙️ 관리자 설정 DB 기반 동적 스타일 바인딩 */
<?php
// 스타일 설정을 위해 데이터를 먼저 한 줄 읽어옵니다.
$style_config = sql_fetch(" select * from journal_page_manage order by id asc limit 1 ");

// 값이 비어있을 경우를 대비한 기본값 가드(Fallback) 정의
$title_size   = !empty($style_config['title_font_size'])   ? (int)$style_config['title_font_size'] : 16;
$title_weight = !empty($style_config['title_font_weight']) ? $style_config['title_font_weight'] : 'bold';
$title_color  = !empty($style_config['title_color'])       ? $style_config['title_color'] : '#000000';

$author_size   = !empty($style_config['author_font_size'])   ? (int)$style_config['author_font_size'] : 14;
$author_weight = !empty($style_config['author_font_weight']) ? $style_config['author_font_weight'] : 'normal';
$author_color  = !empty($style_config['author_color'])       ? $style_config['author_color'] : '#555555';

$gap_size      = isset($style_config['title_author_gap'])    ? (int)$style_config['title_author_gap'] : 10;
?>

/* 1. 논문 제목 스타일 적용 */
.pub-header h5 {
	font-size: <?php echo $title_size; ?>px !important;
	display: inline-block; /* 💡 제목 옆에 태그가 바짝 붙도록 인라인 처리 */
	margin: 0;
}

/* 2. 제목 블록과 저자(Writter) 블록 사이의 간격(Gap) 제어 */
.pub-header {
	margin-bottom: <?php echo $gap_size; ?>px !important;
	/* 🎨 [수정] 제목과 태그 정렬 레이아웃을 가로 정렬(Flex) 구조로 전환 */
	display: flex;
	align-items: center;
	flex-wrap: wrap;
	gap: 8px;
}

/* 💡 태그들을 묶어주는 인라인 정렬 가드 */
.pub-header .tag-wrapper {
	display: inline-flex;
	align-items: center;
	gap: 6px;
}

/* 3. 저자 텍스트 스타일 적용 (li 내부에 바로 찍히는 글자 제어) */
.pub-item {
	font-size: <?php echo $author_size; ?>px !important;
}
</style>
<?php
    $type = $_GET['type'];
	if( empty( $type  ) ){ $type = "Y";}
?>
<div id="sub_page">
	<div class="sub_bg">
		<div>
			<h2><?php echo $g5['title'] ?></h2>
			<span><?php echo $g5['title'] ?> - <?php echo $g5['sub_title'] ?></span>
		</div>
	</div>
	<div class="content">
		<div class="top_menu">
			<?php include(G5_THEME_SHOP_PATH.'/sub_topmenu.php'); ?>
		</div>
		<div class="sub_cont">
			<div class="float_box">
				<div class="fl_left">
					<?php include(G5_THEME_SHOP_PATH.'/left_menu.php'); ?>
				</div>
				<div class="fl_right">
					<h2 class="sub_title">Conferences/Journals</h2>
					<?php if( $type=='C'){?>
					<h3>International Conferences</h3>
					<?php }else if( $type=='J'){?>
					<h3>International Journals</h3>
					<?php }?>
					<div class="tab_menu">
							<ul>
								<li class="second_li <?php if( $type=='Y'){echo 'active';}?>" onclick="reload_page('Y');" style="cursor:pointer;">Years</li>
								<li class="second_li <?php if( $type=='J'){echo 'active';}?>" onclick="reload_page('J');" style="cursor:pointer;">Journals</li>
								<li class="second_li <?php if( $type=='C'){echo 'active';}?>" onclick="reload_page('C');" style="cursor:pointer;">Conferences</li>
							</ul>
						</div>
						<?php
						// 1. 관리자 설정 테이블에서 생성된 태그 명칭 및 스타일 로드
						$tag_config = $style_config;

						// 2. 검색에 사용할 태그들을 담을 배열 선언
						$search_tags = array();
						$tag_where_query = ""; // 쿼리에 주입할 조건문 저장 변수

						// 3. 주소창에서 현재 선택된 tag 파라미터 받아오기 및 정제
						$current_tag = isset($_GET['tag']) ? urldecode(trim($_GET['tag'])) : '';

						if ($current_tag !== '') {
							// 1번부터 10번 그룹까지 돌면서 현재 선택된 tag가 어떤 fulltag에 해당하는지 매칭 탐색
							for ($t = 1; $t <= 10; $t++) {
								$fulltag_val = isset($tag_config['fulltag'.$t]) ? trim($tag_config['fulltag'.$t]) : '';
								
								// 🔍 대소문자 구분 없는 비교를 위해 양쪽 다 소문자로 변환 후 매칭 검증
								if (strtolower($current_tag) === strtolower($fulltag_val)) {
									$search_tags[] = sql_real_escape_string($fulltag_val); // fulltagX 추가
									
									// 🔥 [확장] 서브 매칭 태그를 기존 3개에서 12개 범위로 확장 처리 완료
									for ($m = 1; $m <= 12; $m++) {
										$match_val = isset($tag_config['matchingtag'.$t.$m]) ? trim($tag_config['matchingtag'.$t.$m]) : '';
										if ($match_val !== '') {
											$search_tags[] = sql_real_escape_string($match_val);
										}
									}
									break; // 찾았으므로 메인 루프 탈출
								}
							}

							// 추출된 태그가 존재할 경우 SQL 조건문 생성 (text1 ~ text5 중 하나라도 포함되는지 검사)
							if (!empty($search_tags)) {
								// 🔠 [대소문자 무시] 데이터베이스 검색 시 대소문자를 무시하도록 각 문자열을 소문자화하여 매핑
								$lower_tags = array_map('strtolower', $search_tags);
								$tag_in_string = "'" . implode("', '", $lower_tags) . "'";
								
								// 🔍 LOWER() 함수를 사용해 칼럼의 대소문자 조건 제한 해제 및 무력화
								$tag_where_query = " AND (
									LOWER(text1) IN ({$tag_in_string}) OR 
									LOWER(text2) IN ({$tag_in_string}) OR 
									LOWER(text3) IN ({$tag_in_string}) OR 
									LOWER(text4) IN ({$tag_in_string}) OR 
									LOWER(text5) IN ({$tag_in_string})
								) ";
							}
						}
						?>

						<div class="tag_filter_zone">
							<div class="btn_tag_filter btn_tag_all <?php echo ($current_tag === '') ? 'active' : ''; ?>" onclick="filter_by_tag('all', this);">Show All</div>
							
							<?php 
							// 1번부터 10번까지의 fulltag 중 텍스트가 채워진 것만 매핑
							for($t=1; $t<=10; $t++) {
								$tag_text  = isset($tag_config['fulltag'.$t]) ? trim($tag_config['fulltag'.$t]) : '';
								$bg_color  = !empty($tag_config['backcolor'.$t]) ? $tag_config['backcolor'.$t] : '#e2e8f0';
								$font_col  = !empty($tag_config['fontcolor'.$t]) ? $tag_config['fontcolor'.$t] : '#333333';
								
								if($tag_text) {
									// 🔍 필터 탭 활성화 비교문도 대소문자 일치 처리 가드 적용
									$is_active_tag = (strtolower($current_tag) === strtolower($tag_text)) ? 'active' : '';
							?>
								<div class="btn_tag_filter <?php echo $is_active_tag; ?>" 
									 data-tagname="<?php echo get_text($tag_text); ?>"
									 style="background:<?php echo $bg_color; ?>; color:<?php echo $font_col; ?>;" 
									 onclick="filter_by_tag('<?php echo urlencode($tag_text); ?>', this);">
									<?php echo get_text($tag_text); ?>
								</div>
							<?php 
								}
							} 
							?>
						</div>
						
					<?php 
                        // 연도 최대치와 최소치를 구한다. 
                        $max_sql = "SELECT MAX(year) AS max_year
                                    FROM (
                                        SELECT year FROM g5_publications_international_conferences
                                        UNION ALL
                                        SELECT year FROM g5_publications_international_journals
                                    ) AS combined_years;";
                        $max = sql_fetch( $max_sql );
						$max = $max['max_year'];

                        $min_sql = "SELECT MIN(year) AS max_year
                                    FROM (
                                        SELECT year FROM g5_publications_international_conferences
                                        UNION ALL
                                        SELECT year FROM g5_publications_international_journals
                                    ) AS combined_years;";
                        $min = sql_fetch( $min_sql );
						$min = $min['max_year'];

                        if( $type == 'Y' ){
                            $sql = " SELECT * FROM ( 
										SELECT *, 'C' as cate from g5_publications_international_conferences WHERE category = 2 {$tag_where_query}
											UNION ALL
										SELECT *, 'J' as cate from g5_publications_international_journals WHERE 1=1 {$tag_where_query} 
									) AS COMBINED_YEAR  ORDER BY COMBINED_YEAR.order DESC";
							$res = sql_query( $sql );

							$count_c = 0;
							$count_j = 0;
                            
                            $info = array();
                            while( $data = sql_fetch_array( $res ) ){
                                $info[$data['year']][] = $data;
								if( $data['cate'] == 'C' && $data['year']){
									$count_c++;
								}else if( $data['cate'] == 'J'  && $data['year'] ){
									$count_j++;
								}
                            }

                            for( $i=$max; $i>=$min; $i-- ){
                               $count = isset($info[$i]) ? count( $info[$i] ) : 0;
										if( $count > 0 ){
                    ?>
                            <div class="s_title">
                                <h3><?php echo $i;?></h3>
                            </div>
						<?php }?>
                            <div class="pub detail_text_box">
                                <ol>
                                    <?php 
                                        if( $count > 0 ){
                                        foreach( $info[$i] as $pub ){         
                                    ?>
                                        <li class="pub-item">
											<div class="pub-header">
												<h5>[<?php echo $pub['cate'];?><?php 
													if( $pub['cate'] == 'C' ){
														echo $count_c;
														$count_c--;
													}else if( $pub['cate'] == 'J' ){
														echo $count_j;
														$count_j--;
													}
												?>]<?php echo " ".$pub['title'];?></h5> 
												
												<?php
													if( !empty( $pub['pdf_link'] ) ){ $pub['pdf'] = $pub['pdf_link']; }
													if( !empty( $pub['text1'] ) || !empty( $pub['text2'] ) || !empty( $pub['text3'] ) || !empty( $pub['text4'] ) || !empty( $pub['text5'] ) || !empty( $pub['text6'] ) ){
												?>
												<div class="tag-wrapper">
													<?php if( !empty( $pub['text1'] ) ){?>
													<div class="tag1" style="background:<?php echo $pub['background1'];?>;color:<?php echo $pub['color1'];?>;"><?php echo $pub['text1'];?></div>
													<?php }?>
													<?php if( !empty( $pub['text2'] ) ){?>
													<div class="tag2" style="background:<?php echo $pub['background2'];?>;color:<?php echo $pub['color2'];?>;"><?php echo $pub['text2'];?></div>
													<?php }?>
													<?php if( !empty( $pub['text3'] ) ){?>
													<div class="tag3" style="background:<?php echo $pub['background3'];?>;color:<?php echo $pub['color3'];?>;"><?php echo $pub['text3'];?></div>
													<?php }?>
													<?php if( !empty( $pub['text4'] ) ){?>
													<div class="tag3" style="background:<?php echo $pub['background4'];?>;color:<?php echo $pub['color4'];?>;"><?php echo $pub['text4'];?></div>
													<?php }?>
													<?php if( !empty( $pub['text5'] ) ){?>
													<div class="tag3" style="background:<?php echo $pub['background5'];?>;color:<?php echo $pub['color5'];?>;"><?php echo $pub['text5'];?></div>
													<?php }?>
													<?php if( !empty( $pub['text6'] ) ){?>
													<div class="tag1" style="background:<?php echo $pub['background6'];?>;color:<?php echo $pub['color6'];?>;"><?php echo $pub['text6'];?></div>
													<?php }?>
												</div>
												<?php }?>
											</div>												
											<?php echo $pub['writter'];?> 
                                            <?php
												if( !empty( $pub['pdf_link'] ) ){ $pub['pdf'] = $pub['pdf_link']; }
                                                if( !empty( $pub['pdf'] ) || !empty( $pub['github'] ) || !empty( $pub['youtube'] ) || !empty( $pub['slide'] ) ){
                                            ?>
                                            <div class="down_btn_box" >
												<?php if( !empty( $pub['pdf'] ) ){?>
												<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['pdf'];?>')" >PDF</button>
												<?php }?>
												<?php if( !empty( $pub['github'] ) ){?>
												<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['github'];?>')">GITHUB</button>
												<?php }?>
												<?php if( !empty( $pub['youtube'] ) ){?>
												<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['youtube'];?>')">YOUTUBE</button>
												<?php }?>
												<?php if( !empty( $pub['slide'] ) ){?>
												<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['slide'];?>')">SLIDE</button>
												<?php }?>
												<?php if( !empty( $pub['openriview'] ) ){?>
												<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['openriview'];?>')">OPENREVIEW</button>
												<?php }?>
												<?php if( !empty( $pub['project'] ) ){?>
												<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['project'];?>')">PROJECT</button>
												<?php }?>
												<?php if( !empty( $pub['dataset'] ) ){?>
												<button class="down_btn" type="button" onclick="window.open('<?php echo $pub['dataset'];?>')">DataSet</button>
												<?php }?>
											</div>
                                            <?php }?>
                                        </li>
                                    <?php } }?>
                                </ol>
					        </div>
                    <?php 
                            }
                        }
                        if( $type == "C" ){
						$sql = " SELECT *, 'C' as cate from g5_publications_international_conferences WHERE category = 2 {$tag_where_query} order by `order` desc ";
						$res = sql_query( $sql );

						$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_conferences WHERE category = 2 {$tag_where_query}";
						$count_res = sql_fetch( $count_sql );

						$count_c = $count_res['cnt'];
					?>
					<div class="pub detail_text_box" style="margin-top:20px;">
						<ol>
							<?php while( $data = sql_fetch_array( $res ) ){?>	
								<li class="pub-item">
									<div class="pub-header">
										<h5>[<?php echo $data['cate'];?><?php 
											if( $data['cate'] == 'C' ){
												echo $count_c;
												$count_c--;
											}
										?> Rhine]<?php echo " ".$data['title'];?></h5> 
										
										<?php
											if( !empty( $data['pdf_link'] ) ){ $data['pdf'] = $data['pdf_link']; }
											if( !empty( $data['text1'] ) || !empty( $data['text2'] ) || !empty( $data['text3'] ) || !empty( $data['text4'] ) || !empty( $data['text5'] ) || !empty( $data['text6'] ) ){
										?>
										<div class="tag-wrapper">
											<?php if( !empty( $data['text1'] ) ){?>
											<div class="tag1" style="background:<?php echo $data['background1'];?>;color:<?php echo $data['color1'];?>;"><?php echo $data['text1'];?></div>
											<?php }?>
											<?php if( !empty( $data['text2'] ) ){?>
											<div class="tag2" style="background:<?php echo $data['background2'];?>;color:<?php echo $data['color2'];?>;"><?php echo $data['text2'];?></div>
											<?php }?>
											<?php if( !empty( $data['text3'] ) ){?>
											<div class="tag3" style="background:<?php echo $data['background3'];?>;color:<?php echo $data['color3'];?>;"><?php echo $data['text3'];?></div>
											<?php }?>
											<?php if( !empty( $data['text4'] ) ){?>
											<div class="tag3" style="background:<?php echo $data['background4'];?>;color:<?php echo $data['color4'];?>;"><?php echo $data['text4'];?></div>
											<?php }?>
											<?php if( !empty( $data['text5'] ) ){?>
											<div class="tag3" style="background:<?php echo $data['background5'];?>;color:<?php echo $data['color5'];?>;"><?php echo $data['text5'];?></div>
											<?php }?>
											<?php if( !empty( $data['text6'] ) ){?>
											<div class="tag1" style="background:<?php echo $data['background6'];?>;color:<?php echo $data['color6'];?>;"><?php echo $data['text6'];?></div>
											<?php }?>
										</div>
										<?php }?>
									</div>												
									<?php echo $data['writter'];?> 
									<?php
										if( !empty( $data['pdf_link'] ) ){ $data['pdf'] = $data['pdf_link']; }
										if( !empty( $data['pdf'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
									?>
									<div class="down_btn_box" >
										<?php if( !empty( $data['pdf'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['pdf'];?>')" >PDF</button>
										<?php }?>
										<?php if( !empty( $data['github'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['github'];?>')">GITHUB</button>
										<?php }?>
										<?php if( !empty( $data['youtube'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['youtube'];?>')">YOUTUBE</button>
										<?php }?>
										<?php if( !empty( $data['slide'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['slide'];?>')">SLIDE</button>
										<?php }?>
										<?php if( !empty( $data['openriview'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['openriview'];?>')">OPENREVIEW</button>
										<?php }?>
										<?php if( !empty( $data['project'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['project'];?>')">PROJECT</button>
										<?php }?>
										<?php if( !empty( $data['dataset'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['dataset'];?>')">DataSet</button>
										<?php }?>
									</div>
									<?php }?>
								</li>				
							<?php }?>
						</ol>
					</div>
                    <?php }?>
                    <?php if( $type == "J" ){?>
					<?php 
						$sql = " SELECT *, 'J' as cate from g5_publications_international_journals WHERE 1=1 {$tag_where_query} order by `order` desc ";
						$res = sql_query( $sql );

						$count_sql = " SELECT COUNT(*) as cnt from g5_publications_international_journals WHERE 1=1 {$tag_where_query}";
						$count_res = sql_fetch( $count_sql );

						$count_j = $count_res['cnt'];
					?>
					<div class="pub detail_text_box" style="margin-top:20px;">
						<ol>
							<?php while( $data = sql_fetch_array( $res ) ){?>	
								<li class="pub-item">
									<div class="pub-header">
										<h5>[<?php echo $data['cate'];?><?php 
											if( $data['cate'] == 'J' ){
												echo $count_j;
												$count_j--;
											}
										?>]<?php echo " ".$data['title'];?></h5> 
										
										<?php
											if( !empty( $data['pdf_link'] ) ){ $data['pdf'] = $data['pdf_link']; }
											if( !empty( $data['text1'] ) || !empty( $data['text2'] ) || !empty( $data['text3'] ) || !empty( $data['text4'] ) || !empty( $data['text5'] ) || !empty( $data['text6'] ) ){
										?>
										<div class="tag-wrapper">
											<?php if( !empty( $data['text1'] ) ){?>
											<div class="tag1" style="background:<?php echo $data['background1'];?>;color:<?php echo $data['color1'];?>;"><?php echo $data['text1'];?></div>
											<?php }?>
											<?php if( !empty( $data['text2'] ) ){?>
											<div class="tag2" style="background:<?php echo $data['background2'];?>;color:<?php echo $data['color2'];?>;"><?php echo $data['text2'];?></div>
											<?php }?>
											<?php if( !empty( $data['text3'] ) ){?>
											<div class="tag3" style="background:<?php echo $data['background3'];?>;color:<?php echo $data['color3'];?>;"><?php echo $data['text3'];?></div>
											<?php }?>
											<?php if( !empty( $data['text4'] ) ){?>
											<div class="tag3" style="background:<?php echo $data['background4'];?>;color:<?php echo $data['color4'];?>;"><?php echo $data['text4'];?></div>
											<?php }?>
											<?php if( !empty( $data['text5'] ) ){?>
											<div class="tag3" style="background:<?php echo $data['background5'];?>;color:<?php echo $data['color5'];?>;"><?php echo $data['text5'];?></div>
											<?php }?>
											<?php if( !empty( $data['text6'] ) ){?>
											<div class="tag1" style="background:<?php echo $data['background6'];?>;color:<?php echo $data['color6'];?>;"><?php echo $data['text6'];?></div>
											<?php }?>
										</div>
										<?php }?>
									</div>												
									<?php echo $data['writter'];?> 
									<?php
										if( !empty( $data['pdf_link'] ) ){ $data['pdf'] = $data['pdf_link']; }
										if( !empty( $data['pdf'] ) || !empty( $data['github'] ) || !empty( $data['youtube'] ) || !empty( $data['slide'] ) ){
									?>
									<div class="down_btn_box" >
										<?php if( !empty( $data['pdf'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['pdf'];?>')" >PDF</button>
										<?php }?>
										<?php if( !empty( $data['github'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['github'];?>')">GITHUB</button>
										<?php }?>
										<?php if( !empty( $data['youtube'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['youtube'];?>')">YOUTUBE</button>
										<?php }?>
										<?php if( !empty( $data['slide'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['slide'];?>')">SLIDE</button>
										<?php }?>
										<?php if( !empty( $data['openriview'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['openriview'];?>')">OPENREVIEW</button>
										<?php }?>
										<?php if( !empty( $data['project'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['project'];?>')">PROJECT</button>
										<?php }?>
										<?php if( !empty( $data['dataset'] ) ){?>
										<button class="down_btn" type="button" onclick="window.open('<?php echo $data['dataset'];?>')">DataSet</button>
										<?php }?>
									</div>
									<?php }?>
								</li>				
							<?php }?>
						</ol>
					</div>
                    <?php }?>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
$(document).ready(function(){
	$('.second_li').click(function() {
		$('.second_li').removeClass('active');
		$(this).addClass('active');
		
		$('.history2').hide();
		$('#' + $(this).attr('id') + '_page').show();
	});
});

function reload_page( char )
{
    window.location.href = "/publications_01.php?type=" + char;
}

function filter_by_tag(targetTag, element) {
    var currentActiveLi = $('.tab_menu ul li.active');
    var type = 'Y';

    if (currentActiveLi.length > 0) {
        var onclickAttr = currentActiveLi.attr('onclick');
        if (onclickAttr.indexOf('Y') !== -1) {
            type = 'Y';
        } else if (onclickAttr.indexOf('J') !== -1) {
            type = 'J';
        } else if (onclickAttr.indexOf('C') !== -1) {
            type = 'C';
        }
    }

    targetTag = decodeURIComponent(targetTag).trim();

    if (targetTag === 'all' || targetTag === '') {
        window.location.href = "/publications_01.php?type=" + type;
    } else {
        window.location.href = "/publications_01.php?type=" + type + "&tag=" + encodeURIComponent(targetTag);
    }
}
</script>