<?php
if (!defined('_GNUBOARD_')) exit;
$base = htmlspecialchars($module_url, ENT_QUOTES, 'UTF-8');
$label = htmlspecialchars($stat_label, ENT_QUOTES, 'UTF-8');
$render_mode = function_exists('bbs_dice_render_mode') ? bbs_dice_render_mode() : 'image';
?>
<div class="log-action-box">
    <span class="dice">
        <?php if (function_exists('reflammer_die_html')) { ?><span class="rf-roll-label">멀린의 주사위</span><?php } ?>
        <?php if ($label !== '') { ?><span class="merlin-dice-stat"><?php echo $label; ?></span><?php } ?>
        <?php if (!$rolls) { ?>
            <span class="merlin-dice-empty">(0D2) 굴릴 주사위가 없습니다.</span>
        <?php } else {
            foreach ($rolls as $value) {
                $value = (int)$value;
                if ($render_mode === 'image' && function_exists('reflammer_die_html') && ($die = reflammer_die_html($value, 2)) !== '') {
                    echo $die;
                    continue;
                }
                $url = ($render_mode === 'image' && function_exists('bbs_dice_image_url_for')) ? bbs_dice_image_url_for($value, $base) : '';
                if ($url !== '') { ?>
                    <img src="<?php echo $url; ?>" alt="<?php echo $value; ?>" />
                <?php } else { ?>
                    <span class="dice-num"><?php echo $value; ?></span>
                <?php }
            }
            if (function_exists('reflammer_die_html')) { ?><strong class="rf-total">합계 <?php echo array_sum($rolls); ?></strong><?php }
        } ?>
    </span>
</div>
