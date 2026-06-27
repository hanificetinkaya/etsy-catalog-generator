# Etsy Catalog Generator

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php\&logoColor=white)
![Version](https://img.shields.io/badge/version-1.0.0-blue)
![Status](https://img.shields.io/badge/status-stable-success)
![Database](https://img.shields.io/badge/database-none-brightgreen)

Generate a static product catalog from your Etsy shop.

Perfect for Astro, Next.js, Nuxt, React, Vue, or any static website.

![Example Frontend](screenshots/example.png)

> **Disclaimer**
>
> This project is **not affiliated with, endorsed by, or sponsored by Etsy, Inc.**
>
> Etsy is a trademark of Etsy, Inc.

---

## Why?

Many Etsy integrations assume you have:

* WordPress
* WooCommerce
* Laravel
* A database
* An admin panel

Sometimes none of those are necessary.

If your website only needs to display Etsy products, generating a static JSON catalog is often the simplest solution.

This project aggregates multiple Etsy API endpoints and generates a local `products.json` file that can be consumed by any frontend.

The frontend never communicates with Etsy directly.

---

## Features

* Fetch active Etsy listings
* Fetch listing images
* Fetch shop categories (sections)
* Automatic pagination support
* Generate a clean JSON catalog
* No database required
* Framework independent
* Cron-job friendly
* Works with static websites

---

## Architecture

```text
             Etsy API
                 │
     ┌───────────┼───────────┐
     │           │           │
     ▼           ▼           ▼
 Listings    Sections     Images
     │           │           │
     └───────────┼───────────┘
                 ▼
      Etsy Catalog Generator
                 │
                 ▼
      output/products.json
                 │
                 ▼
 Astro / React / Vue / HTML
```

---

## Requirements

* PHP 8.2+
* cURL extension
* Etsy API Key
* Etsy Shop ID

---

## Installation

Clone the repository:

```bash
git clone https://github.com/hanificetinkaya/etsy-catalog-generator.git
```

Enter the project directory:

```bash
cd etsy-catalog-generator
```

Copy the example configuration:

```bash
cp config.example.php config.php
```

Open `config.php` and enter your Etsy credentials:

```php
return [

    'etsy' => [

        'api_key' => 'YOUR_KEYSTRING:YOUR_SHARED_SECRET',

        'shop_id' => 12345678,

    ],

    'output' => [

        'path' => __DIR__ . '/output/products.json',

    ],

];
```

---

## Generate the Catalog

Run:

```bash
php sync.php
```

The generated file will be created at:

```text
output/products.json
```

Example output:

```text
✔ Catalog generated successfully.

Products: 53
Categories: 6
Output: output/products.json
```

---

## JSON Structure

Example output:

```json
{
  "generated_at": "2026-06-26T15:30:21+00:00",

  "shop_id": 12345678,

  "categories": [
    {
      "id": 123,
      "name": "Cat Lovers"
    }
  ],

  "products": [
    {
      "id": 123456789,
      "title": "Custom Cat Mug",
      "description": "Personalized cat mug",
      "price": 19.99,
      "currency": "EUR",
      "image": "https://...",
      "url": "https://...",
      "section_id": 123,
      "category": "Cat Lovers"
    }
  ]
}
```

---

## Using the Catalog

```javascript
fetch('/output/products.json')
    .then(response => response.json())
    .then(catalog => {
        console.log(catalog.products);
    });
```

An example implementation is included in the `examples` directory.

---

## Automating Updates

Example cron job:

```cron
*/30 * * * * php /path/to/sync.php
```

The catalog will be regenerated every 30 minutes.

---

## Why PHP?

I'm primarily a .NET developer.

This project wasn't an exercise in choosing a programming language.

It was an exercise in choosing the simplest architecture.

A small PHP script that executes, generates a JSON file, and exits solved the problem with minimal infrastructure.

Sometimes the best solution isn't the most sophisticated one.

It's the one with the fewest moving parts.

---

## License

MIT
