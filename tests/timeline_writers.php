<?php
// Run standalone. Simulate the timeline user query with rows for one member.
define('_GNUBOARD_', true);
define('G5_TABLE_PREFIX', 'test_');
require __DIR__.'/../AvocadoEdition/timeline/_functions.php';
$g5['character_table'] = 'characters';
$member = array('mb_id' => 'owner');
function ses($row, $key, $default = '', $type = '') {
    return $row[$key] ?? $default;
}
function sql_escape_string($value) { return $value; }
function sql_query($sql) {
    return new ArrayIterator($GLOBALS['rows']);
}
function sql_fetch_array($result) {
    $row = $result->current();
    $result->next();
    return $row;
}
function check_writer($condition) {
    if (!$condition) throw new Exception('Unexpected permission in '.$GLOBALS['timeline']['tl_table']);
}
$approved = array('ch_id' => 1, 'ch_state' => '승인');
// Separate table keys isolate the request cache for each saved state.
foreach (array(null, 1, 0, 1) as $i => $grant) {
    $timeline = array('tl_table' => 'test'.$i, 'tl_write_level' => 3, 'tl_read_level' => 2);
    $rows = array($approved, array('ch_id' => 2, 'ch_state' => '승인', 'tu_can_write' => 0),
        array('ch_id' => 3, 'ch_state' => '대기', 'tu_can_write' => 1));
    if ($grant !== null) $rows[0]['tu_can_write'] = $grant;
    check_writer(can_view_timeline($timeline, 0, '', true));
    check_writer(can_write_timeline($timeline, 1) === ($grant === 1));
    check_writer(!can_write_timeline($timeline, 2, 'super'));
    check_writer(!can_write_timeline($timeline, 3));
    check_writer(!can_write_timeline($timeline, 4));
}
$rows = array();
$timeline['tl_table'] = 'empty';
check_writer(!can_write_timeline($timeline, 1));
echo "timeline writers OK\n";
