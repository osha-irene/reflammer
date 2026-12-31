<?php
// CLI only. Render the actual presentation files without booting Avocado or a database.
if (PHP_SAPI !== 'cli') exit;
define('_GNUBOARD_', true);
define('G5_PATH', dirname(__DIR__).'/AvocadoEdition');
define('G5_URL', '.');
define('G5_BBS_URL', './bbs');
define('G5_CSS_URL', './css');
define('G5_IMG_URL', './img');
define('RF_THEME', G5_PATH.'/theme/reflammer');
set_error_handler(static function ($level, $message, $file, $line) {
    throw new ErrorException($message, 0, $level, $file, $line);
});
function check_rf($ok, $message) {
    if (!$ok) throw new RuntimeException($message);
}
// Only load slot functions. All storage calls terminate in these in-memory doubles.
define('G5_THEME_DIR', 'theme');
$g5 = ['theme_preset_table'=>'fixture_preset','theme_preset_slot_table'=>'fixture_slots'];
function sql_fetch($statement) { return ['pr_id'=>1,'pr_design'=>'1']; }
function get_time_by_order($time) { return ['ti_open'=>1]; }
function get_character($id, $time) { return ['ch_id'=>$id,'ch_name'=>'친구','ch_thumb'=>'friend.svg']; }
function sql_query($statement) {
    if (str_contains($statement, 'FROM `fixture_relations`')) {
        return new ArrayIterator([['rm_id'=>7,'re_ch_id'=>9,'rm_memo'=>'관계 요약','rm_link'=>'/log','rm_order'=>1,'rm_like'=>3]]);
    }
    if (str_starts_with($statement,'CREATE TABLE IF NOT EXISTS')) return false;
    if (!str_starts_with($statement,'SELECT ps_slot,')) throw new RuntimeException('Unexpected query');
    return new ArrayIterator([
        ['ps_slot'=>'member','ps_theme'=>'reflammer'],
        ['ps_slot'=>'menu','ps_theme'=>'reflammer'],
    ]);
}
function sql_fetch_array($iter) {
    if (!$iter->valid()) return false;
    $row = $iter->current();
    $iter->next();
    return $row;
}
function add_stylesheet($tag, $position) {
    $GLOBALS['rf_styles'][] = $tag;
    preg_match('/href="([^"]+)"/', $tag, $match);
    check_rf(is_file(G5_PATH.substr($match[1], 1)), 'Missing stylesheet '.$tag);
}
require G5_PATH.'/extend/01_theme.lib.php';
check_rf(theme_supported_slots('reflammer') === ['menu','member'], 'Slot discovery');
check_rf(theme_dir_file('member/skin/relation.skin.php') === G5_PATH.'/member/skin/relation.skin.php', 'Relation fallback');
check_rf(theme_dir_file('member/skin/viewer.skin.php') === RF_THEME.'/member/skin/viewer.skin.php', 'Viewer override');
function get_side_icon($id) { return '<span>H'.$id.'</span>'; }
function get_side_name($id) { return '기숙사 '.$id; }
function get_class_name($id) { return '남학생 기숙사'; }
function print_time_tabs($time, $admin, $owner) {}
function get_space_status($id) { return 3; }
function get_title_value($id) { return '보유 타이틀 '.$id; }
function mdl_apply_filters($hook, $html, $context) { return $html.'<small>'.$hook.'</small>'; }
function bbs_dice_sides() { return $GLOBALS['sides'] ?? 6; }
function bbs_dice_render_mode() { return $GLOBALS['mode'] ?? 'image'; }
function bbs_dice_image_url_for($value, $base) { return 'original-'.$value.'.png'; }
function merlin_dice_parse($csv) { return $csv === '' ? [] : array_map('intval', explode(',', $csv)); }
function render_rf($path, array $data) {
    extract($data, EXTR_SKIP);
    ob_start();
    include $path;
    return ob_get_clean();
}
$d6 = G5_PATH.'/module/bbs_dice/views/row.php';
$d2 = G5_PATH.'/module/bbs_merlin_dice/views/row.php';
$duel = G5_PATH.'/module/bbs_duel/views/row.php';
$rolls = ['rolls'=>range(1,6), 'module_url'=>'test', 'stat_label'=>'감각'];
$combat = ['type'=>'duel','row'=>[
    'wr_duel_actor_name'=>'A', 'wr_duel_target_name'=>'B', 'wr_duel_actor_score'=>7,
    'wr_duel_target_score'=>4, 'wr_duel_actor_roll'=>'1,2,2', 'wr_duel_target_roll'=>'2,2',
    'wr_duel_actor_score_modifier'=>2, 'wr_duel_actor_hp_before'=>8, 'wr_duel_actor_hp_after'=>8,
    'wr_duel_target_hp_before'=>4, 'wr_duel_target_hp_after'=>0, 'wr_duel_result'=>'actor_win',
    'wr_duel_stat_name'=>'감각 + 통찰', 'wr_duel_stat_ids'=>'1,2', 'wr_duel_trait_name'=>'test & test',
    'wr_duel_actor_roll_initial'=>'1,1,2', 'wr_duel_actor_reroll_index'=>2, 'wr_duel_actor_reroll_value'=>2,
]];
check_rf(str_contains(render_rf($d6,$rolls), 'original-6.png'), 'Default dice');
check_rf(!str_contains(render_rf($duel,$combat),'rf-score'), 'Default duel');
$base = ['config'=>[], 'logo_data'=>'R', 'board'=>['bo_type'=>'mmb','bo_skin'=>'mmb']];
if (in_array('--timeline', $argv, true)) {
    define('G5_TIMELINE_LIB', true);
    render_rf(G5_PATH.'/menu.php', $base + ['tl_table'=>'test']);
    $css = implode('', $GLOBALS['rf_styles']);
    check_rf(str_contains($css, '/timeline.css') && str_contains($css, '/system-results.css') && !str_contains($css, '/mmb.css'), 'Timeline styles');
    check_rf(!function_exists('reflammer_die_html'), 'Timeline menu must not preload the dice renderer');
    function bbs_render_row_extra($row, $ctx) {
        echo render_rf($GLOBALS['d6'], ['rolls'=>explode(',', $row['wr_dice']), 'module_url'=>'test']);
    }
    $skin = G5_PATH.'/skin/timeline/basic';
    $data = ['timeline_skin_path'=>$skin, 'tl_table'=>'test', 'wr_id'=>1, 'profile_url'=>'#',
        'ch_image'=>'avatar.svg', 'ch_name'=>'테스트', 'time_ago'=>'방금', 'content'=>'본문',
        'is_mine'=>false, 'is_admin'=>false, 'wr_dice'=>'3,5'];
    $feed = render_rf($skin.'/item.skin.php', $data);
    $reply = render_rf($skin.'/item.content.skin.php', $data + ['content_type'=>'comment','item_id'=>2]);
    foreach ([$feed, $reply] as $html) {
        check_rf(substr_count($html, 'data-roll=') === 2 && str_contains($html, '합계 8'), 'Timeline dice');
    }
    if (in_array('--markup', $argv, true)) echo json_encode(compact('feed','reply'), JSON_THROW_ON_ERROR);
    else echo "Timeline presentation checks passed.\n";
    exit;
}
$menu = render_rf(G5_PATH.'/menu.php', $base);
check_rf(substr_count($menu,'id="header"') === 1, 'Root menu rendered once');
check_rf(str_contains($menu, 'reflammer_wiki/index.php'), 'Wiki link');
$normal = render_rf($d6,$rolls);
check_rf(substr_count($normal,'data-roll=') === 6 && str_contains($normal,'합계 21'), 'All D6 faces');
$mode = 'number';
check_rf(substr_count(render_rf($d6,$rolls),'class="dice-num"') === 6, 'Number mode');
$mode = 'image';
$sides = 20;
check_rf(str_contains(render_rf($d6,$rolls),'original-6.png'), 'Other dice');
$rolls['rolls'] = [];
check_rf(str_contains(render_rf($d2,$rolls),'0D2'), 'No rolls');
$rolls['rolls'] = [1,2];
$merlin = render_rf($d2,$rolls);
check_rf(substr_count($merlin,'rf-d2') === 2, 'Both D2 faces');
$fight = render_rf($duel,$combat);
check_rf(substr_count($fight, 'class="bbs-duel-roll is-composite"') === 2, 'Composite stat dice render on a new line');
$single_combat = $combat;
$single_combat['row']['wr_duel_stat_name'] = '감각';
$single_combat['row']['wr_duel_stat_ids'] = '1';
$single_fight = render_rf($duel,$single_combat);
check_rf(!str_contains($single_fight, 'class="bbs-duel-roll is-composite"'), 'Single stat dice stay inline');
foreach (['7 : 4','HP 4 → 0','전투불능','A 승리','test &amp; test','재굴림','감각 + 통찰'] as $needle) {
    check_rf(str_contains($fight,$needle), 'Missing duel output '.$needle);
}
$combat['type'] = 'spar';
$combat['row']['wr_duel_result'] = 'draw';
$combat['row']['wr_duel_actor_roll'] = implode(',',array_fill(0,100,1));
$spar = render_rf($duel,$combat);
check_rf(!str_contains($spar,'bbs-duel-hp') && str_contains($spar,'무승부') && substr_count($spar,'data-roll=') === 102, 'Spar');
$ch = ['ch_id'=>8,'ch_side'=>2,'ch_name'=>'가나다 라마바 사아자','ch_point'=>9,'mb_id'=>'owner',
       'murmur'=>'한마디','sex'=>'남성','height'=>'171','age'=>'17','ch_thumb'=>'','secret'=>'비공개'];
