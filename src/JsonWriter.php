<?php

declare(strict_types=1);

final class JsonWriter
{
    /**
     * Writes the generated catalog to disk.
     *
     * @throws RuntimeException
     */
    public static function save(
        array $catalog,
        string $path
    ): void {

        $directory = dirname($path);

        if (!is_dir($directory)) {

            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {

                throw new RuntimeException(
                    sprintf(
                        'Unable to create output directory: %s',
                        $directory
                    )
                );
            }
        }

        $json = json_encode(
            $catalog,
            JSON_PRETTY_PRINT
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
        );

        if ($json === false) {

            throw new RuntimeException(
                'Failed to encode catalog as JSON.'
            );
        }

        if (file_put_contents($path, $json) === false) {

            throw new RuntimeException(
                sprintf(
                    'Unable to write file: %s',
                    $path
                )
            );
        }
    }
}
