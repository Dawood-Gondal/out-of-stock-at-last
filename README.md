# M2Commerce: Magento 2 Out of Stock At Last Module
This Magento 2 extension automatically moves Out of Stock products to the end of the Product Listing Page (PLP) without hiding them.
It ensures that customers see all available (in-stock) products first, improving the shopping experience and increasing conversions.

# Features
- Automatically pushes out-of-stock products to the bottom of category (PLP) listings.
- Fully compatible with Elasticsearch (Magento 2.4.x and above).
- Works with Multi-Source Inventory (MSI) and is_salable attribute.
- No frontend changes required — works directly through backend sorting logic.

## Configuration
- Stores > Configuration > M2Commerce > Out of Stock At Last.

# ScreenShots
![button.png](Screenshots/button.png)
![button.png](Screenshots/button1.png)

# Installation
You can download code from this repo under Magento® 2 following directory:
```app/code/M2Commerce/OutOfStockAtLast```

Enter following commands to enable the module:
```
php bin/magento module:enable M2Commerce_OutOfStockAtLast
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:flush
php bin/magento indexer:reindex
```
