<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
add_stylesheet('<link rel="stylesheet" href="'.G5_CSS_URL.'/member.css">', 0);

add_stylesheet(theme_asset_link_tag('css/member.css', 'member'), 92);

$viewer_info = isset($viewer_info) && is_string($viewer_info) ? $viewer_info : '';
$viewer_bag = isset($viewer_bag) && is_string($viewer_bag) ? $viewer_bag : '';
$viewer_relation = isset($viewer_relation) && is_string($viewer_relation) ? $viewer_relation : '';
if (!isset($viewer_extra_tabs) || !is_array($viewer_extra_tabs)) {
    $viewer_extra_tabs = array();
}
if (!isset($viewer_tools) || !is_array($viewer_tools)) {
    $viewer_tools = array();
}
$has_bag = !empty($article['ad_use_title']) || !empty($article['ad_use_inven']) || (trim($viewer_bag) !== '');
$rf_body_url = !empty($article['ad_use_body']) ? trim((string)($ch['ch_body'] ?? '')) : '';
$rf_thumb_url = !empty($article['ad_use_thumb']) ? trim((string)($ch['ch_thumb'] ?? '')) : '';
$has_visual = $rf_body_url !== '';
$mv_allowed = array('info', 'relation');
if ($has_bag) {
    $mv_allowed[] = 'bag';
}
foreach ($viewer_extra_tabs as $_xtab) {
    if (!empty($_xtab['id'])) {
        $mv_allowed[] = $_xtab['id'];
    }
}
$mv_tab = isset($_GET['tabs']) ? preg_replace('/[^a-zA-Z0-9_]/', '', (string)$_GET['tabs']) : 'info';
if (!in_array($mv_tab, $mv_allowed, true)) {
    $mv_tab = 'info';
}
unset($_xtab, $mv_allowed);

$mv_profile_codes = array('voice', 'murmur', 'catchphrase', 'age', 'height', 'gender', 'sex');
$mv_profile = array();
$mv_articles = array();
if (!empty($ch_ar) && is_array($ch_ar)) {
	foreach ($ch_ar as $_ar) {
		$_code = isset($_ar['ar_code']) ? (string)$_ar['ar_code'] : '';
		if (in_array($_code, $mv_profile_codes, true)) {
			$mv_profile[$_code] = $_ar;
		} else {
			$mv_articles[] = $_ar;
		}
	}
}
unset($_ar, $_code);

$mv_article_html = function ($ar, $ch) {
	$key = isset($ar['ar_code']) ? $ar['ar_code'] : '';
	$val = ($key !== '' && isset($ch[$key])) ? $ch[$key] : '';
	$type = isset($ar['ar_type']) ? $ar['ar_type'] : '';
	if ($type === 'file' || $type === 'url') {
		return ($val !== '' && $val !== null) ? '<img src="'.htmlspecialchars($val, ENT_QUOTES).'" alt="" />' : '';
	}
	if ($type === 'textarea') {
		return nl2br($val);
	}
	$html = $val;
	if ($type !== 'select' && !empty($ar['ar_text'])) {
		$html .= $ar['ar_text'];
	}
	return $html;
};

$mv_voice = '';
foreach (array('murmur', 'voice') as $_code) {
    if (empty($mv_profile[$_code])) continue;
    $phrase = trim((string)$mv_article_html($mv_profile[$_code], $ch));
    if ($mv_voice === '') $mv_voice = $phrase;
    elseif ($phrase !== '') $mv_articles[] = $mv_profile[$_code];
}
$has_voice_quotes = preg_match('/^(?:" .* " | “ .* ” | \' .* \' | ‘ .* ’ | 「 .* 」 | 『 .* 』)$/usx', trim(strip_tags(html_entity_decode($mv_voice, ENT_QUOTES, 'UTF-8'))));
$mv_catchphrase = isset($mv_profile['catchphrase'])
    && !in_array($mv_profile['catchphrase']['ar_type'] ?? '', array('file', 'url'), true)
    ? trim((string)($ch['catchphrase'] ?? '')) : '';
