<?php
/**
 * View: OssnGDPR/data_export
 *
 * Confirmation page before the user downloads their data.
 */
$user = ossn_loggedin_user();
?>
<div class="ossn-gdpr-user-tools">
    <h2><?php echo ossn_print('gdpr:user:export:title'); ?></h2>

    <?php echo ossn_view('output/messages'); ?>

    <p><?php echo ossn_print('gdpr:user:export:info'); ?></p>

    <ul>
        <li><?php echo ossn_print('gdpr:export:item:profile'); ?></li>
        <li><?php echo ossn_print('gdpr:export:item:posts'); ?></li>
        <li><?php echo ossn_print('gdpr:export:item:consent_logs'); ?></li>
    </ul>

    <form method="post" action="<?php echo ossn_action_url('gdpr/export_data'); ?>">
        <?php echo ossn_form_token(); ?>
        <button type="submit" class="ossn-gdpr-btn ossn-gdpr-btn-accept">
            <span class="fa fa-download"></span>
            <?php echo ossn_print('gdpr:user:export:download'); ?>
        </button>
        <a href="<?php echo ossn_site_url('gdpr/user/data'); ?>"
           class="ossn-gdpr-btn ossn-gdpr-btn-reject">
            <?php echo ossn_print('gdpr:btn:back'); ?>
        </a>
    </form>
</div>
