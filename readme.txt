=== PW WooCommerce Bulk Edit ===
Contributors: pimwick
Donate link: https://www.pimwick.com/pw-bulk-edit/
Tags: woocommerce, products, utilities, tools, bulk, batch, mass, edit, bulk edit, multiple, sale price, sale, price, pimwick
Requires at least: 4.5
PHP Version: 5.6
Tested up to: 4.7
Stable tag: 1.24
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

PW WooCommerce Bulk Edit is a powerful way to update your WooCommerce product catalog. Finally, no more tedious clicking through countless pages!

== Description ==

PW WooCommerce Bulk Edit is a powerful way to update your WooCommerce product catalog.

**Your time is priceless**<br>
Finally, no more tedious clicking through countless pages! Make changes to your products at the same time with the power of PW WooCommerce Bulk Edit.

**Product maintenance, evolved**<br>
Incredibly intuitive, make changes in batches or individually. Shortcut controls mimic working in a spreadsheet. Save your filters with the Pro version to make future updates a snap.

**Edit with confidence**<br>
Changes are visible and only saved when you are ready. Price drops are highlighted red for mistake-free editing.

**Relax!**<br>
You're in control of your WooCommerce product catalog with the power of PW Bulk Edit.

* **Live Preview** - Easily see what you about to change <strong>before</strong> you hit save. No more surprises!
* Inline editing in addition to bulk editing
* Safety net: you can undo changes before saving
* Edit <strong>Variations</strong> just as quickly as simple products
* Change prices by a dollar amount or a percentage
* Search/replace text, append, prepend, or change capitalization
* Wildcard searches
* Keyboard navigation

> **The <a href="https://pimwick.com/pw-bulk-edit">Pro version</a> includes even more great features:**
>
> * Edit Sale Price, Sale Start Date, and Sale End Date
> * Bulk change the Sale price based on Regular price
> * Filter by Status
> * Edit Categories
> * Edit the Shipping Class
> * Save and load filters
> * Support for WooCommerce Brands plugin
> * 1 year of support
> * 1 year of upgrades
> * <a href="https://pimwick.com/pw-bulk-edit"><strong>Get these amazing features and more for just $20</strong></a>

**This WooCommerce bulk editor lets you modify a variety of product fields including:**

* Product Name
* Product Description
* SKU
* Regular Price
* Tax Status
* Tax Class
* Manage Stock
* Stock Quantity
* Allow Backorders
* Stock Status
* Catalog Visibility
* Featured
* Status


== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/pw-bulk-edit` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Access the plugin using your WordPress menu under “Pimwick Plugins”

== Screenshots ==

1. PW Bulk Edit is so easy to use!
2. Powerful bulk editing for WooCommerce products.
3. Pro level features at a fraction of the price of the competition.
4. Complex filtering has been simplified to give you ultimate flexibility and control.
5. Inline editing, with keyboard navigation.
6. Preview all changes before saving. Price drops highlight in red to give you confidence in your changes!

== Changelog ==

= 1.24 =
* Added matched record count. Statuses pulled from system rather than hard-coded with default statuses.

= 1.23 =
* Changed how prices are saved internally.

= 1.22 =
* Added a status update to the save process.

= 1.21 =
* Fixed a potential error for larger queries.

= 1.20 =
* Fixed an issue that can be caused by filtering on multiple fields.

= 1.19 =
* Updated SQL statement to allow for larger result sets to be processed during filtering.

= 1.18 =
* Reduce extra calls to clearing transients.

= 1.17 =
* Increased timeout during save to prevent timeout errors when saving lots of products.

= 1.16 =
* Stock settings can be changed on variations now.

= 1.15 =
* Fixed a bug that could prevent Sale Price from being bulk changed.

= 1.14 =
* Added some hooks for other plugin authors to add functionality. Output SQL errors on filter to aid in troubleshooting.

= 1.11 =
* Added the ability to clear price fields.

= 1.9 =
* Allow whole number prices to be bulk updated to decimal values (for example, $4 can be changed to $4.50).

= 1.8 =
* Fixed an issue that prevented variations from updating due to caching.

= 1.7 =
* Stock fields no longer appear if you don't have the Manage Stock option enabled in WooCommerce.

= 1.6 =
* Added support for the WooCommerce Subscriptions plugin!
* Pro version includes support for the WooCommerce Brands plugin.
* Admin-level access is no longer required. Now works for any user with the Shop Manager role (or greater).
* Small bugfixes.

= 1.5 =
* Fixed an issue with Price not updating sometimes. Added social share buttons.

= 1.4 =
* Added Help Documentation.

= 1.3 =
* Small bugfixes.

= 1.2 =
* Fixed an issue that could cause the Currency or Text bulk edit dialog to be blank.

= 1.1 =
* Removed erroneous dollar sign on the bulk change number dialog.

= 1.0 =
* Initial version

== Upgrade Notice ==

= 1.24 =
* Added matched record count. Statuses pulled from system rather than hard-coded with default statuses.

= 1.23 =
* Changed how prices are saved internally.

= 1.22 =
* Added a status update to the save process.

= 1.21 =
* Fixed a potential error for larger queries.

= 1.20 =
* Fixed an issue that can be caused by filtering on multiple fields.

= 1.19 =
* Updated SQL statement to allow for larger result sets to be processed during filtering.

= 1.18 =
* Reduce extra calls to clearing transients.

= 1.17 =
* Increased timeout during save to prevent timeout errors when saving lots of products.

= 1.16 =
* Stock settings can be changed on variations now.

= 1.15 =
* Fixed a bug that could prevent Sale Price from being bulk changed.

= 1.14 =
* Added some hooks for other plugin authors to add functionality. Output SQL errors on filter to aid in troubleshooting.

= 1.11 =
* Added the ability to clear price fields.

= 1.9 =
* Allow whole number prices to be bulk updated to decimal values (for example, $4 can be changed to $4.50).

= 1.8 =
* Fixed an issue that prevented variations from updating due to caching.

= 1.7 =
* Stock fields no longer appear if you don't have the Manage Stock option enabled in WooCommerce.

= 1.6 =
* Added support for the WooCommerce Subscriptions plugin!
* Pro version includes support for the WooCommerce Brands plugin.
* Admin-level access is no longer required. Now works for any user with the Shop Manager role (or greater).
* Small bugfixes.

= 1.5 =
* Fixed an issue with Price not updating sometimes. Added social share buttons.

= 1.4 =
* Added Help Documentation.

= 1.3 =
* Small bugfixes.

= 1.2 =
* Fixed an issue that could cause the Currency or Text bulk edit dialog to be blank.

= 1.0 =
Initial version

== Frequently Asked Questions ==
**How many products can this plugin modify at a time?**

* This depends on your server. The plugin itself doesn't limit the number of items that can be changed at once.

**What is included with the Pro version?**

* Save and load filters
* Edit Categories
* Edit Sale Price, Sale Start Date, and Sale End Date
* Support for WooCommerce Brands plugin
* Bulk change the Sale price based on Regular price
* Edit the Shipping Class
* 1 year of support
* 1 year of upgrades

**Where can I get the Pro version?**

* Buy the Pro Version for only $20 here: https://pimwick.com/pw-bulk-edit
