<?php
/**
 * View: OssnGDPR/cookie_preferences
 *
 * Allows logged-in users to update their cookie consent choices at any time.
 */

$settings = OssnGDPRConsent::getSettings();
$last     = OssnGDPRConsent::getUserLatestConsent();

$last_choice = $last ? $last->choice : null;
$last_cats   = $last && $last->categories ? json_decode($last->categories, true) : [];

$analytics_enabled = ($settings['enable_analytics'] ?? '1') === '1';
$marketing_enabled = ($settings['enable_marketing'] ?? '1') === '1';
$analytics_label   = htmlspecialchars($settings['analytics_label'] ?? 'Analytics Cookies', ENT_QUOTES);
$analytics_desc    = htmlspecialchars($settings['analytics_desc']  ?? '', ENT_QUOTES);
$marketing_label   = htmlspecialchars($settings['marketing_label'] ?? 'Marketing Cookies', ENT_QUOTES);
$marketing_desc    = htmlspecialchars($settings['marketing_desc']  ?? '', ENT_QUOTES);
$btn_color         = htmlspecialchars($settings['banner_button_color'] ?? '#e94560', ENT_QUOTES);
?>
<div class="ossn-gdpr-user-tools">
    <h2><?php echo ossn_print('gdpr:cookie:preferences:title'); ?></h2>

    <?php echo ossn_view('output/messages'); ?>

    <?php if ($last): ?>
        <p class="ossn-gdpr-current-consent">
            <?php echo ossn_print('gdpr:preferences:current',
                [ossn_print('gdpr:consent:' . $last_choice),
                 date('d M Y H:i', strtotime($last->created_at))]); ?>
        </p>
    <?php endif; ?>

    <form method="post" action="<?php echo ossn_action_url('gdpr/update_consent'); ?>">
        <?php echo ossn_form_token(); ?>

        <!-- Quick choices -->
        <div class="ossn-gdpr-quick-choices">
            <button type="submit" name="choice" value="accepted"
                    class="ossn-gdpr-btn ossn-gdpr-btn-accept"
                    style="background:<?php echo $btn_color; ?>">
                <?php echo ossn_print('gdpr:banner:accept_all'); ?>
            </button>
            <button type="submit" name="choice" value="rejected"
                    class="ossn-gdpr-btn ossn-gdpr-btn-reject">
                <?php echo ossn_print('gdpr:banner:reject'); ?>
            </button>
        </div>

        <p class="ossn-gdpr-or-divider"><?php echo ossn_print('gdpr:preferences:or_custom'); ?></p>

        <input type="hidden" name="choice" value="custom">

        <!-- Necessary – always on -->
        <div class="ossn-gdpr-category">
            <label class="ossn-gdpr-toggle">
                <input type="checkbox" name="categories[]" value="necessary" checked disabled>
                <span class="ossn-gdpr-toggle-slider"></span>
            </label>
            <div class="ossn-gdpr-category-info">
                <strong><?php echo ossn_print('gdpr:category:necessary'); ?></strong>
                <p><?php echo ossn_print('gdpr:category:necessary:desc'); ?></p>
            </div>
        </div>

        <?php if ($analytics_enabled): ?>
        <div class="ossn-gdpr-category">
            <label class="ossn-gdpr-toggle">
                <input type="checkbox" name="categories[]" value="analytics"
                    <?php echo in_array('analytics', $last_cats, true) ? 'checked' : ''; ?>>
                <span class="ossn-gdpr-toggle-slider"></span>
            </label>
            <div class="ossn-gdpr-category-info">
                <strong><?php echo $analytics_label; ?></strong>
                <p><?php echo $analytics_desc; ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($marketing_enabled): ?>
        <div class="ossn-gdpr-category">
            <label class="ossn-gdpr-toggle">
                <input type="checkbox" name="categories[]" value="marketing"
                    <?php echo in_array('marketing', $last_cats, true) ? 'checked' : ''; ?>>
                <span class="ossn-gdpr-toggle-slider"></span>
            </label>
            <div class="ossn-gdpr-category-info">
                <strong><?php echo $marketing_label; ?></strong>
                <p><?php echo $marketing_desc; ?></p>
            </div>
        </div>
        <?php endif; ?>

        <div class="ossn-gdpr-form-actions">
            <button type="submit" class="ossn-gdpr-btn ossn-gdpr-btn-accept"
                    style="background:<?php echo $btn_color; ?>">
                <?php echo ossn_print('gdpr:preferences:save'); ?>
            </button>
            <a href="<?php echo ossn_site_url('gdpr/user/data'); ?>"
               class="ossn-gdpr-btn ossn-gdpr-btn-reject">
                <?php echo ossn_print('gdpr:btn:back'); ?>
            </a>
        </div>
    </form>
</div>
