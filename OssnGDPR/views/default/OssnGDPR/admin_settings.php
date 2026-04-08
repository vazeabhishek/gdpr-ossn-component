<?php
/**
 * View: OssnGDPR/admin_settings
 *
 * Admin panel for configuring the GDPR plugin: text, colours, categories.
 *
 * @var array $vars['settings']  Current settings from OssnGDPRConsent::getSettings()
 */

$settings = $vars['settings'] ?? [];

function gs($key, $default = '') {
    global $settings;
    return htmlspecialchars($settings[$key] ?? $default, ENT_QUOTES);
}
?>
<div class="ossn-gdpr-admin-wrap">
    <h2><?php echo ossn_print('gdpr:admin:title'); ?></h2>

    <?php echo ossn_view('output/messages'); ?>

    <form method="post"
          action="<?php echo ossn_action_url('gdpr/admin_settings'); ?>"
          class="ossn-gdpr-admin-form">

        <?php echo ossn_form_token(); ?>

        <!-- ── Banner Text ────────────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:banner'); ?></legend>

            <div class="ossn-gdpr-field">
                <label for="gdpr-banner-title">
                    <?php echo ossn_print('gdpr:admin:field:banner_title'); ?>
                </label>
                <input type="text" id="gdpr-banner-title" name="banner_title"
                       value="<?php echo gs('banner_title', 'We use cookies'); ?>"
                       maxlength="120" required>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-banner-text">
                    <?php echo ossn_print('gdpr:admin:field:banner_text'); ?>
                </label>
                <textarea id="gdpr-banner-text" name="banner_text" rows="4"><?php
                    echo gs('banner_text');
                ?></textarea>
            </div>
        </fieldset>

        <!-- ── Colours ───────────────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:colors'); ?></legend>

            <div class="ossn-gdpr-field ossn-gdpr-field-color">
                <label for="gdpr-bg-color">
                    <?php echo ossn_print('gdpr:admin:field:bg_color'); ?>
                </label>
                <input type="color" id="gdpr-bg-color" name="banner_bg_color"
                       value="<?php echo gs('banner_bg_color', '#1a1a2e'); ?>">
            </div>

            <div class="ossn-gdpr-field ossn-gdpr-field-color">
                <label for="gdpr-text-color">
                    <?php echo ossn_print('gdpr:admin:field:text_color'); ?>
                </label>
                <input type="color" id="gdpr-text-color" name="banner_text_color"
                       value="<?php echo gs('banner_text_color', '#ffffff'); ?>">
            </div>

            <div class="ossn-gdpr-field ossn-gdpr-field-color">
                <label for="gdpr-btn-color">
                    <?php echo ossn_print('gdpr:admin:field:button_color'); ?>
                </label>
                <input type="color" id="gdpr-btn-color" name="banner_button_color"
                       value="<?php echo gs('banner_button_color', '#e94560'); ?>">
            </div>
        </fieldset>

        <!-- ── Cookie Categories ─────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:categories'); ?></legend>

            <div class="ossn-gdpr-field ossn-gdpr-field-toggle">
                <label>
                    <input type="hidden"   name="enable_analytics" value="0">
                    <input type="checkbox" name="enable_analytics" value="1"
                        <?php echo ($settings['enable_analytics'] ?? '1') === '1' ? 'checked' : ''; ?>>
                    <?php echo ossn_print('gdpr:admin:field:enable_analytics'); ?>
                </label>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-analytics-label">
                    <?php echo ossn_print('gdpr:admin:field:analytics_label'); ?>
                </label>
                <input type="text" id="gdpr-analytics-label" name="analytics_label"
                       value="<?php echo gs('analytics_label', 'Analytics Cookies'); ?>">
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-analytics-desc">
                    <?php echo ossn_print('gdpr:admin:field:analytics_desc'); ?>
                </label>
                <input type="text" id="gdpr-analytics-desc" name="analytics_desc"
                       value="<?php echo gs('analytics_desc'); ?>">
            </div>

            <hr>

            <div class="ossn-gdpr-field ossn-gdpr-field-toggle">
                <label>
                    <input type="hidden"   name="enable_marketing" value="0">
                    <input type="checkbox" name="enable_marketing" value="1"
                        <?php echo ($settings['enable_marketing'] ?? '1') === '1' ? 'checked' : ''; ?>>
                    <?php echo ossn_print('gdpr:admin:field:enable_marketing'); ?>
                </label>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-marketing-label">
                    <?php echo ossn_print('gdpr:admin:field:marketing_label'); ?>
                </label>
                <input type="text" id="gdpr-marketing-label" name="marketing_label"
                       value="<?php echo gs('marketing_label', 'Marketing Cookies'); ?>">
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-marketing-desc">
                    <?php echo ossn_print('gdpr:admin:field:marketing_desc'); ?>
                </label>
                <input type="text" id="gdpr-marketing-desc" name="marketing_desc"
                       value="<?php echo gs('marketing_desc'); ?>">
            </div>
        </fieldset>

        <!-- ── Policy Pages ───────────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:policies'); ?></legend>
            <p class="ossn-gdpr-hint"><?php echo ossn_print('gdpr:admin:policies:hint'); ?></p>

            <div class="ossn-gdpr-field">
                <label for="gdpr-privacy-policy">
                    <?php echo ossn_print('gdpr:admin:field:privacy_policy'); ?>
                    <a href="<?php echo ossn_site_url('privacy-policy'); ?>" target="_blank">
                        (<?php echo ossn_print('gdpr:admin:preview'); ?>)
                    </a>
                </label>
                <textarea id="gdpr-privacy-policy" name="privacy_policy_text" rows="12"><?php
                    echo $settings['privacy_policy_text'] ?? '';
                ?></textarea>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-cookie-policy">
                    <?php echo ossn_print('gdpr:admin:field:cookie_policy'); ?>
                    <a href="<?php echo ossn_site_url('cookie-policy'); ?>" target="_blank">
                        (<?php echo ossn_print('gdpr:admin:preview'); ?>)
                    </a>
                </label>
                <textarea id="gdpr-cookie-policy" name="cookie_policy_text" rows="12"><?php
                    echo $settings['cookie_policy_text'] ?? '';
                ?></textarea>
            </div>
        </fieldset>

        <div class="ossn-gdpr-admin-submit">
            <button type="submit" class="ossn-gdpr-btn ossn-gdpr-btn-accept">
                <?php echo ossn_print('gdpr:admin:save'); ?>
            </button>
        </div>
    </form>
