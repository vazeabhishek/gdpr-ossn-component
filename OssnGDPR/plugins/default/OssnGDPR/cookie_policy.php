<?php
/**
 * View: OssnGDPR/cookie_policy
 *
 * Renders the Cookie Policy page. Body content is editable from the admin panel.
 */

$settings = OssnGDPRConsent::getSettings();
$body     = $settings['cookie_policy_text'] ?? '';

if (empty(trim($body))) {
    $analytics_label = htmlspecialchars($settings['analytics_label'] ?? 'Analytics Cookies', ENT_QUOTES);
    $analytics_desc  = htmlspecialchars($settings['analytics_desc']  ?? 'Help us understand how visitors interact with our website.', ENT_QUOTES);
    $marketing_label = htmlspecialchars($settings['marketing_label'] ?? 'Marketing Cookies', ENT_QUOTES);
    $marketing_desc  = htmlspecialchars($settings['marketing_desc']  ?? 'Used to deliver personalised advertisements and track campaigns.', ENT_QUOTES);

    $body = '<p>This Cookie Policy explains what cookies are, which ones we use, and how you can manage them.</p>'

          . '<h3>What Are Cookies?</h3>'
          . '<p>Cookies are small text files stored on your device when you visit a website. They are widely used to make websites work more efficiently and to provide information to site owners.</p>'

          . '<h3>Cookies We Use</h3>'
          . '<table class="ossn-gdpr-cookie-table">'
          . '<thead><tr><th>Category</th><th>Description</th><th>Examples</th></tr></thead>'
          . '<tbody>'
          . '<tr>'
          . '  <td><strong>Necessary Cookies</strong></td>'
          . '  <td>Essential for the website to function. Cannot be disabled.</td>'
          . '  <td>Session cookie, CSRF token, GDPR consent record</td>'
          . '</tr>'
          . '<tr>'
          . '  <td><strong>' . $analytics_label . '</strong></td>'
          . '  <td>' . $analytics_desc . '</td>'
          . '  <td>_ga, _gid (Google Analytics)</td>'
          . '</tr>'
          . '<tr>'
          . '  <td><strong>' . $marketing_label . '</strong></td>'
          . '  <td>' . $marketing_desc . '</td>'
          . '  <td>Facebook Pixel, advertising identifiers</td>'
          . '</tr>'
          . '</tbody></table>'

          . '<h3>How to Manage Cookies</h3>'
          . '<p>You can change your cookie preferences at any time by visiting your '
          . '<a href="' . ossn_site_url('gdpr/user/preferences') . '">Cookie Preferences</a> page.</p>'
          . '<p>You can also control cookies through your browser settings. Note that disabling certain cookies may affect website functionality.</p>';
}
?>
<div class="ossn-gdpr-policy-page">
    <h2><?php echo ossn_print('gdpr:cookie_policy:title'); ?></h2>
    <div class="ossn-gdpr-policy-body">
        <?php echo $body; ?>
    </div>
    <p class="ossn-gdpr-manage-link">
        <a href="<?php echo ossn_site_url('gdpr/user/preferences'); ?>">
            &#9881; <?php echo ossn_print('gdpr:cookie:manage_preferences'); ?>
        </a>
    </p>
</div>
