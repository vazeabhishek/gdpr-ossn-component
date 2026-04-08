<?php
/**
 * View: OssnGDPR/privacy_policy
 *
 * Renders the Privacy Policy page. Body content is editable from the admin panel.
 */

$settings = OssnGDPRConsent::getSettings();
$body     = $settings['privacy_policy_text'] ?? '';

if (empty(trim($body))) {
    // Default placeholder
    $site_name = ossn_site_settings('site_name') ?? 'Our Social Network';
    $body = '<p>This Privacy Policy describes how <strong>' . htmlspecialchars($site_name, ENT_QUOTES) . '</strong> ('
          . '"we", "us", or "our") collects, uses, and shares information about you when you use our services.</p>'

          . '<h3>1. What Personal Data We Collect</h3>'
          . '<ul>'
          . '<li>Account information (name, email address, username)</li>'
          . '<li>Profile information you choose to provide</li>'
          . '<li>Content you post (text, images, comments)</li>'
          . '<li>Technical data (IP address, browser type, device identifiers)</li>'
          . '<li>Usage data (pages visited, features used, timestamps)</li>'
          . '</ul>'

          . '<h3>2. Why We Collect It (Purpose &amp; Legal Basis)</h3>'
          . '<ul>'
          . '<li><strong>Contract performance</strong> – to provide you with the social network service</li>'
          . '<li><strong>Consent</strong> – for analytics and marketing cookies (you may withdraw at any time)</li>'
          . '<li><strong>Legitimate interest</strong> – to protect the security and integrity of our platform</li>'
          . '</ul>'

          . '<h3>3. How Long Data Is Stored</h3>'
          . '<p>We retain your personal data for as long as your account is active. If you request deletion, your data will be removed within 30 days except where we are legally required to retain it.</p>'

          . '<h3>4. Your Rights</h3>'
          . '<p>Under GDPR you have the right to:</p>'
          . '<ul>'
          . '<li>Access your personal data</li>'
          . '<li>Correct inaccurate data</li>'
          . '<li>Delete your data ("right to be forgotten")</li>'
          . '<li>Restrict or object to processing</li>'
          . '<li>Data portability (receive your data in a machine-readable format)</li>'
          . '<li>Withdraw consent at any time</li>'
          . '</ul>'
          . '<p>To exercise these rights, visit your <a href="' . ossn_site_url('gdpr/user/data') . '">Privacy Settings</a> page or contact us.</p>'

          . '<h3>5. Contact Us</h3>'
          . '<p>If you have questions about this policy, please contact the site administrator.</p>';
}
?>
<div class="ossn-gdpr-policy-page">
    <h2><?php echo ossn_print('gdpr:privacy_policy:title'); ?></h2>
    <div class="ossn-gdpr-policy-body">
        <?php echo $body; ?>
    </div>
</div>
