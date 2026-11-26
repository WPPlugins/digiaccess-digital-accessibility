=== digiaccess Digital Accessibility ===
Contributors: digiaccess
Tags: accessibility, wcag, remediation, screen reader, keyboard navigation
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Connect WordPress to digi·access for technical accessibility remediation, personalised user assistance and monitoring.

== Description ==

**Digital accessibility for WordPress: find barriers, reduce them and keep track of progress.**

This is the official WordPress integration for digi·smartPlugin, an external software-as-a-service developed by digi·access GmbH, a digital accessibility provider based in Germany. It enables website owners, agencies and organisations to connect their WordPress websites to the service without manually editing their theme or adding custom JavaScript.

The digi·access approach combines automated technical remediation, individual accessibility assistance and ongoing monitoring. The service is designed to support a broader accessibility strategy based on standards such as WCAG 2.2 and EN 301 549.

= Three complementary components =

* **[digi·smartPlugin](https://www.digiaccess.org/en/products/smartplugin/): Technical remediation.** The service can reduce selected technical barriers on the rendered website, including keyboard navigation issues, missing accessible names, ARIA attributes and missing alternative text. It continues working as website content changes.
* **digi·assistant: Accessibility assistance.** Visitors can adjust visual presentation and readability to their individual needs using options such as contrast, text size and read-aloud features. It complements technical remediation and is included in the service.
* **[digi·accessMonitor](https://www.digiaccess.org/en/products/accessmonitor/): Monitoring.** Included basic monitoring helps website owners identify barriers and track remaining work. Expanded monitoring is available separately.

= How the WordPress integration works =

Install the plugin and enable the integration under Settings > digi·access. The administrator explicitly enables the external service script, which is loaded on public pages only. An active free trial or paid subscription and domain activation by digi·access are required. No license key is entered in WordPress. The GPL-licensed WordPress integration itself is free and open source.

= Accessibility is an ongoing process =

Automated remediation and individual assistance cannot address every accessibility barrier. Manual testing, content improvements and further remediation may be necessary. This integration does not guarantee WCAG conformance or legal compliance.

Learn more about [digital accessibility with digi·access](https://www.digiaccess.org/en/) or [contact the digi·access team](https://www.digiaccess.org/en/contact-us/) to discuss activation and your website's requirements.

== External services ==

The integration depends on the digi·access SaaS service. When enabled, each public page requests the required JavaScript at https://download.digiaccess.org/digiaccess. This script provides the accessibility service on the rendered website. The external request may include standard browser connection information, including IP address, user agent and referrer, subject to browser settings. Further service communications depend on the activated features and provider configuration. No license credentials are stored by this WordPress integration, which only stores the administrator’s enable/disable preference. The service itself is separate from the GPL-licensed WordPress integration.

* Service and registration: https://www.digiaccess.org/
* Privacy policy: https://www.digiaccess.org/en/privacy-policy/
* Terms and conditions: https://www.digiaccess.org/en/terms-and-conditions/

To activate the external service for a new domain, the administrator must request domain activation from digi·access. The settings page provides a link to open an email draft addressed to hallo@digiaccess.org containing the website hostname and a request for contact details. No email is sent until the administrator sends it. Alternatively, use the linked contact form. The request is needed for service-side activation of a new domain, not to install or enable the open-source WordPress integration itself. Installing or activating this WordPress plugin does not by itself send an installation notification to digi·access.

Use the service only after ensuring that your website’s privacy information and configuration reflect your use of external services.

== Installation ==

1. Install and activate the WordPress plugin.
2. Remove any existing manual integration of the digi·access script to avoid duplicate loading.
3. Go to Settings > digi·access.
4. If this domain is not already activated, use the activation request link to send digi·access your domain and contact details. Arrange a trial or subscription.
5. Review the external service information, enable the integration and save.
6. Clear page caches and verify the integration on the public website.

== Frequently Asked Questions ==

= Is the WordPress integration free? =

Yes. The integration is free. Use of the external digi·smartPlugin service requires an active trial or subscription.

= Do I need to enter a license key in WordPress? =

No. The service is activated for your domain by digi·access.

= Does it guarantee accessibility compliance? =

No. The service addresses selected technical barriers. Manual testing and further improvements may be necessary.

= How do I disable the integration? =

Uncheck the enable setting under Settings > digi·access, save and clear any page caches, or deactivate the plugin.

== Changelog ==

= 1.0.0 =
* Initial WordPress integration.
