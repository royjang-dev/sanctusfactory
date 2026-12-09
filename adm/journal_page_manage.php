<?php
$sub_menu = '500300'; // 관리자 메뉴 구조에 맞게 적절히 변경하여 사용하세요
include_once('./_common.php');

// 관리자 권한 체크
auth_check($auth[$sub_menu], 'w');

// 1. POST 요청 처리 (저장 및 업데이트 프로세스)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 보안 토큰 체크 (그누보드 순정 세션 토큰)
    check_admin_token();

    // 기본 스타일 및 가운뎃점 간격 변수 필터링
    $title_font_size   = (int)$_POST['title_font_size'];
    $title_font_weight = sql_real_escape_string(strip_tags($_POST['title_font_weight']));
    $title_color       = sql_real_escape_string(strip_tags($_POST['title_color']));
    
    $author_font_size   = (int)$_POST['author_font_size'];
    $author_font_weight = sql_real_escape_string(strip_tags($_POST['author_font_weight']));
    $author_color       = sql_real_escape_string(strip_tags($_POST['author_color']));
    
    $title_author_gap   = (int)$_POST['title_author_gap'];

    // 동적 SQL 생성을 위한 배열 선언
    $sql_fields = array(
        "title_font_size = '{$title_font_size}'",
        "title_font_weight = '{$title_font_weight}'",
        "title_color = '{$title_color}'",
        "author_font_size = '{$author_font_size}'",
        "author_font_weight = '{$author_font_weight}'",
        "author_color = '{$author_color}'",
        "title_author_gap = '{$title_author_gap}'"
    );

    // fulltag, backcolor, fontcolor 및 matchingtag 반복문 처리
    for ($i = 1; $i <= 10; $i++) {
        $fulltag_val   = sql_real_escape_string($_POST['fulltag'.$i]);
        $backcolor_val = sql_real_escape_string(strip_tags($_POST['backcolor'.$i]));
        $fontcolor_val = sql_real_escape_string(strip_tags($_POST['fontcolor'.$i]));

        $sql_fields[] = "fulltag{$i} = '{$fulltag_val}'";
        $sql_fields[] = "backcolor{$i} = '{$backcolor_val}'";
        $sql_fields[] = "fontcolor{$i} = '{$fontcolor_val}'";

        // [보완] matchingtag 서브 루프 한계를 3에서 12까지 확장
        for ($j = 1; $j <= 12; $j++) {
            $matching_key = "matchingtag" . $i . $j;
            // XSS 가드 및 안전한 문자열 이스케이프 처리
            $matching_val = isset($_POST[$matching_key]) ? sql_real_escape_string(strip_tags(trim($_POST[$matching_key]))) : '';
            $sql_fields[] = "{$matching_key} = '{$matching_val}'";
        }
    }

    // DB 데이터 존재 여부 확인
    $sql_check = " select id from journal_page_manage order by id asc limit 1 ";
    $row_check = sql_fetch($sql_check);

    if (isset($row_check['id']) && $row_check['id']) {
        // 데이터가 있으면 UPDATE
        $sql_save = " update journal_page_manage set " . implode(", ", $sql_fields) . " where id = '{$row_check['id']}' ";
        $msg = "성공적으로 수정되었습니다.";
    } else {
        // 데이터가 없으면 INSERT
        $sql_fields[] = "created_at = '" . G5_TIME_YMDHIS . "'";
        $sql_save = " insert into journal_page_manage set " . implode(", ", $sql_fields);
        $msg = "성공적으로 등록되었습니다.";
    }

    sql_query($sql_save);

    // 프로세스 완료 후 리다이렉트
    goto_url('./journal_page_manage.php', $msg);
}

// 2. GET 요청 처리 (데이터 조회 및 폼 출력)
$g5['title'] = '논문 페이지 스타일 및 태그 관리';
include_once(G5_ADMIN_PATH . '/admin.head.php');

// DB에서 현재 세팅값 한 줄 가져오기
$sql = " select * from journal_page_manage order by id asc limit 1 ";
$config_data = sql_fetch($sql);

// 초기 진입 시 기본값 정의
$current_title_size   = isset($config_data['title_font_size'])   ? (int)$config_data['title_font_size'] : 24;
$current_title_weight = isset($config_data['title_font_weight']) ? $config_data['title_font_weight']    : 'bold';
$current_title_color  = isset($config_data['title_color'])       ? $config_data['title_color']          : '#000000';

$current_author_size   = isset($config_data['author_font_size'])   ? (int)$config_data['author_font_size'] : 14;
$current_author_weight = isset($config_data['author_font_weight']) ? $config_data['author_font_weight']    : 'normal';
$current_author_color  = isset($config_data['author_color'])       ? $config_data['author_color']          : '#555555';

$current_gap           = isset($config_data['title_author_gap'])   ? (int)$config_data['title_author_gap'] : 15;
?>

