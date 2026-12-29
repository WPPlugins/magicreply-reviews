=== MagicReply Reviews Widget for Google ===
Contributors: aquataze
Tags: google reviews, reviews, reviews widget, testimonials, review widget
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 1.2.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your Google reviews on your site with a block, a shortcode or a sidebar widget. Free review widget, no coding.

== Description ==

MagicReply Reviews Widget for Google puts your Google reviews on your WordPress site. Sign up to MagicReply for free, paste your widget's embed code (or only its widget id) in the plugin settings, and add the block or the shortcode where the reviews should show.

* **Google reviews** from the Google Business Profile you connect to MagicReply
* **Choose which reviews show** in your MagicReply account
* **New reviews show up by themselves**; you never edit the page again
* **Works for every author**: unlike pasting the HTML embed, the block and shortcode keep working for users who cannot post scripts
* **Light, dark or automatic** theme, and a fixed or automatic height
* **Paste the embed code or the id**: the settings, block and shortcode take either
* **No cookies, no local storage, no admin calls home**

This plugin shows reviews from Google Business Profile and is not affiliated with or endorsed by Google. Google is a trademark of Google LLC.

= Three steps =

1. [Get a free widget id](https://magicreply.ai/website-reviews?utm_source=wordpress&utm_medium=plugin&utm_campaign=readme) from MagicReply.
2. Copy your widget's embed code in MagicReply, paste it (or only its widget id) under Settings > MagicReply Reviews and save.
3. Add the **MagicReply Reviews** block to a page, or type `[magicreply_reviews]`.

= Shortcode attributes =

* `id` - a widget id (default: the one saved under Settings)
* `height` - a number of pixels, or `auto` (default: auto)
* `theme` - `light`, `dark` or `auto` (default: as set in MagicReply)

`[magicreply_reviews]`

`[magicreply_reviews id="YOUR_WIDGET_ID" height="500" theme="dark"]`

= External services =

This plugin shows reviews from the MagicReply service, so it needs a free MagicReply account and depends on that service to work. It does not store any reviews itself.

What is sent, and when:

* On a page that shows a MagicReply widget, the visitor's browser loads `https://api.magicreply.ai/api/website-reviews/embed.js`.
* That script asks `https://api.magicreply.ai` for the reviews of the widget id on the page. The request carries the widget id. Like any web request it also reaches the service with the visitor's IP address and browser details.
* Review cards can show each reviewer's Google profile photo. Those photos are Google's images, so the visitor's browser loads them from Google's servers (googleusercontent.com). Google's privacy policy: [https://policies.google.com/privacy](https://policies.google.com/privacy).
* What MagicReply counts and keeps: for each widget view, the website it was on (its host name, such as example.com), the time, the kind of device (phone, tablet or computer), and a one-way code made from the visitor's IP address and the day, never the IP address itself; the code changes every day. Until 6 January 2027 it keeps less: only which websites showed a widget on each day.
* The script sets no cookies and uses no local storage.
* The plugin sends nothing from the admin screens, and nothing on pages without a widget.

The service is run by MagicReply (Somnus Labs). Terms of use: [https://magicreply.ai/terms](https://magicreply.ai/terms). Privacy policy: [https://magicreply.ai/privacy](https://magicreply.ai/privacy).

The "Powered by MagicReply" line inside a widget shows on MagicReply's free plan; paid plans can go without it. The "Reviews managed by MagicReply" link under a widget is off until you turn it on under Settings > MagicReply Reviews.

== Installation ==

1. In your WordPress admin, go to Plugins > Add New Plugin, search for "MagicReply Reviews Widget for Google", click Install Now, then Activate. Or upload the plugin zip under Plugins > Add New Plugin > Upload Plugin.
2. Go to Settings > MagicReply Reviews. Paste your widget id and click Save Changes. No widget id yet? Use the "Get a free widget id" link on that page.
3. Edit a page, add the MagicReply Reviews block (or a Shortcode block with `[magicreply_reviews]`), and publish.
4. For a sidebar, add the MagicReply Reviews widget under Appearance > Widgets.

== Frequently Asked Questions ==

= Where do I get a widget id? =

Use the "Get a free widget id" link under Settings > MagicReply Reviews, or go to [magicreply.ai/website-reviews](https://magicreply.ai/website-reviews?utm_source=wordpress&utm_medium=plugin&utm_campaign=readme). Sign up, connect your Google Business Profile and copy your widget's embed code. Paste the whole code, or only the id in `data-magicreply-widget="..."`.

= Does it cost anything? =

The plugin and the review widget are free. MagicReply also has paid plans for drafting replies to reviews; you do not need one for the widget.

= Can I show more than one widget? =

Yes. Give each block or shortcode its own `id`.

= Is the widget responsive? =

Yes. It fits the width of the place you put it.

= Can I change how it looks? =

In WordPress you can set the theme (light, dark or automatic) and the height. Which reviews show is chosen in your MagicReply account.

= Does the plugin set cookies or track visitors? =

No cookies: neither the plugin nor the widget sets cookies or uses local storage. MagicReply does count each widget view, with the website it was on and a one-way code made from the visitor's IP address and the day (never the IP address itself); until 6 January 2027 it counts only which websites showed a widget each day. See "External services" above for the details.

= Nothing shows on the page. Why? =

The block and shortcode need a widget id: in the block settings, in `id="..."`, or saved under Settings > MagicReply Reviews. Logged-in editors see a note when it is missing; visitors see nothing. If an id is set, check it against the embed code in MagicReply: an id that matches no widget cannot load any reviews.

= Is a link to MagicReply added to my site? =

Not by the plugin, unless you turn on the credit link under Settings > MagicReply Reviews. The widget itself shows "Powered by MagicReply" on MagicReply's free plan.

== Screenshots ==

1. Google reviews from MagicReply on a page.
2. Settings > MagicReply Reviews, with the "Get a free widget id" link.
3. The MagicReply Reviews block and its settings in the block editor.

== Changelog ==

= 1.2.2 =
* The widget id field, the block and the shortcode take a pasted MagicReply embed code and keep its widget id.
* Settings and readme say to copy the embed code, which is what MagicReply hands out.
* The readme no longer promises layout, badge or floating tab settings, and names Google's servers for reviewer photos under External services.
* Tested up to WordPress 7.2, and on WordPress 5.8.
* The readme says exactly what MagicReply counts about visitors, and the screenshots show an invented shop's page.

= 1.2.1 =
* New name: MagicReply Reviews Widget for Google.
* The readme says the plugin is not affiliated with or endorsed by Google.
* Each setting registers its own named sanitize callback; the API base URL accepts only http and https.
* The sidebar widget escapes its output with wp_kses.

= 1.2.0 =
* New plugin name.
* Settings has a "Get a free widget id" link and a Settings link on the Plugins screen.
* The block is rendered on the server, so it always prints the current embed. Blocks saved by earlier versions keep working.
* The embed script carries data-api and loads deferred, the same as the HTML embed from the MagicReply app.
* The theme now follows the widget's setting in MagicReply unless you pick one.
* With no widget id, visitors see nothing and editors see a note.
* Deleting the plugin removes its settings.
* Tested up to WordPress 7.2.

= 1.1.0 =
* Prepare the plugin for the WordPress.org directory.
* Tested up to WordPress 7.1.
* The "Reviews managed by MagicReply" link under shortcode widgets is now off until you turn it on in Settings.
* Sanitize every saved setting, and check height and theme values before output.
* The block editor script loads in the footer and uses the block editor package.
* Block editor labels can be translated.
* Add an "External service" section to the readme.

= 1.0.1 =
* Load the reviews embed script when the MagicReply Reviews block renders, including in template parts.
* Give each shortcode, sidebar widget and block mount its own element id.

= 1.0.0 =
* Initial release with a shortcode, a block and a sidebar widget.

== Upgrade Notice ==

= 1.2.2 =
You can paste the whole embed code from MagicReply into the widget id field. Nothing changes on your site.

= 1.2.1 =
New plugin name. Nothing changes on your site.

= 1.2.0 =
The block renders on the server and the theme follows your MagicReply widget unless you pick one. Deleting the plugin now removes its settings.

= 1.1.0 =
The credit link under shortcode widgets is now opt-in. Turn it on under Settings > MagicReply Reviews if you want it.
