<?php
/**
 * View: OssnGDPR/data_deletion
 *
 * "Right to be Forgotten" – account and data deletion page.
 */
$user = ossn_loggedin_user();
?>
<div class="ossn-gdpr-user-tools ossn-gdpr-danger-zone">
    <h2><?php echo ossn_print('gdpr:user:delete:title'); ?></h2>

    <?php echo ossn_view('output/messages'); ?>

    <div class="ossn-gdpr-warning-box">
        <span class="fa fa-exclamation-triangle"></span>
        <?php echo ossn_print('gdpr:delete:warning'); ?>
    </div>

    <p><?php echo ossn_print('gdpr:delete:detail'); ?></p>

    <ul>
        <li><?php echo ossn_print('gdpr:delete:item:profile'); ?></li>
        <li><?php echo ossn_print('gdpr:delete:item:posts'); ?></li>
        <li><?php echo ossn_print('gdpr:delete:item:messages'); ?></li>
        <li><?php echo ossn_print('gdpr:delete:item:media'); ?></li>
    </ul>

    <form method="post" action="<?php echo ossn_action_url('gdpr/delete_data'); ?>"
          id="ossn-gdpr-delete-form">
        <?php echo ossn_form_token(); ?>

        <div class="ossn-gdpr-field">
            <label for="gdpr-confirm-password">
                <?php echo ossn_print('gdpr:delete:field:password'); ?>
            </label>
            <input type="password" id="gdpr-confirm-password"
                   name="confirm_password" required autocomplete="current-password">
        </div>

        <div class="ossn-gdpr-field ossn-gdpr-field-checkbox">
            <label>
                <input type="checkbox" name="confirm_delete" value="1" id="gdpr-confirm-check" required>
                <?php echo ossn_print('gdpr:delete:field:confirm'); ?>
            </label>
        </div>

        <div class="ossn-gdpr-form-actions">
            <button type="submit"
                    class="ossn-gdpr-btn ossn-gdpr-btn-danger"
                    id="gdpr-delete-btn" disabled>
                <span class="fa fa-trash"></span>
                <?php echo ossn_print('gdpr:user:delete:btn'); ?>
            </button>
            <a href="<?php echo ossn_site_url('gdpr/user/data'); ?>"
               class="ossn-gdpr-btn ossn-gdpr-btn-reject">
                <?php echo ossn_print('gdpr:btn:back'); ?>
            </a>
        </div>
    </form>
</div>

<script>
// Enable delete button only when checkbox is ticked
document.getElementById('gdpr-confirm-check').addEventListener('change', function () {
    document.getElementById('gdpr-delete-btn').disabled = !this.checked;
});
</script>
