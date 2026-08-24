# SKU Route

Conlabz_SkuRoute is a Magento 1 module. It gives access to products by SKU. You do not need a URL key or a URL rewrite record.

The module has two functions:

1. A product page URL that contains the SKU.
2. An image endpoint that finds the product image by SKU.

## Installation

Use modman or Composer (recommended):

```bash
modman clone <repository-url>
```

```bash
composer require conlabz/magex_skuroute
```

Then clear the Magento cache.

The module does not change the database. There are no install scripts.

## Product page by SKU

Open a URL in one of these forms:

```
http://example.com/sku/<sku>
http://example.com/<store-code>/sku/<sku>
```

The module does these steps:

1. The config rewrite in `app/code/community/Conlabz/SkuRoute/etc/config.xml` matches the path. It changes the path to `catalog/product/view/sku/<sku>`.
2. The observer `Conlabz_SkuRoute_Model_Observer::addProductIdFromSku` reads the `sku` parameter. It finds the product ID and writes the ID into the request.
3. The standard Magento product controller shows the page.
4. The observer `Conlabz_SkuRoute_Model_Observer::addCanonicalUrl` adds a canonical link to the standard product URL. It does this only if the Magento SEO setting for the canonical tag is off. This prevents duplicate content.

If the SKU is unknown, Magento shows the 404 page.

## Product image by SKU

Request the image with this URL:

```
http://example.com/skuroute/image/product?sku=<sku>&size=<size>
```

Parameters:

| Parameter | Function | Default |
| --------- | -------- | ------- |
| `sku` | The SKU of the product. | none |
| `size` | The image size. Give one number for a square image, or `WxH` for a rectangle. | `200` |

The controller `Conlabz_SkuRoute_ImageController` resizes the image. Then it sends the image data with the content type, the content length, and cache headers.

If the SKU is empty or unknown, the controller shows the 404 page.

## Configuration

The module has no admin panel form. Set the configuration path in the database or in a local XML file.

| Path | Function | Default |
| ---- | -------- | ------- |
| `catalog/skuroute/allowed_sizes` | A list of permitted image sizes. The controller changes each requested size to the nearest permitted size. This keeps the number of files in the media cache small. An empty value permits all sizes. | `100,200,300,400,600,800,1000` |