$rf_hp = function_exists('bbs_duel_profile_hp') ? bbs_duel_profile_hp($viewer_ctx ?? array('ch' => $ch)) : array();
$rf_hp_max = (int)($rf_hp['max'] ?? 0);
$rf_hp_current = isset($rf_hp['current']) ? (int)$rf_hp['current'] : null;
$rf_prefect = false;
if (!empty($article['ad_use_title'])) {
    foreach ($title as $owned) {
        if (trim((string)($owned['ti_title'] ?? '')) === '반장') {
            $rf_prefect = true;
            break;
        }
    }
}
$mv_name = (!empty($article['ad_use_name'])) ? (string)($ch['ch_name'] ?? '') : '';
$mv_meta_parts = array();
$mv_meta_suffix = array('age' => '세', 'height' => 'cm');
foreach (array('age', 'height', 'sex', 'gender') as $_code) {
	if (empty($mv_profile[$_code])) {
		continue;
	}
	$_txt = trim((string)$mv_article_html($mv_profile[$_code], $ch));
	if ($_txt !== '') {
		if (isset($mv_meta_suffix[$_code]) && empty($mv_profile[$_code]['ar_text'])) {
			$_suf = $mv_meta_suffix[$_code];
			if (substr($_txt, -strlen($_suf)) !== $_suf) {
				$_txt .= $_suf;
			}
		}
		$mv_meta_parts[] = $_txt;
	}
}
$_side = function_exists('get_side_name') ? get_side_name($ch['ch_side'] ?? '') : '';
$_class = function_exists('get_class_name') ? get_class_name($ch['ch_class'] ?? '') : '';
$mv_group_parts = array();
if ($_side !== '' && $_side !== '-') {
	$mv_group_parts[] = htmlspecialchars($_side, ENT_QUOTES);
}
$rf_dorm = array('남성' => '남학생 기숙사', '여성' => '여학생 기숙사');
$rf_duplicate = !empty($mv_profile['sex']) && !empty($mv_group_parts)
    && ($rf_dorm[$ch['sex'] ?? ''] ?? null) === $_class;
