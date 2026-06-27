<?php

declare(strict_types=1);

final class CatalogGenerator
{
    public function __construct(
        private readonly EtsyClient $etsy
    ) {
    }

    /**
     * Generates the complete catalog.
     */
    public function generate(): array
    {
        $sections = $this->etsy->getSections();
        $listings = $this->etsy->getListings();

        $categories = $this->buildCategories($sections);
        $sectionMap = $this->buildSectionMap($categories);

        $products = [];

        foreach ($listings as $listing) {
            $products[] = $this->buildProduct(
                $listing,
                $sectionMap
            );
        }

        return [

            'generated_at' => (new DateTimeImmutable())
                ->format(DATE_ATOM),

            'shop_id' => $this->etsy->getShopId(),

            'categories' => $categories,

            'products' => $products

        ];
    }

    /**
     * Converts Etsy sections into catalog categories.
     */
    private function buildCategories(array $sections): array
    {
        $categories = [];

        foreach ($sections as $section) {

            $categories[] = [

                'id' => (int) $section['shop_section_id'],

                'name' => $section['title']

            ];
        }

        return $categories;
    }

    /**
     * Creates a lookup table for category names.
     */
    private function buildSectionMap(array $categories): array
    {
        $map = [];

        foreach ($categories as $category) {
            $map[$category['id']] = $category['name'];
        }

        return $map;
    }

    /**
     * Converts an Etsy listing into a catalog product.
     */
    private function buildProduct(
        array $listing,
        array $sectionMap
    ): array {

        $sectionId = isset($listing['shop_section_id'])
            ? (int) $listing['shop_section_id']
            : null;

        $images = $this->etsy->getListingImages(
            (int) $listing['listing_id']
        );

        $image = $images[0] ?? [];

        $price = null;
        $currency = null;

        if (isset($listing['price'])) {

            $price =
                $listing['price']['amount']
                /
                $listing['price']['divisor'];

            $currency =
                $listing['price']['currency_code'];
        }

        return [

            'id' => (int) $listing['listing_id'],

            'title' => $listing['title'],

            'description' =>
                $listing['description'] ?? '',

            'price' => $price,

            'currency' => $currency,

            'image' =>
                $image['url_570xN']
                ?? $image['url_fullxfull']
                ?? null,

            'url' => $listing['url'],

            'section_id' => $sectionId,

            'category' => $sectionId !== null
                ? ($sectionMap[$sectionId] ?? 'Uncategorized')
                : 'Uncategorized'

        ];
    }
}
