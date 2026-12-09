<?php
$sub_menu = '500200'; // 관리자 메뉴 구조에 맞게 적절히 변경하여 사용하세요
include_once('./_common.php');

// 관리자 권한 체크
auth_check($auth[$sub_menu], 'w');

// 1. POST 요청 처리 (저장 및 업데이트 프로세스)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 보안 토큰 체크 (그누보드 순정 세션 토큰)
    check_admin_token();

    // 입력값 필터링 및 정수 변환 (TINYINT 범위 고려)
    $font_size = isset($_POST['font_size']) ? (int)$_POST['font_size'] : 0;
    if ($font_size < 1 || $font_size > 255) {
        alert('올바른 폰트 크기(1~255px)를 입력해주세요.');
    }

    // DB에 데이터가 존재하는지 확인 (id가 1인 레코드가 기준이거나 최초 row 조회)
    $sql_check = " select id from left_menu_manage order by id asc limit 1 ";
    $row_check = sql_fetch($sql_check);

    if (isset($row_check['id']) && $row_check['id']) {
        // 데이터가 있으면 UPDATE
        $sql_save = " update left_menu_manage 
                         set font_size = '{$font_size}' 
                       where id        = '{$row_check['id']}' ";
        $msg = "성공적으로 수정되었습니다.";
    } else {
        // 데이터가 없으면 INSERT
        $sql_save = " insert into left_menu_manage 
                         set font_size = '{$font_size}',
                             created_at = '" . G5_TIME_YMDHIS . "' ";
        $msg = "성공적으로 등록되었습니다.";
    }

    sql_query($sql_save);

    // 프로세스 완료 후 기존 페이지로 리다이렉트
    goto_url('./left_menu_manage.php', $msg);
}

// 2. GET 요청 처리 (데이터 조회 및 폼 출력)
$g5['title'] = '레프트 메뉴 스타일 관리';
include_once(G5_ADMIN_PATH . '/admin.head.php');

// DB에서 세팅값 가져오기 (가장 첫 번째 로우 한 줄만 사용)
$sql = " select font_size from left_menu_manage order by id asc limit 1 ";
$config_data = sql_fetch($sql);

// 데이터가 없을 때의 기본값 지정 (예: 그누보드 기본 12px 혹은 13px)
$current_font_size = (isset($config_data['font_size']) && $config_data['font_size']) ? (int)$config_data['font_size'] : 13;
?>

<div class="boxContainer">
    <h2>레프트 메뉴 설정</h2>

    <form name="fmenuconfig" id="fmenuconfig" action="./left_menu_manage.php" method="post" autocomplete="off">
        <input type="hidden" name="token" value="<?php echo get_admin_token(); ?>">

        <div class="tbl_frm01 tbl_wrap">
            <table>
                <caption>레프트 메뉴 디자인 세부 설정</caption>
                <colgroup>
                    <col class="grid_4">
                    <col>
                </colgroup>
                <tbody>
                    <tr>
                        <th Skinner="row"><label for="font_size">메뉴 폰트 크기</label></th>
                        <td>
                            <input type="number" name="font_size" value="<?php echo $current_font_size; ?>" id="font_size" required class="frm_input required numeric" min="1" max="100" style="width:80px; text-align:right;">
                            <span class="frm_info">px 단위로 입력하세요. (추천 범위: 12 ~ 16px)</span>
                        </td>
                    </tr>
                    </tbody>
            </table>
        </div>

        <div class="btn_confirm01 btn_confirm">
            <input type="submit" value="확인" class="btn_submit" accesskey="s">
            <a href="./" class="btn_cancel">취소</a>
        </div>
    </form>
</div>

<?php
include_once(G5_ADMIN_PATH . '/admin.tail.php');
?>