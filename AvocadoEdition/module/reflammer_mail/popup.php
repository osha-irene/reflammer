<?php
if (!defined('_GNUBOARD_')) exit;
?>
<dialog class="rm-mail-dialog" aria-label="편지 열람">
    <div class="rm-dialog-frame">
        <button type="button" class="ui-btn ico default rm-dialog-x" data-mail-close aria-label="편지 닫기" autofocus>×</button>
        <div class="rm-dialog-content" data-mail-content aria-live="polite"></div>
        <footer class="rm-dialog-footer">
            <a class="ui-btn" data-mail-fallback hidden>기존 상세 페이지 열기</a>
            <button type="button" class="ui-btn point" data-mail-close>닫기</button>
        </footer>
    </div>
</dialog>
<script defer src="<?php echo reflammer_mail_e(G5_MDL_URL.'/reflammer_mail/popup.js'); ?>"></script>