function bbs_duel_profile_hp($ctx) { return $GLOBALS['fixture_profile_hp'] ?? []; }
$profile = ['article'=>['ad_use_title'=>1,'ad_use_inven'=>0,'ad_use_name'=>1,'ad_use_status'=>1,'ad_use_body'=>1,'ad_use_thumb'=>1,'ad_use_head'=>1],
    'ch'=>$ch, 'title'=>[['ti_title'=>'반장','ti_id'=>12]], 'is_admin'=>false,'time'=>1,
    'ch_ar'=>array_map(fn($key)=>['ar_code'=>$key], ['murmur','age','height','sex']),
    'status'=>[['name'=>'감각','min'=>2,'has'=>0,'max'=>5],['name'=>'통찰','has'=>5,'max'=>5],['name'=>'담력','max'=>5]],
    'viewer_info'=>'info-hook', 'viewer_bag'=>'bag-hook', 'viewer_relation'=>'relation-hook',
    'viewer_extra_tabs'=>[['id'=>'more','label'=>'더보기','html'=>'extra-hook']]];
$viewer = RF_THEME.'/member/skin/viewer.skin.php';
foreach ([[0,0],[0,1],[1,0],[1,1]] as [$body,$head]) {
    $profile['ch']['ch_body'] = $body ? 'body.svg' : '';
    $profile['ch']['ch_head'] = 'legacy-bust.svg';
    $profile['ch']['ch_thumb'] = $head ? 'head.svg' : '';
    $detail = render_rf($viewer,$profile);
    check_rf(substr_count($detail,'id="character_body"') === $body && substr_count($detail,'id="character_head"') === $head, 'Portrait combination');
    check_rf(!str_contains($detail,'legacy-bust.svg'), 'Portrait uses the registered thumbnail only');
    foreach (['rf-prefect','0 / 5','5 / 5','— / 5','한마디','17세','171cm','남성','data-side="2"','extra-hook','info-hook','bag-hook','relation-hook'] as $needle) {
        check_rf(str_contains($detail,$needle), 'Missing detail '.$needle);
    }
    check_rf(!str_contains($detail,'비공개') && !str_contains($detail,'남학생 기숙사'), 'Filtered fields');
}
$profile['ch']['catchphrase'] = '숨은 <단서> & 열쇠';
$profile['ch']['murmur'] = '“한마디”';
$detail = render_rf($viewer, $profile);
check_rf(!str_contains($detail, '숨은'), 'Catchphrase is absent without visible metadata');
$profile['ch_ar'][] = ['ar_code'=>'catchphrase','ar_name'=>'캐치프레이즈','ar_type'=>'text'];
$detail = render_rf($viewer, $profile);
check_rf(strpos($detail,'mv-profile-voice') < strpos($detail,'mv-profile-catchphrase')
    && strpos($detail,'mv-profile-catchphrase') < strpos($detail,'mv-profile-name'), 'Profile heading order');