<style>
    .tag-group-box { border: 1px solid #e2e8f0; background: #f8fafc; padding: 15px; margin-bottom: 15px; border-radius: 4px; }
    .tag-group-title { font-weight: bold; color: #1e3a8a; margin-bottom: 10px; border-bottom: 1px solid #cbd5e1; padding-bottom: 5px; }
    
    /* 태그 정보 입력을 가로로 정렬하기 위한 Flex 레이아웃 */
    .tag-main-flex { display: flex; gap: 15px; margin-bottom: 10px; align-items: flex-end; }
    .tag-main-flex .field-tag { flex: 2; }
    .tag-main-flex .field-color { flex: 1; }
    
    /* [수정] 서브 매칭 태그용 그리드 Flex 스타일 조정 */
    .matching-flex { 
        display: flex; 
        gap: 10px; 
        margin-top: 8px; 
        flex-wrap: wrap; /* 화면 너비 조절 및 줄바꿈 허용 */
    }
    .matching-flex input { 
        /* 4개씩 등분 정렬 계산 (여백(gap) 크기 10px씩 3칸분을 뺀 공간 분할) */
        width: calc((100% - 30px) / 4); 
        flex: none; /* 고정 크기 유지 */
        box-sizing: border-box;
    }
    .tag-info-text { font-size: 11px; color: #64748b; margin-top: 15px; font-weight: bold; }
</style>

<div class="boxContainer">
    <h2>논문 상세 페이지 스타일 & 태그 설정</h2>

    <form name="fjournalmanage" id="fjournalmanage" action="./journal_page_manage.php" method="post" autocomplete="off">
        <input type="hidden" name="token" value="<?php echo get_admin_token(); ?>">

        <h3 class="anc_h3" style="margin-top:20px;margin-bottom:20px;">1. 제목 및 저자 텍스트 스타일</h3>
        <div class="tbl_frm01 tbl_wrap">
            <table>
                <colgroup>
                    <col class="grid_4">
                    <col>
                </colgroup>
                <tbody>
                    <tr>
                        <th scope="row">논문 제목 스타일</th>
                        <td>
                            <label for="title_font_size">크기:</label>
                            <input type="number" name="title_font_size" value="<?php echo $current_title_size; ?>" id="title_font_size" class="frm_input numeric" style="width:70px; text-align:right;"> px
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">저자 텍스트 스타일</th>
                        <td>
                            <label for="author_font_size">크기:</label>
                            <input type="number" name="author_font_size" value="<?php echo $current_author_size; ?>" id="author_font_size" class="frm_input numeric" style="width:70px; text-align:right;"> px
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="title_author_gap">제목-저자 간격</label></th>
                        <td>
                            <input type="number" name="title_author_gap" value="<?php echo $current_gap; ?>" id="title_author_gap" class="frm_input numeric" style="width:70px; text-align:right;"> px
                            <span class="frm_info">제목 블록과 저자 블록 사이의 여백(Margin) 두께를 설정합니다.</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h3 class="anc_h3" style="margin-top:30px;margin-bottom:20px;">2. 태그 스타일 및 서브 매칭 태그 설정 (1번 ~ 10번 그룹)</h3>
        <div style="background:#fff; border:1px solid #d1dee2; border-top:0;">
            <?php 
            for ($i = 1; $i <= 10; $i++) { 
                $val_fulltag   = isset($config_data['fulltag'.$i]) ? get_text($config_data['fulltag'.$i]) : '';
                $val_backcolor = isset($config_data['backcolor'.$i]) ? get_text($config_data['backcolor'.$i]) : '';
                $val_fontcolor = isset($config_data['fontcolor'.$i]) ? get_text($config_data['fontcolor'.$i]) : '';
            ?>
                <div class="tag-group-box">
                    <div class="tag-group-title"># 태그 그룹 <?php echo $i; ?></div>
                    
                    <div class="tag-main-flex">
                        <div class="field-tag">
                            <label style="font-weight:600; display:inline-block; margin-bottom:4px;">대표 태그 명칭 (fulltag<?php echo $i; ?>)</label>
                            <input type="text" name="fulltag<?php echo $i; ?>" value="<?php echo $val_fulltag; ?>" class="frm_input" style="width:100%; font-weight:600;">
                        </div>
                        <div class="field-color">
                            <label style="font-weight:600; display:inline-block; margin-bottom:4px;">배경색 (backcolor<?php echo $i; ?>)</label>
                            <input type="text" name="backcolor<?php echo $i; ?>" value="<?php echo $val_backcolor; ?>" class="frm_input" placeholder="#FFFFFF" style="width:100%;">
                        </div>
                        <div class="field-color">
                            <label style="font-weight:600; display:inline-block; margin-bottom:4px;">글자색 (fontcolor<?php echo $i; ?>)</label>
                            <input type="text" name="fontcolor<?php echo $i; ?>" value="<?php echo $val_fontcolor; ?>" class="frm_input" placeholder="#000000" style="width:100%;">
                        </div>
                    </div>
                    
                    <div class="tag-info-text">🔽 하위 매칭 태그 목록 (matchingtag<?php echo $i; ?>1 ~ <?php echo $i; ?>12)</div>
                    <div class="matching-flex">
                        <?php 
                        for ($j = 1; $j <= 12; $j++) { 
                            $matching_field = 'matchingtag' . $i . $j;
                            $val_matching = isset($config_data[$matching_field]) ? get_text($config_data[$matching_field]) : '';
                        ?>
                            <input type="text" name="<?php echo $matching_field; ?>" value="<?php echo $val_matching; ?>" class="frm_input" placeholder="서브태그 <?php echo $j; ?>">
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="btn_confirm01 btn_confirm" style="margin-top:20px;">
            <input type="submit" value="스타일 및 태그 저장" class="btn_submit" accesskey="s">
            <a href="./" class="btn_cancel">취소</a>
        </div>
    </form>
</div>

<?php
include_once(G5_ADMIN_PATH . '/admin.tail.php');
?>