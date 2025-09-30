=== Hotel WhatsApp Booking ===
Contributors: ahtisham
Requires at least: 5.0
Tested up to: 6.6
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight booking form that redirects to WhatsApp with the visitor's selected details. Works anywhere via shortcode; styles blend with Elementor.

== Description ==
Use the shortcode `[hotel_booking_form]` to render the form. When the visitor presses the button, they are redirected to WhatsApp (web or app) with a prefilled message containing Date, Nights, Adults, Children and Rooms.

== Installation ==
1. Upload the plugin zip and activate it.
2. Go to **Settings → WhatsApp Booking** and enter your WhatsApp number (country code + number, digits only).
3. Add the shortcode to a page or Elementor Shortcode widget: `[hotel_booking_form]`

== Settings ==
- **WhatsApp Number** (digits only, e.g. 923001234567)
- **Message Prefix** (first line of the message)

== Shortcode Attributes ==
- `nights_max` (default 30)
- `adults_max` (default 10)
- `children_max` (default 10)
- `rooms_max` (default 10)
- `button_text` (default "Check Availability!")

Example: `[hotel_booking_form nights_max="20" adults_max="6" button_text="Check Availability!"]`

== Changelog ==
= 1.1.0 =
* Initial public release.