check_rf(substr_count($detail,'숨은 &lt;단서&gt; &amp; 열쇠') === 1
    && !str_contains($detail,'캐치프레이즈') && str_contains($detail,'>“한마디”</p>'), 'Catchphrase and quote rendering');
foreach ([[5,5],[3,5],[1,5],[0,5],[2,9],[0,0]] as [$current,$max]) {
    $fixture_profile_hp = ['current'=>$current, 'max'=>$max, 'incapacitated'=>$current === 0];
    $detail = render_rf($viewer, $profile);
    if ($max > 0) {
        check_rf(str_contains($detail,'max="'.$max.'" value="'.$current.'"')
            && str_contains($detail,'rf-hp-value">'.$current.' / '.$max), 'HP meter and value');
        check_rf(strpos($detail,'class="rf-stats"') < strpos($detail,'class="rf-profile-hp')
            && strpos($detail,'class="rf-profile-hp') < strpos($detail,'info-hook'), 'HP under stats');
        check_rf(str_contains($detail,'rf-profile-hp is-low') === ($current <= $max * .2), 'HP threshold');
    } else {
        check_rf(!str_contains($detail,'class="rf-profile-hp'), 'HP with invalid maximum omitted');
    }
}
unset($fixture_profile_hp);
$profile['ch']['ch_state'] = '승인';
$profile['ch_id'] = $ch['ch_id'];
$profile['g5'] = ['relation_table'=>'fixture_relations'];
foreach ([false,true] as $owner) {
    $relation = render_rf($viewer, $profile + ['is_owner'=>$owner]);
    check_rf(str_contains($relation, '관계 요약') && str_contains($relation, 'relation_list_item_extra'), 'Relation content');
    foreach (['rm-add-form','rm-edit-form','btn-delete','relation_form_extra'] as $marker) {
        check_rf(str_contains($relation,$marker) === $owner, 'Owner-only control '.$marker);
    }
}
$profile['article']['ad_use_title'] = 0;
$profile['ch_ar'] = [];
$limited = render_rf($viewer,$profile);
check_rf(!str_contains($limited,'rf-prefect') && !str_contains($limited,'한마디'), 'Hidden fields');
$houses = array_map(fn($id)=>['si_id'=>$id,'si_name'=>'기숙사 '.$id],range(1,4));
$roster = render_rf(RF_THEME.'/member/skin/list.skin.php', ['_view_time'=>1, 'is_admin'=>false,
    'list'=>[[$ch,$ch],[$ch,$ch],[$ch],[]],'npc_list'=>[$ch],'side'=>$houses]);
