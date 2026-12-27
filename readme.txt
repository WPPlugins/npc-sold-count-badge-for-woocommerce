=== NPC Sold Count Badge for WooCommerce – Show Units Sold & Total Sales Count ===
Contributors: noamnpc
Tags: sold count, units sold, total sales, sales badge, social proof
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show the sold count of a WooCommerce product: "12 sold" on the product page, from the real total sales, once it has sold enough.

== Description ==

Show the number of units sold on the WooCommerce product page. Shoppers trust what others have bought, so this sold count badge prints one short message, such as "12 sold", once the product's real total sales reach the minimum you set.

* **A minimum**: the badge stays hidden until the product has sold at least this many.
* **Your words**: edit the message; {count} becomes the number sold.
* The number is WooCommerce's own total sales for the product; nothing is invented or rounded up.
* Works with high-performance order storage.
* No external requests, no tracking, no account.

**When the badge shows**

1. The badge is switched on in WooCommerce > Sold Count Badge.
2. The product has sold at least your minimum, and at least one.

With the minimum at 10, a product with 9 sales shows nothing and a product with 10 shows "10 sold". New products stay clean until they have a number worth showing.

**Choosing the minimum**

Open WooCommerce > Analytics > Products and look at the items sold. Pick a number that your good sellers pass and your slow ones do not. The setting starts at 5.

**Messages you can copy**

* `{count} sold` (the one you start with)
* `Already {count} of these sold`
* `{count} sold in our shop so far`

The figure counts units sold, not people: one order with three of the same item adds three. That is why the examples say "sold" and not "customers".

**A different minimum for some products**

Add this to your child theme's functions.php or a snippets plugin. Here products that cost 500 or more need only 3 sales, and all others use your setting:

    add_filter( 'npc_scb_threshold', function ( $minimum, $product ) {
        return (float) $product->get_price() >= 500 ? 3 : $minimum;
    }, 10, 2 );

**Change how it looks**

The text colour is in the settings. The badge is one paragraph with the class `npc-scb`, so your theme's CSS can style it:

    .npc-scb { background: #e8f5e9; padding: .4em .8em; border-radius: 4px; }

**More free plugins from NPCoding**

Each one does one job and works without the others.

* [NPC Low Stock Notice](https://wordpress.org/plugins/npc-low-stock-notice-for-woocommerce/): shows "Only 3 left in stock" on the product page, from the real stock.
* [NPC Checkout Trust Notice](https://wordpress.org/plugins/npc-checkout-trust-notice-for-woocommerce/): up to four true lines by the place-order button, and a weekly check of your checkout.
* [NPC Conversion Advisor](https://wordpress.org/plugins/npc-conversion-advisor-for-woocommerce/): a daily audit of your store: where shoppers leave and what to fix first.

== Installation ==

1. Install and activate the plugin. WooCommerce must be active.
2. Open WooCommerce > Sold Count Badge, set the minimum, and switch the badge on.

== Frequently Asked Questions ==

= Does it change orders or sales numbers? =
No. It only reads the product's total sales and prints a message.

= Where does the badge appear? =
On the single product page, below the price. A site can change the minimum with the `npc_scb_threshold` filter.

= Why do I not see the badge? =
Check that the badge is on and that the product has sold at least the minimum. If you use page caching, clear the cache.

= Where does the number come from? =
From the total sales WooCommerce keeps for each product. WooCommerce raises it when an order moves to processing, on hold or completed. The plugin reads it and never writes it.

= Does it cover sales from another platform? =
Only what WooCommerce has recorded. If you moved your shop and your import brought the total sales along, they count. If not, the count starts from the move.

= Is it for the last week or month? =
No. It is the total since the product was added. The message should not say "today" or "this week".

= Does it work with variable products? =
Yes. WooCommerce keeps one total for the whole product, so all sizes and colours are counted together.

= Does it show on shop and category pages? =
No, only on the single product page.

= What is left behind if I delete it? =
Nothing. The plugin saves one setting, and deleting the plugin removes it.

== Changelog ==

= 0.1.1 =
* Right-to-left stores: a message written in a left-to-right language now keeps its number and punctuation in order.
* Tested with WordPress 7.2 and WooCommerce 11.4.

= 0.1.0 =
* First release.

== Screenshots ==

1. The badge on the product page, shown once the product has sold the minimum number.
2. The settings page: minimum, message and colour.
3. Products under the minimum show nothing.
4. Your own words and colour, on another product.
5. The same badge on a phone.

== Trademarks ==

WooCommerce is a trademark of Automattic Inc.; WordPress is a trademark of the WordPress Foundation. This plugin is an add-on for WooCommerce, made independently: it is not affiliated with or endorsed by either.
