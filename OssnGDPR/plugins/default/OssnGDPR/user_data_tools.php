<?php
/**
 * View: OssnGDPR/user_data_tools
 *
 * Hub page for user privacy tools: export, delete, preferences.
 */
$user = ossn_loggedin_user();
?>
<div class="ossn-gdpr-user-tools">
    <h2><?php echo ossn_print('gdpr:user:data:title'); ?></h2>
    <p><?php echo ossn_print('gdpr:user:data:intro'); ?></p>

    <?php echo ossn_view('output/messages'); ?>

    <div class="ossn-gdpr-tool-cards">

        <!-- Cookie Preferences -->
        <div class="ossn-gdpr-tool-card">
            <span class="ossn-gdpr-tool-icon fa fa-sliders"></span>
            <h3><?php echo ossn_print('gdpr:user:preferences:title'); ?></h3>
            <p><?php echo ossn_print('gdpr:user:preferences:desc'); ?></p>
            <a href="<?php echo ossn_site_url('gdpr/user/preferences'); ?>"
               class="ossn-gdpr-btn ossn-gdpr-btn-accept">
                <?php echo ossn_print('gdpr:user:preferences:btn'); ?>
            </a>
        </div>

        <!-- Export Data -->
        <div class="ossn-gdpr-tool-card">
            <span class="ossn-gdpr-tool-icon fa fa-download"></span>
            <h3><?php echo ossn_print('gdpr:user:export:title'); ?></h3>
            <p><?php echo ossn_print('gdpr:user:export:desc'); ?></p>
            <a href="<?php echo ossn_site_url('gdpr/user/export'); ?>"
               class="ossn-gdpr-btn ossn-gdpr-btn-accept">
                <?php echo ossn_print('gdpr:user:export:btn'); ?>
            </a>
        </div>

        <!-- Delete Account -->
        <div class="ossn-gdpr-tool-card ossn-gdpr-tool-card-danger">
            <span class="ossn-gdpr-tool-icon fa fa-trash"></span>
            <h3><?php echo ossn_print('gdpr:user:delete:title'); ?></h3>
            <p><?php echo ossn_print('gdpr:user:delete:desc'); ?></p>
            <a href="<?php echo ossn_site_url('gdpr/user/delete'); ?>"
               class="ossn-gdpr-btn ossn-gdpr-btn-reject">
                <?php echo ossn_print('gdpr:user:delete:btn'); ?>
            </a>
        </div>
    </div>

    <p class="ossn-gdpr-policy-links">
        <a href="<?php echo ossn_site_url('privacy-policy'); ?>">
            <?php echo ossn_print('gdpr:link:privacy_policy'); ?>
        </a>
        &bull;
        <a href="<?php echo ossn_site_url('cookie-policy'); ?>">
            <?php echo ossn_print('gdpr:link:cookie_policy'); ?>
        </a>
    </p>
</div>
