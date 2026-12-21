# Single Quantity for Magento 2

**Sembricks_SingleQty**: for shops where every product is one of a kind.

Vintage, antiques, second-hand, art, militaria, collectibles: when you only ever have one of each item, a quantity field just confuses customers. They read "Qty 0" as stock, type 5 into it, or think an item is still available when it is not. This module takes the quantity out of the storefront completely:

- **No quantity field** on the product page, the cart page or the minicart.
- **Always exactly 1** of a product in the cart. Adding the same product again, changing the quantity on the cart page or in the minicart (also via a tampered request) leaves it at 1. Setting 0 or removing still removes the line.
- **Add to Cart only when the product is salable.** Sold-out products show no button.
- **On/off per store view**, so it can be used in one store and not in another.

Orders created in the admin are not affected, so staff can still sell multiple pieces when needed.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.x
- PHP 8.1 – 8.5
- A Luma-based storefront theme (Luma, Blank or a theme derived from them)

## Installation

### Composer (recommended)

```bash
composer config repositories.sembricks-single-qty vcs https://github.com/SemBricks/magento2-single-qty
composer require sembricks/module-single-qty
bin/magento module:enable Sembricks_SingleQty
bin/magento setup:upgrade
bin/magento setup:di:compile            # production mode only
bin/magento setup:static-content:deploy # production mode only
bin/magento cache:flush
```

### Manual

Copy the repository contents to `app/code/Sembricks/SingleQty` and run the same `bin/magento` commands.

## Configuration

**Stores > Configuration > Catalog > Single Quantity > General > Enabled**

Enabled by default after installation. Can be set per website or store view. Flush the cache after changing it.

## How it works

| Where | What happens |
|---|---|
| Product page | The add-to-cart template is replaced by one with a hidden `qty=1` field. When the module is disabled for the store view, the regular Magento template (or your theme's override of it) is rendered instead. |
| Adding to cart | A plugin on `Quote::addProduct()` forces the requested quantity to 1, and brings an existing line back to 1 when the same product is added again. |
| Cart page | A plugin on `Cart::updateItems()` keeps every line at 1. The quantity input and the "Update Shopping Cart" button are hidden; a plain "1" is shown. |
| Minicart | A plugin on `Sidebar::updateQuoteItem()` keeps the line at 1; the quantity field is hidden. |
| Styling | All CSS is scoped to the `sembricks-single-qty` body class, which is only added while the module is enabled. |

The plugins are registered for the `frontend` area only.

## Known limitations

- **Hyvä themes** are not supported yet (the storefront changes are built for Luma-based themes). The server-side "always 1" logic does work.
- **Headless / PWA storefronts** that add products through GraphQL or REST are not covered, since those requests do not run in the `frontend` area.
- **Grouped products** are left alone, because their request contains a separate quantity per child product.
- While enabled, the module's own add-to-cart template is used on the product page. If your theme overrides `Magento_Catalog::product/view/addtocart.phtml`, that override is only used while the module is disabled.

## Uninstall

```bash
bin/magento module:disable Sembricks_SingleQty
composer remove sembricks/module-single-qty   # or delete app/code/Sembricks/SingleQty
bin/magento setup:upgrade
bin/magento cache:flush
```

The module adds no database tables or product attributes; only its configuration value remains in `core_config_data` (`sembricks_singleqty/general/enabled`).

## Support

Found a bug or have a question? Open an [issue](https://github.com/SemBricks/magento2-single-qty/issues).

## License

[MIT](LICENSE) © [SemBricks](https://sembricks.com)
