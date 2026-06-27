<?php

declare(strict_types=1);

final class EtsyClient
{
    private const BASE_URL = 'https://openapi.etsy.com/v3/application';

    private const PAGE_SIZE = 100;

    public function __construct(
        private readonly array $config
    ) {
    }

    public function getShopId(): int
    {
        return (int) $this->config['etsy']['shop_id'];
    }

    /**
     * Returns all active listings.
     */
    public function getListings(): array
    {
        $offset = 0;
        $listings = [];

        do {

            $response = $this->request(
                sprintf(
                    '%s/shops/%d/listings/active?limit=%d&offset=%d',
                    self::BASE_URL,
                    $this->getShopId(),
                    self::PAGE_SIZE,
                    $offset
                )
            );

            $results = $response['results'] ?? [];

            $listings = array_merge(
                $listings,
                $results
            );

            $offset += self::PAGE_SIZE;

        } while (count($results) === self::PAGE_SIZE);

        return $listings;
    }

    /**
     * Returns all shop sections.
     */
    public function getSections(): array
    {
        return $this->get(
            sprintf(
                '%s/shops/%d/sections',
                self::BASE_URL,
                $this->getShopId()
            )
        );
    }

    /**
     * Returns all images for a listing.
     */
    public function getListingImages(int $listingId): array
    {
        return $this->get(
            sprintf(
                '%s/listings/%d/images',
                self::BASE_URL,
                $listingId
            )
        );
    }

    /**
     * Executes a GET request and returns the "results" collection.
     */
    private function get(string $url): array
    {
        $response = $this->request($url);

        return $response['results'] ?? [];
    }

    /**
     * Executes an HTTP request.
     */
    private function request(string $url): array
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'x-api-key: ' . $this->config['etsy']['api_key'],
            ],
        ]);

        $response = curl_exec($curl);

        if ($response === false) {

            $message = curl_error($curl);

            curl_close($curl);

            throw new RuntimeException(
                sprintf('Request failed: %s', $message)
            );
        }

        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($statusCode >= 400) {
            throw new RuntimeException(
                sprintf('Etsy API returned HTTP %d.', $statusCode)
            );
        }

        $json = json_decode($response, true);

        if (!is_array($json)) {
            throw new RuntimeException(
                'Invalid JSON returned from Etsy API.'
            );
        }

        if (isset($json['error'])) {
            throw new RuntimeException($json['error']);
        }

        return $json;
    }
}