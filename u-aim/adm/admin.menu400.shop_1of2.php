<?php
if (!defined('G5_USE_SHOP') || !G5_USE_SHOP) return;

$menu['menu400'] = array (
    array('400000', 'PUBLICATIONS 관리', G5_ADMIN_URL.'/shop_admin/', 'shop_config'),
    array('400010', 'International Conferences', G5_ADMIN_URL.'/publications1.php?field=international_conferences', 'shop_index'),
    array('400100', 'Domestic Conferences', G5_ADMIN_URL.'/publications2.php?field=domestic_conferences', 'scf_config'),
    array('400400', 'International Journals', G5_ADMIN_URL.'/publications1.php?field=international_journals', 'scf_order', 1),
    array('400440', 'Domestic Journals', G5_ADMIN_URL.'/publications2.php?field=domestic_journals', 'scf_personalpay', 1),
    array('400200', 'International Patents', G5_ADMIN_URL.'/publications1.php?field=international_patents', 'scf_cate'),
    array('400300', 'Domestic Patents', G5_ADMIN_URL.'/publications2.php?field=domestic_patents', 'scf_item'),
    array('400650', 'Book Chapters', G5_ADMIN_URL.'/publications1.php?field=book_chapters', 'scf_item_qna'),
    array('400660', 'Softwares', G5_ADMIN_URL.'/publications2.php?field=softwares', 'scf_ps'),
);

?>