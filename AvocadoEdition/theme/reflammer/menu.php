<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// 루트의 head/tail과 관리자가 등록한 메뉴를 유지한다.
add_stylesheet(theme_asset_link_tag('css/reflammer.css', 'menu'), 90);
add_stylesheet(theme_asset_link_tag('css/community.css', 'menu'), 91);
add_stylesheet(theme_asset_link_tag('css/board.css', 'menu'), 92);
if (empty($tl_table) || defined('G5_TIMELINE_LIB')) {
    add_stylesheet(theme_asset_link_tag('css/reading.css', 'menu'), 93);
}
// Timeline fragments also render without the menu (AJAX).
if (!empty($tl_table) && defined('G5_TIMELINE_LIB')) {
    add_stylesheet(theme_asset_link_tag('css/system-results.css', 'menu'), 92);
    add_stylesheet(theme_asset_link_tag('css/timeline.css', 'menu'), 93);
}
if (($board['bo_type'] ?? $board['bo_skin'] ?? '') === 'mmb' && empty($tl_table)) {
    add_stylesheet(theme_asset_link_tag('css/mmb.css', 'menu'), 93);
    add_stylesheet(theme_asset_link_tag('css/system-results.css', 'menu'), 92);
    require_once __DIR__.'/dice.php';
}

// theme_include() marks the slot before including this file. On re-entry the
// root template renders normally, including custom menu content, Wiki and BGM.
include G5_PATH.'/menu.php';
?>
<script>
(function () {
    const here = new URL(location.href);
    const path = url => url.pathname.replace(/\/(index\.php)?$/, '');
    document.querySelectorAll('#header #no_design_gnb a[href]').forEach(link => {
        let url;
        try { url = new URL(link.href, here); } catch { return; }
        if (url.origin !== here.origin || path(url) !== path(here) || url.hash) return;
        for (const [key, value] of url.searchParams) {
            if (here.searchParams.get(key) !== value) return;
        }
        link.setAttribute('aria-current', 'page');
    });
})();
</script>
