<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
add_stylesheet('<link rel="stylesheet" href="'.G5_CSS_URL.'/member.css">', 0);

add_stylesheet(theme_asset_link_tag('css/member.css', 'member'), 92);
// 그리드 설정 폴백
if (!isset($member_thumb_w))    $member_thumb_w    = 120;
if (!isset($member_thumb_h))    $member_thumb_h    = 160;
if (!isset($member_grid_mode))  $member_grid_mode  = 'auto-fill';
if (!isset($member_grid_count)) $member_grid_count = 4;
if (!isset($npc_mode))          $npc_mode          = 'split';
if (!isset($npc_pos))           $npc_pos           = 'top';
if (!isset($npc_list))          $npc_list          = array();

/** 캐릭터 목록을 그리드 ul 로 렌더링 */
$rf_render_grid = static function ($ch_list) use ($member_thumb_w, $member_thumb_h, $member_grid_mode, $member_grid_count, $_view_time) {
    $columns = '';
    if ($member_grid_mode === 'fixed') {
        $columns = '--rf-fixed:'.max(1, (int)$member_grid_count);
    } elseif ($member_grid_mode === 'auto-fit') {
        $columns = '--rf-count:'.max(1, count($ch_list));
    }
    echo '<ul class="ui-thumb-grid" style="'.$columns.';">';
    if (count($ch_list) === 0) {
        echo '<li class="no-data">등록된 멤버가 없습니다.</li>';
    } else {
        foreach ($ch_list as $ch) { ?>
        <li>
            <div class="item theme-box ui-thumb-item">
                <div class="ui-thumb" style="aspect-ratio:<?php echo (int)$member_thumb_w; ?>/<?php echo (int)$member_thumb_h; ?>;">
                    <a href="./viewer.php?ch_id=<?php echo $ch['ch_id']?>&time=<?php echo $_view_time; ?>">
                        <?php if ($ch['ch_thumb']) { ?>
                            <img src="<?php echo htmlspecialchars($ch['ch_thumb'], ENT_QUOTES)?>" alt="<?php echo htmlspecialchars($ch['ch_name'], ENT_QUOTES); ?>">
                        <?php } else { ?>
                            <span class="rf-missing">두상 미등록<span class="sound_only"><?php echo htmlspecialchars($ch['ch_name'], ENT_QUOTES); ?></span></span>
                        <?php } ?>
                    </a>
                </div>
                <div class="ui-profile">
                    <a href="<?php echo G5_BBS_URL?>/memo_form.php?me_recv_mb_id=<?php echo $ch['mb_id']?>" class='send_memo'>
                        <?php $name = htmlspecialchars($ch['ch_name'], ENT_QUOTES); ?>
                        <strong title="<?php echo $name; ?>"><?php echo $name; ?></strong>
                    </a>
                    <?php if (function_exists('mdl_apply_filters')) echo mdl_apply_filters('member_list_item_extra', '', array('ch' => $ch)); ?>
                </div>
            </div>
        </li>
        <?php }
    }
    echo '</ul>';
};
?>
<div class="rf-roster" style="--rf-thumb-width: <?php echo max(1, (int)$member_thumb_w); ?>px;">

<?php

// 시기 탭 (멤버 목록은 본인 여부 무관 — false)
print_time_tabs($_view_time, (bool)$is_admin, false);


// NPC 별도 섹션 출력 조건:
//   - split 모드: 기본 (기존 동작)
//   - merge 모드 + npc_pos !== 'inline' : 통합이지만 위치 지정 → 별도 분리
$_npc_show_separate = (count($npc_list) > 0) && (
    $npc_mode === 'split' ||
    ($npc_mode === 'merge' && $npc_pos !== 'inline')
);
?>

<?php if ($_npc_show_separate && $npc_pos === 'top') { ?>
    <div class="memberWrap">
        <div class="member-box ml-npc-section">
            <div class="ml-npc-label">NPC</div>
            <?php $rf_render_grid($npc_list); ?>
        </div>
    </div>
<?php } ?>

<div class="memberWrap rf-houses<?php echo count($list) === 1 ? ' rf-single' : ''; ?>">

<?php for ($i = 0; $i < count($list); $i++) {
    $ch_list = $list[$i];
?>
<div class="member-box">
    <?php if (!empty($side[$i]['si_name'])) {
        echo "<div class='title'>";
        echo '<span class="rf-crest" aria-hidden="true">';
        if (!empty($side[$i]['si_id']) && function_exists('get_side_icon')) echo get_side_icon($side[$i]['si_id']);
        echo "</span>".htmlspecialchars($side[$i]['si_name'], ENT_QUOTES)."</div>";
    } ?>
    <?php $rf_render_grid($ch_list); ?>
</div>
<?php } ?>
</div>

<?php if ($_npc_show_separate && $npc_pos === 'bottom') { ?>
    <div class="memberWrap">
        <div class="member-box ml-npc-section">
            <div class="ml-npc-label">NPC</div>
            <?php $rf_render_grid($npc_list); ?>
        </div>
    </div>
<?php } ?>
</div>

<script>
(() => {
    const names = document.querySelectorAll('.rf-roster .ui-profile > .send_memo > strong');
    function fitName(name) {
        name.style.fontSize = '';
        if (!name.clientWidth || name.scrollWidth <= name.clientWidth) return;
        const size = parseFloat(getComputedStyle(name).fontSize);
        name.style.fontSize = Math.max(11, Math.floor(size * name.clientWidth / name.scrollWidth)) + 'px';
    }
    const fitAll = () => names.forEach(fitName);
    if (window.ResizeObserver) {
        const observer = new ResizeObserver(entries => {
            entries.forEach(entry => fitName(entry.target.firstElementChild));
        });
        names.forEach(name => observer.observe(name.parentElement));
    } else {
        fitAll();
        window.addEventListener('resize', fitAll);
    }
    if (document.fonts) document.fonts.ready.then(fitAll);
})();

$('.send_memo').on('click', function() {
    var target = $(this).attr('href');
    window.open(target, 'memo', "width=500, height=300");
    return false;
});
</script>