</div>


        <!-- ── Banner Text ────────────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:banner'); ?></legend>

            <div class="ossn-gdpr-field">
                <label for="gdpr-banner-title">
                    <?php echo ossn_print('gdpr:admin:field:banner_title'); ?>
                </label>
                <input type="text" id="gdpr-banner-title" name="banner_title"
                       value="<?php echo gs('banner_title', 'We use cookies'); ?>"
                       maxlength="120" required>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-banner-text">
                    <?php echo ossn_print('gdpr:admin:field:banner_text'); ?>
                </label>
                <textarea id="gdpr-banner-text" name="banner_text" rows="4"><?php
                    echo gs('banner_text');
                ?></textarea>
            </div>
        </fieldset>

        <!-- ── Colours ───────────────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:colors'); ?></legend>

            <div class="ossn-gdpr-field ossn-gdpr-field-color">
                <label for="gdpr-bg-color">
                    <?php echo ossn_print('gdpr:admin:field:bg_color'); ?>
                </label>
                <input type="color" id="gdpr-bg-color" name="banner_bg_color"
                       value="<?php echo gs('banner_bg_color', '#1a1a2e'); ?>">
            </div>

            <div class="ossn-gdpr-field ossn-gdpr-field-color">
                <label for="gdpr-text-color">
                    <?php echo ossn_print('gdpr:admin:field:text_color'); ?>
                </label>
                <input type="color" id="gdpr-text-color" name="banner_text_color"
                       value="<?php echo gs('banner_text_color', '#ffffff'); ?>">
            </div>

            <div class="ossn-gdpr-field ossn-gdpr-field-color">
                <label for="gdpr-btn-color">
                    <?php echo ossn_print('gdpr:admin:field:button_color'); ?>
                </label>
                <input type="color" id="gdpr-btn-color" name="banner_button_color"
                       value="<?php echo gs('banner_button_color', '#e94560'); ?>">
            </div>
        </fieldset>

        <!-- ── Cookie Categories ─────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:categories'); ?></legend>

            <div class="ossn-gdpr-field ossn-gdpr-field-toggle">
                <label>
                    <input type="hidden"   name="enable_analytics" value="0">
                    <input type="checkbox" name="enable_analytics" value="1"
                        <?php echo ($settings['enable_analytics'] ?? '1') === '1' ? 'checked' : ''; ?>>
                    <?php echo ossn_print('gdpr:admin:field:enable_analytics'); ?>
                </label>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-analytics-label">
                    <?php echo ossn_print('gdpr:admin:field:analytics_label'); ?>
                </label>
                <input type="text" id="gdpr-analytics-label" name="analytics_label"
                       value="<?php echo gs('analytics_label', 'Analytics Cookies'); ?>">
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-analytics-desc">
                    <?php echo ossn_print('gdpr:admin:field:analytics_desc'); ?>
                </label>
                <input type="text" id="gdpr-analytics-desc" name="analytics_desc"
                       value="<?php echo gs('analytics_desc'); ?>">
            </div>

            <hr>

            <div class="ossn-gdpr-field ossn-gdpr-field-toggle">
                <label>
                    <input type="hidden"   name="enable_marketing" value="0">
                    <input type="checkbox" name="enable_marketing" value="1"
                        <?php echo ($settings['enable_marketing'] ?? '1') === '1' ? 'checked' : ''; ?>>
                    <?php echo ossn_print('gdpr:admin:field:enable_marketing'); ?>
                </label>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-marketing-label">
                    <?php echo ossn_print('gdpr:admin:field:marketing_label'); ?>
                </label>
                <input type="text" id="gdpr-marketing-label" name="marketing_label"
                       value="<?php echo gs('marketing_label', 'Marketing Cookies'); ?>">
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-marketing-desc">
                    <?php echo ossn_print('gdpr:admin:field:marketing_desc'); ?>
                </label>
                <input type="text" id="gdpr-marketing-desc" name="marketing_desc"
                       value="<?php echo gs('marketing_desc'); ?>">
            </div>
        </fieldset>

        <!-- ── Policy Pages ───────────────────────────────────────────── -->
        <fieldset>
            <legend><?php echo ossn_print('gdpr:admin:section:policies'); ?></legend>
            <p class="ossn-gdpr-hint"><?php echo ossn_print('gdpr:admin:policies:hint'); ?></p>

            <div class="ossn-gdpr-field">
                <label for="gdpr-privacy-policy">
                    <?php echo ossn_print('gdpr:admin:field:privacy_policy'); ?>
                    <a href="<?php echo ossn_site_url('privacy-policy'); ?>" target="_blank">
                        (<?php echo ossn_print('gdpr:admin:preview'); ?>)
                    </a>
                </label>
                <textarea id="gdpr-privacy-policy" name="privacy_policy_text" rows="12"><?php
                    echo $settings['privacy_policy_text'] ?? '';
                ?></textarea>
            </div>

            <div class="ossn-gdpr-field">
                <label for="gdpr-cookie-policy">
                    <?php echo ossn_print('gdpr:admin:field:cookie_policy'); ?>
                    <a href="<?php echo ossn_site_url('cookie-policy'); ?>" target="_blank">
                        (<?php echo ossn_print('gdpr:admin:preview'); ?>)
                    </a>
                </label>
                <textarea id="gdpr-cookie-policy" name="cookie_policy_text" rows="12"><?php
                    echo $settings['cookie_policy_text'] ?? '';
                ?></textarea>
            </div>
        </fieldset>

        <div class="ossn-gdpr-admin-submit">
            <button type="submit" class="ossn-gdpr-btn ossn-gdpr-btn-accept">
                <?php echo ossn_print('gdpr:admin:save'); ?>
            </button>
        </div>
    </form>
</div>
