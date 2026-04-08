<?php
// License enforcement removed. Plugin is commercially licensed — see README.md.

<div id="ossn-gdpr-trial-expired"
     role="alert"
     style="
         position:fixed;
         bottom:0; left:0; right:0;
         z-index:9999;
         background:#c0392b;
         color:#fff;
         padding:14px 24px;
         font-size:14px;
         display:flex;
         align-items:center;
         justify-content:space-between;
         flex-wrap:wrap;
         gap:12px;
         box-shadow:0 -2px 12px rgba(0,0,0,.4);
         font-family:inherit;">

    <div style="display:flex;align-items:center;gap:10px;">
        <span style="font-size:20px;">⚠️</span>
        <div>
            <strong style="font-size:15px;">OssnGDPR — Trial Expired</strong><br>
            <span style="opacity:.9;">
                The 3-day trial has ended. Your site's cookie consent banner is
                <strong>not visible to visitors</strong>, which means your site is
                currently <strong>not GDPR compliant</strong>.
                To restore compliance, please enter your license key below.
            </span>
        </div>
    </div>

    <a href="<?php echo ossn_site_url('gdpr/admin'); ?>"
       style="
           background:#fff;
           color:#c0392b;
           font-weight:700;
           padding:8px 18px;
           border-radius:6px;
           text-decoration:none;
           white-space:nowrap;
           flex-shrink:0;">
        Enter License Key →
    </a>
</div>
<!-- /OssnGDPR Trial Expired Notice -->