if ($_class !== '' && $_class !== '-' && $_class !== $_side && !$rf_duplicate) {
	$mv_group_parts[] = htmlspecialchars($_class, ENT_QUOTES);
}
unset($_code, $_txt, $_suf, $_side, $_class);
$mv_has_profile = ($mv_voice !== '' || $mv_catchphrase !== '' || $mv_name !== '' || !empty($mv_meta_parts) || !empty($mv_group_parts));
?>
<div id="character_profile" data-side="<?php echo (int)($ch['ch_side'] ?? 0); ?>" class="rf-profile <?php echo $has_visual ? 'mv-has-visual' : 'mv-no-visual'; ?>">
    <?php if ($has_visual) { ?>
    <div class="rf-visual-stage">
        <div class="rf-body-watermark" aria-hidden="true" hidden><img alt=""></div>
        <div class="mv-visual" role="region" aria-label="캐릭터 전신" tabindex="0">
            <div class="visual-area">
                <div id="character_body">
                    <img class="rf-body-main" src="<?php echo htmlspecialchars($rf_body_url, ENT_QUOTES, 'UTF-8'); ?>" alt="캐릭터 전신">
                </div>
            </div>
        </div>
    </div>
    <?php } ?>

	<div class="mv-main">
	<div class="mv-head">
		<?php if (function_exists('print_time_tabs')) { print_time_tabs($time, (bool)$is_admin, !empty($is_owner)); } ?>
		<div class="tab-nav">
			<button type="button" class="mv-tab<?php echo $mv_tab === 'info' ? ' on' : ''; ?>" data-mv-tab="info">기본정보</button>
			<?php if ($has_bag) { ?>
			<button type="button" class="mv-tab<?php echo $mv_tab === 'bag' ? ' on' : ''; ?>" data-mv-tab="bag">가방</button>
			<?php } ?>
			<button type="button" class="mv-tab<?php echo $mv_tab === 'relation' ? ' on' : ''; ?>" data-mv-tab="relation">관계</button>
			<?php
			foreach ($viewer_extra_tabs as $_xtab) {
				if (!empty($_xtab['href'])) {
					echo '<a class="mv-tab" href="'.htmlspecialchars($_xtab['href'], ENT_QUOTES).'">'.htmlspecialchars($_xtab['label'], ENT_QUOTES).'</a>';
					continue;
				}
				if (empty($_xtab['id'])) {
					continue;
				}
				$_xid = $_xtab['id'];
				echo '<button type="button" class="mv-tab'.($mv_tab === $_xid ? ' on' : '').'" data-mv-tab="'.htmlspecialchars($_xid, ENT_QUOTES).'">'.htmlspecialchars($_xtab['label'], ENT_QUOTES).'</button>';
			}
			unset($_xtab, $_xid);
			?>
		</div>
	</div>

	<div class="tab-box-group">
	<div class="tab-box" id="mv_info_area"<?php echo $mv_tab === 'info' ? '' : ' style="display:none;"'; ?>>

	<?php if ($mv_has_profile || $rf_thumb_url !== '') { ?>
	<div class="mv-profile-head">
        <?php if ($rf_thumb_url !== '') { ?>
        <div id="character_head"><img src="<?php echo htmlspecialchars($rf_thumb_url, ENT_QUOTES, 'UTF-8'); ?>" alt="캐릭터 두상"></div>
        <?php } ?>
		<?php if ($mv_voice !== '') { ?>
		<p class="mv-profile-voice"><?php echo $has_voice_quotes ? $mv_voice : '"'.$mv_voice.'"'; ?></p>
		<?php } ?>
		<?php if ($mv_catchphrase !== '') { ?>
		<p class="mv-profile-catchphrase"><?php echo nl2br(htmlspecialchars($mv_catchphrase, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false)); ?></p>
		<?php } ?>
		<?php if ($mv_name !== '') { ?>
		<p class="mv-profile-name"><?php echo htmlspecialchars($mv_name, ENT_QUOTES); ?><?php if ($rf_prefect) { ?> <span class="rf-prefect">반장</span><?php } ?></p>
		<?php } ?>
        <?php if ($mv_meta_parts || $mv_group_parts) { ?>
        <ul class="rf-meta">
            <?php foreach (array_merge($mv_meta_parts, $mv_group_parts) as $part) { ?>
            <li><?php echo $part; ?></li>
            <?php } ?>
        </ul>
        <?php } ?>
	</div>
	<?php } ?>

	<?php  if($article['ad_use_status']) { // 스탯 설정 ?>
		<h3>
			STATUS
			<span class="mv-sec-meta">
				<em class="txt-point" data-type="point_space"><?php echo get_space_status($ch['ch_id'])?></em> / <?php echo $ch['ch_point']?>
			</span>
		</h3>
        <div class="rf-stats">
            <?php foreach ($status as $stat) {
                $value = isset($stat['has']) && $stat['has'] !== '' ? (int)$stat['has'] : null;
                $max = (int)($stat['max'] ?? 0);
                $name = trim((string)($stat['name'] ?? ''));
                $seal = array('감각' => 'spark', '통찰' => 'eye', '담력' => 'fire')[$name] ?? '';
            ?>
            <div class="rf-stat">
                <?php if ($seal !== '') { ?><span class="rf-seal rf-<?php echo $seal; ?>" aria-hidden="true"></span><?php } ?>
                <strong><?php echo htmlspecialchars($name, ENT_QUOTES); ?></strong>
                <span><?php echo $value ?? '—'; ?><?php if ($max > 0) echo ' / '.$max; ?>
                    <?php if (!empty($stat['drop']) && isset($stat['now'])) echo ' ('.(int)$stat['now'].')'; ?>
                </span>
                <?php if ($value !== null && $max > 0 && $max <= 30) { ?>
                <div class="rf-pips" aria-hidden="true">
                    <?php for ($pip = 1; $pip <= $max; $pip++) { ?>
                    <i<?php if ($pip <= $value) echo ' class="filled"'; ?>></i>
                    <?php } ?>
                </div>
                <?php } elseif ($value !== null && $max > 30) { ?>
                    <meter min="0" max="<?php echo $max; ?>" value="<?php echo $value; ?>"></meter>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if ($rf_hp_max > 0 && $rf_hp_current !== null) { ?>
        <?php $rf_hp_fill = max(0, min($rf_hp_current, $rf_hp_max)); ?>
        <div class="rf-profile-hp<?php echo $rf_hp_fill <= $rf_hp_max * .2 ? ' is-low' : ''; ?>">
            <span>HP</span>
            <meter aria-label="HP" min="0" max="<?php echo $rf_hp_max; ?>" value="<?php echo $rf_hp_fill; ?>"></meter>
            <span class="rf-hp-value"><?php echo $rf_hp_current.' / '.$rf_hp_max; ?></span>
            <?php if (!empty($rf_hp['incapacitated'])) { ?><small>전투불능</small><?php } ?>
        </div>
    <?php } ?>

	<?php foreach ($mv_articles as $ar) { ?>
	<h3><?php echo $ar['ar_name']?></h3>
	<div class="mv-article-body">
		<?php echo $mv_article_html($ar, $ch); ?>
	</div>
	<?php } ?>

		<?php echo $viewer_info; // member_viewer_info ?>

	</div><!-- // mv_info_area -->

	<?php if ($has_bag) { ?>
	<div class="tab-box" id="mv_bag_area"<?php echo $mv_tab === 'bag' ? '' : ' style="display:none;"'; ?>>
		<?php echo $viewer_bag; // member_viewer_bag ?>

<?php  if($article['ad_use_title']) { // 타이틀 설정 ?>
	<h3>
		TITLE
	</h3>
	<div class="theme-box">
		<div class="title-list">
			<?php
				for($i=0; $i < count($title); $i++) {  echo get_title_value($title[$i]['ti_id']);  }
				if($i == 0) { echo "<div class='no-data'>보유중인 타이틀이 없습니다.</div>"; }
			?>
		</div>
	</div>
<?php  } ?>

	<?php  if($article['ad_use_inven']) { // 인벤토리 출력 ?>
		<h3>
			INVENTORY
		<?php  if($article['ad_use_money']) { // 소지금 사용시 현재 보유 중인 소지금 출력 ?>
			<span class="mv-sec-meta">
				<em class="txt-point"><?php echo cf_money_format($mb['mb_point'])?></em>
			</span>
		<?php  } ?>
		</h3>
		<div class="theme-box">
			<?php  include(function_exists('theme_dir_file') ? theme_dir_file('inventory/list.inc.php') : (G5_PATH."/inventory/list.inc.php")); ?>
		</div>
	<?php  } ?>

	</div><!-- // mv_bag_area -->
	<?php } ?>

	<div class="tab-box" id="mv_relation_area"<?php echo $mv_tab === 'relation' ? '' : ' style="display:none;"'; ?>>
		<?php include function_exists('theme_dir_file') ? theme_dir_file('member/skin/relation.skin.php') : (G5_PATH.'/member/skin/relation.skin.php'); ?>
		<?php echo $viewer_relation; // member_viewer_relation ?>
	</div>

	<?php
	foreach ($viewer_extra_tabs as $_xtab) {
		if (empty($_xtab['id']) || !empty($_xtab['href'])) {
			continue;
		}
		$_xid = $_xtab['id'];
		echo '<div class="tab-box" id="mv_'.htmlspecialchars($_xid, ENT_QUOTES).'_area"'.($mv_tab === $_xid ? '' : ' style="display:none;"').'>';
		echo $_xtab['html'];
		echo '</div>';
	}
	unset($_xtab, $_xid);
	?>
	</div><!-- // tab-box-group -->
	<div class="mv-foot">
		<?php
		$has_closet = !empty($article['ad_use_closet']) && !empty($article['ad_use_body']);
		$has_exp = !empty($article['ad_use_exp']);
		$has_tools = !empty($viewer_tools);
		if ($has_closet || $has_exp || $has_tools) { ?>
		<nav class="mv-tools">
		<?php  if($has_closet) { ?>
			<a href="<?php echo G5_URL?>/member/closet.php?ch_id=<?php echo $ch['ch_id']?>&amp;ti_time=<?php echo (int)($time ?? 0); ?>" onclick="window.open(this.href, 'big_viewer', 'width=800 height=800 menubar=no status=no toolbar=no location=no scrollbars=yes resizable=yes'); return false;">옷장</a>
		<?php  } ?>
		<?php
		if ($has_tools && function_exists('character_viewer_tools_html')) {
			echo character_viewer_tools_html($viewer_tools);
		}
		?>
		<?php  if($has_exp) { ?>
			<a href="<?php echo G5_URL?>/member/exp.php?ch_id=<?php echo $ch['ch_id']?>" onclick="popup_window(this.href, 'exp', 'width=400, height=500'); return false;">경험치</a>
		<?php  } ?>
		</nav>
		<?php } ?>
		<p class="mv-owner">오너 : <?php echo htmlspecialchars($mb['mb_name'] ?? '', ENT_QUOTES); ?></p>
	</div>
	</div><!-- // mv-main -->

</div>

<script>
(function () {
    const profile = document.getElementById('character_profile');
    const portrait = profile.querySelector('#character_head img');
    if (portrait) {
        const hidePortrait = () => { portrait.parentElement.hidden = true; };
        portrait.addEventListener('error', hidePortrait);
        if (portrait.complete && !portrait.naturalWidth) hidePortrait();
    }

    const bodyImage = profile.querySelector('.rf-body-main');
    if (!bodyImage) return;

    const stage = bodyImage.closest('.rf-visual-stage');
    const watermark = stage.querySelector('.rf-body-watermark');
    const watermarkImage = watermark.querySelector('img');
    watermarkImage.addEventListener('error', () => { watermark.hidden = true; });
    function syncVisual() {
        const loaded = bodyImage.complete && bodyImage.naturalWidth > 0;
        const failed = bodyImage.complete && !loaded;
        stage.hidden = failed;
        profile.classList.toggle('mv-has-visual', !failed);
        profile.classList.toggle('mv-no-visual', failed);
        watermark.hidden = !loaded;
        if (loaded) {
            watermarkImage.src = bodyImage.currentSrc || bodyImage.src;
        } else {
            watermarkImage.removeAttribute('src');
        }
    }
    bodyImage.addEventListener('load', syncVisual);
    bodyImage.addEventListener('error', syncVisual);
    syncVisual();
})();

(function($){
	$('#character_profile .tab-nav [data-mv-tab]').on('click', function(){
		var id = $(this).data('mv-tab');
		$(this).addClass('on').siblings('[data-mv-tab]').removeClass('on');
		$('#character_profile .tab-box-group > .tab-box').hide();
		$('#mv_'+id+'_area').show();
		$('#character_profile .tab-box-group').scrollTop(0);
	});
})(jQuery);
</script>