check_rf(strpos($roster,'ml-npc-label') < strpos($roster,'rf-houses') && substr_count($roster,'member_list_item_extra')===6, 'Roster hooks');
check_rf(str_contains($roster,'등록된 멤버가 없습니다.') && str_contains($roster,'ch_id=8&time=1'), 'Empty group and links');
$preset = json_decode(file_get_contents(dirname(__DIR__).'/reflammer-admission.json'),true,512,JSON_THROW_ON_ERROR);
check_rf($preset['format']==='timeline-design' && $preset['settings']['menu_width']['cs_value']==='304','Preset');
foreach (['world','content'] as $kind) {
    $design = json_decode(file_get_contents(dirname(__DIR__).'/reflammer-'.$kind.'.json'), true, 512, JSON_THROW_ON_ERROR);
    check_rf($design['format']==='timeline-'.$kind.'-design', $kind.' format');
    foreach ($design['settings'] as $key=>$fields) {
        check_rf(array_keys($fields)===array_keys($preset['settings']['logo']), $key.' fields');
    }
}
if (in_array('--markup', $argv, true)) {
    echo json_encode(compact('menu','roster','detail','normal','merlin','fight','spar','preset'),JSON_THROW_ON_ERROR);
} else echo "Reflammer presentation checks passed.\n";
