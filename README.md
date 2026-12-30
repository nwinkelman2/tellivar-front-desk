# Tellivar Front Desk for WordPress

Answers your visitors at once, out of your own pages. What your site doesn't say becomes a message to you.

![The front desk on the page of a made-up bakery](screenshot.png)

**It never makes anything up.** Every answer is a passage of your own site, shown with the page it stands on. The answer is found in the visitor's browser: what they ask is sent to nobody until they press Send on a message to you. No cookies, no tracking.

## How it works

1. [Tellivar](https://tellivarai.com) reads the public pages of your site once and writes down which questions each passage answers.
2. This plugin puts the desk on your pages.
3. A visitor asks in their own words, typed or spoken. A small script finds the passage that answers. No AI model runs per visit.

## Install

1. Upload the folder to `wp-content/plugins` and activate the plugin.
2. Make a desk for your site in your Tellivar account and copy its key.
3. Paste the key under **Settings > Tellivar Front Desk**.

Nothing is loaded from our server before you save a key. What is loaded afterwards, and what a message sends, is written down in [readme.txt](readme.txt) under "External services".

## State

The plugin was tried in WordPress 7.2 with PHP 8.3, from setting up to switching off. The service behind it is in testing and opens in January 2027.

## License

GPL-2.0-or-later. Tellivar is a product of Northwest Ohio HR Consulting, LLC.
