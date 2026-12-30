<?php
if (!defined('_GNUBOARD_')) exit;

// Output only. Keep configured numerals and non-D6 rolls in their original renderer.
function reflammer_die_html($value, $sides)
{
    $value = (int)$value;
    if (!in_array($sides, array(2, 6), true) || $value < 1 || $value > $sides) return '';
    return '<span class="rf-die rf-d'.$sides.'"><i aria-hidden="true" data-roll="'.$value.'"></i><b>'.$value.'</b></span>';
}
