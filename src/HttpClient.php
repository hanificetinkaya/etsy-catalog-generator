<?php

declare(strict_types=1);

class HttpClient
{
    public function get(string $url, array $headers = []): array
    {
        $curl = curl_init();

        $formattedHeaders = [];

        foreach ($headers as $key => $value) {
            $formattedHeaders[] = "{$key}: {$value}";
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => $formattedHeaders
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            throw new RuntimeException(curl_error($curl));
        }

        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($statusCode >= 400) {
            throw new RuntimeException(
                "HTTP request failed with status {$statusCode}."
            );
        }

        $json = json_decode($response, true);

        if (!is_array($json)) {
            throw new RuntimeException(
                "Invalid JSON response."
            );
        }

        return $json;
    }
}