=== Vemetric ===
Contributors: vemetric
Tags: vemetric, analytics, web analytics, stats, privacy
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.10
License: MIT
License URI: https://opensource.org/licenses/MIT

Vemetric is a lightweight, privacy-first analytics tool that helps you understand how your users are interacting with your website.

== Description ==
This is the official WordPress plugin for Vemetric, that automatically adds Vemetric to your website and helps you understand how your users are interacting with your website.

**Features:**
- Automatically injects the Vemetric script and tracks pageviews and outbound link clicks.
- Optionally track custom events via data attributes or JavaScript.
- Ability to track events in the PHP backend via the Vemetric PHP SDK.

== Installation ==
1. Install the plugin through the WordPress Plugins page, or upload the plugin files to the `/wp-content/plugins/vemetric` directory.
2. Activate the plugin through the 'Plugins' page in WordPress.
3. Provide your Vemetric project token in the plugin settings. (You can find it in your Vemetric project settings)
4. You're ready to track your website's traffic and user interactions. Vemetric automatically adds the script to your website.

== Screenshots ==

1. Vemetric Analytics Dashboard
2. Vemetric User Journey Page
3. Vemetric WordPress Plugin Settings

== Frequently Asked Questions ==

= What kind of Analytics does Vemetric provide? =
Vemetric provides you with Web- and Product Analytics. Doesn't matter if you're running a simple website or a more complex product like a SaaS, Vemetric has you covered and you don't need another tracking solution in your toolbelt.

= Does Vemetric use Cookies? =
By default Vemetric doesn't use any kind of Cookies and all our servers are hosted in the EU. Vemetric is therefore GDPR compliant. For identifying recurring visitors on the same day, we generate a unique hash for each of your visitors with a daily rotating salt.

= Can I see a demo of Vemetric in action? =
Yes, you can take a look at a [public dashboard with real live data](https://app.vemetric.com/public/snappify.com)

= Is Vemetric Open Source? =
Yes, Vemetric is open source and licensed under the AGPLv3 license. You can find the code on [GitHub](https://github.com/vemetric/vemetric).

= Where can I find the Terms of Service for Vemetric? =
You can review the [Vemetric Terms of Service](https://vemetric.com/legal/terms-of-service)

== Upgrade Notice ==
Please make sure you make a backup of your database before updating any version to ensure that none of your data is lost.

== Changelog ==
= 1.0.10 =
Update the Vemetric PHP SDK to 0.3.0 (removing Guzzle runtime dependencies) and add compatibility with WordPress 7.2.

= 1.0.9 =
Update the Vemetric PHP SDK to 0.2.4 and Guzzle dependencies to resolve security advisories.

= 1.0.8 =
Update the Vemetric PHP SDK to 0.2.3 and add compatibility with WordPress 7.1.

= 1.0.7 =
Increase supported Wordpress Version.

= 1.0.6 =
Update dependencies.

= 1.0.5 =
Provide all Vemetric Options via inline script.

= 1.0.4 =
Fixed external dependencies.

= 1.0.2 =
Updated Vemetric PHP SDK.

= 1.0.1 =
Updated FAQs.

= 1.0.0 =
Initial release.

== Support ==
For any issues or support requests, please reach out to us through one of the following channels:
- Chat with us via the chat widget on [our Website](https://vemetric.com)
- Open an issue in our [GitHub repository](https://github.com/vemetric/vemetric)
