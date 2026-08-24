# Conlabz_SkuRoute: Magento 1 Extension für Produktzugriff per SKU

🇩🇪 [Deutsch](#deutsch) · 🇬🇧 [English](#english)

Conlabz_SkuRoute ist ein Magento 1 Modul, das den Zugriff auf Produkte und Produktbilder über die SKU ermöglicht, ganz ohne URL-Key oder URL-Rewrite-Eintrag.

![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg) ![Magento 1](https://img.shields.io/badge/Magento-1.x-orange.svg)

## Inhaltsverzeichnis

- [Deutsch](#deutsch)
  - [Funktion](#funktion)
  - [Installation](#installation)
  - [Produktseite per SKU](#produktseite-per-sku)
  - [Produktbild per SKU](#produktbild-per-sku)
  - [Konfiguration](#konfiguration)
- [English](#english)
  - [Function](#function)
  - [Installation (EN)](#installation-en)
  - [Product page by SKU](#product-page-by-sku)
  - [Product image by SKU](#product-image-by-sku)
  - [Configuration (EN)](#configuration-en)
- [Lizenz](#lizenz)

## Deutsch

### Funktion

Conlabz_SkuRoute ist ein Magento 1 Modul. Es ermöglicht den Zugriff auf Produkte über die SKU. Ein URL-Key oder ein URL-Rewrite-Eintrag ist dafür nicht nötig.

Das Modul hat zwei Funktionen:

1. Eine Produktseiten-URL, die die SKU enthält.
2. Einen Bild-Endpunkt, der das Produktbild anhand der SKU findet.

### Installation

Nutze modman oder Composer (empfohlen):

```bash
modman clone git@github.com:conlabz/magex_skuroute.git
```

```bash
composer require conlabz/magex_skuroute
```

Danach den Magento Cache leeren.

Das Modul verändert die Datenbank nicht. Es gibt keine Install-Skripte.

### Produktseite per SKU

Öffne eine URL in einer dieser Formen:

```
http://example.com/sku/<sku>
http://example.com/<store-code>/sku/<sku>
```

Das Modul macht dabei diese Schritte:

1. Das Config-Rewrite in `app/code/community/Conlabz/SkuRoute/etc/config.xml` matcht den Pfad. Es ändert den Pfad zu `catalog/product/view/sku/<sku>`.
2. Der Observer `Conlabz_SkuRoute_Model_Observer::addProductIdFromSku` liest den `sku`-Parameter. Er findet die Produkt-ID und schreibt die ID in den Request.
3. Der Standard Magento Produkt-Controller zeigt die Seite an.
4. Der Observer `Conlabz_SkuRoute_Model_Observer::addCanonicalUrl` fügt einen Canonical-Link zur Standard-Produkt-URL hinzu. Das passiert nur, wenn die Magento SEO Einstellung für den Canonical-Tag aus ist. Das verhindert Duplicate Content.

Ist die SKU unbekannt, zeigt Magento die 404-Seite.

### Produktbild per SKU

Frage das Bild mit dieser URL ab:

```
http://example.com/skuroute/image/product?sku=<sku>&size=<size>
```

Parameter:

| Parameter | Funktion | Standard |
| --------- | -------- | -------- |
| `sku` | Die SKU des Produkts. | keine |
| `size` | Die Bildgröße. Gib eine Zahl für ein quadratisches Bild an, oder `BxH` für ein Rechteck. | `200` |

Der Controller `Conlabz_SkuRoute_ImageController` skaliert das Bild. Danach sendet er die Bilddaten mit Content-Type, Content-Length und Cache-Headern.

Ist die SKU leer oder unbekannt, zeigt der Controller die 404-Seite.

### Konfiguration

Das Modul hat kein Admin-Panel-Formular. Setze den Konfigurationspfad in der Datenbank oder in einer lokalen XML-Datei.

| Pfad | Funktion | Standard |
| ---- | -------- | -------- |
| `catalog/skuroute/allowed_sizes` | Eine Liste erlaubter Bildgrößen. Der Controller rundet jede angefragte Größe auf die nächste erlaubte Größe. Das hält die Anzahl der Dateien im Media Cache klein. Ein leerer Wert erlaubt alle Größen. | `100,200,300,400,600,800,1000` |

## English

### Function

Conlabz_SkuRoute is a Magento 1 module. It gives access to products by SKU. You do not need a URL key or a URL rewrite record.

The module has two functions:

1. A product page URL that contains the SKU.
2. An image endpoint that finds the product image by SKU.

### Installation (EN)

Use modman or Composer (recommended):

```bash
modman clone git@github.com:conlabz/magex_skuroute.git
```

```bash
composer require conlabz/magex_skuroute
```

Then clear the Magento cache.

The module does not change the database. There are no install scripts.

### Product page by SKU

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

### Product image by SKU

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

### Configuration (EN)

The module has no admin panel form. Set the configuration path in the database or in a local XML file.

| Path | Function | Default |
| ---- | -------- | ------- |
| `catalog/skuroute/allowed_sizes` | A list of permitted image sizes. The controller changes each requested size to the nearest permitted size. This keeps the number of files in the media cache small. An empty value permits all sizes. | `100,200,300,400,600,800,1000` |

## Lizenz

Diese Extension steht unter der MIT-Lizenz. Details siehe [LICENSE](./LICENSE).
