<?php
/**
 * View: OssnGDPR/cookie_banner
 *
 * Injected into sys/footer on every page.
 * The banner is hidden via JS once the user has made a consent choice
 * (stored in localStorage). A server-side session cookie (`ossn_gdpr_consent`)
 * is also checked so the banner does not flash on page load.
 */

// Do not show if the user already made a choice this session
if (!empty($_COOKIE['ossn_gdpr_consent'])) {
    return;
}

$settings = OssnGDPRConsent::getSettings();

$bg_color     = htmlspecialchars($settings['banner_bg_color']     ?? '#1a1a2e', ENT_QUOTES);
$text_color   = htmlspecialchars($settings['banner_text_color']   ?? '#ffffff', ENT_QUOTES);
$btn_color    = htmlspecialchars($settings['banner_button_color'] ?? '#e94560', ENT_QUOTES);
$title        = htmlspecialchars($settings['banner_title']        ?? 'We use cookies', ENT_QUOTES);
$text         = htmlspecialchars($settings['banner_text']         ?? '', ENT_QUOTES);

$analytics_enabled = ($settings['enable_analytics'] ?? '1') === '1';
$marketing_enabled = ($settings['enable_marketing'] ?? '1') === '1';
$analytics_label   = htmlspecialchars($settings['analytics_label'] ?? 'Analytics Cookies', ENT_QUOTES);
$analytics_desc    = htmlspecialchars($settings['analytics_desc']  ?? '', ENT_QUOTES);
$marketing_label   = htmlspecialchars($settings['marketing_label'] ?? 'Marketing Cookies', ENT_QUOTES);
$marketing_desc    = htmlspecialchars($settings['marketing_desc']  ?? '', ENT_QUOTES);

$current_url  = ossn_site_url() . ltrim($_SERVER["REQUEST_URI"], "/");
$action_url   = ossn_action_url('gdpr/save_consent');
?>

<!-- OssnGDPR Cookie Banner -->
<div id="ossn-gdpr-banner"
     role="dialog"
     aria-modal="false"
     aria-labelledby="gdpr-banner-title"
     style="background:<?php echo $bg_color; ?>;color:<?php echo $text_color; ?>;"
     class="ossn-gdpr-banner">

    <div class="ossn-gdpr-banner-inner">
        <div class="ossn-gdpr-banner-text">
            <h3 id="gdpr-banner-title" class="ossn-gdpr-banner-title"><?php echo $title; ?></h3>
            <p><?php echo $text; ?></p>
            <p class="ossn-gdpr-banner-links">
                <a href="<?php echo ossn_site_url('privacy-policy'); ?>" target="_blank">
                    <?php echo ossn_print('gdpr:link:privacy_policy'); ?>
                </a>
                &bull;
                <a href="<?php echo ossn_site_url('cookie-policy'); ?>" target="_blank">
                    <?php echo ossn_print('gdpr:link:cookie_policy'); ?>
                </a>
            </p>
        </div>

        <div class="ossn-gdpr-banner-actions">
            <!-- Accept All -->
            <form method="post" action="<?php echo $action_url; ?>" class="gdpr-inline-form">
                <?php echo ossn_form_token(); ?>
                <input type="hidden" name="choice"      value="accepted">
                <input type="hidden" name="__redirect"  value="<?php echo urlencode($current_url); ?>">
                <button type="submit"
                        class="ossn-gdpr-btn ossn-gdpr-btn-accept"
                        style="background:<?php echo $btn_color; ?>">
                    <?php echo ossn_print('gdpr:banner:accept_all'); ?>
                </button>
            </form>

            <!-- Reject Non-Essential -->
            <form method="post" action="<?php echo $action_url; ?>" class="gdpr-inline-form">
                <?php echo ossn_form_token(); ?>
                <input type="hidden" name="choice"     value="rejected">
                <input type="hidden" name="__redirect" value="<?php echo urlencode($current_url); ?>">
                <button type="submit" class="ossn-gdpr-btn ossn-gdpr-btn-reject">
                    <?php echo ossn_print('gdpr:banner:reject'); ?>
                </button>
            </form>

            <!-- Customise (opens modal) -->
            <button type="button"
                    class="ossn-gdpr-btn ossn-gdpr-btn-custom"
                    onclick="OssnGDPR.openPreferences()">
                <?php echo ossn_print('gdpr:banner:customise'); ?>
            </button>
        </div>
    </div>
</div>

<!-- Cookie Preferences Modal -->
<div id="ossn-gdpr-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="gdpr-modal-title"
     class="ossn-gdpr-modal" hidden>

    <div class="ossn-gdpr-modal-overlay" onclick="OssnGDPR.closePreferences()"></div>
    <div class="ossn-gdpr-modal-box">
        <h3 id="gdpr-modal-title"><?php echo ossn_print('gdpr:preferences:title'); ?></h3>
        <p><?php echo ossn_print('gdpr:preferences:intro'); ?></p>

        <form method="post" action="<?php echo $action_url; ?>" id="ossn-gdpr-pref-form">
            <?php echo ossn_form_token(); ?>
            <input type="hidden" name="choice"     value="custom">
            <input type="hidden" name="__redirect" value="<?php echo urlencode($current_url); ?>">

            <!-- Necessary – always on -->
            <div class="ossn-gdpr-category">
                <label class="ossn-gdpr-toggle">
                    <input type="checkbox" name="categories[]" value="necessary"
                           checked disabled>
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
                           id="gdpr-cat-analytics">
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
                           id="gdpr-cat-marketing">
                    <span class="ossn-gdpr-toggle-slider"></span>
                </label>
                <div class="ossn-gdpr-category-info">
                    <strong><?php echo $marketing_label; ?></strong>
                    <p><?php echo $marketing_desc; ?></p>
                </div>
            </div>
            <?php endif; ?>

            <div class="ossn-gdpr-modal-actions">
                <button type="submit"
                        class="ossn-gdpr-btn ossn-gdpr-btn-accept"
                        style="background:<?php echo $btn_color; ?>">
                    <?php echo ossn_print('gdpr:preferences:save'); ?>
                </button>
                <button type="button"
                        class="ossn-gdpr-btn ossn-gdpr-btn-reject"
                        onclick="OssnGDPR.closePreferences()">
                    <?php echo ossn_print('gdpr:preferences:cancel'); ?>
                </button>
            </div>
        </form>
    </div>
</div>
<!-- /OssnGDPR Cookie Banner -->
