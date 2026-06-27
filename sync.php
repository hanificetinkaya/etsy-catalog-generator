<?php

declare(strict_types=1);

require_once __DIR__ . '/src/EtsyClient.php';
require_once __DIR__ . '/src/CatalogGenerator.php';
require_once __DIR__ . '/src/JsonWriter.php';

$configFile = __DIR__ . '/config.php';

if (!file_exists($configFile)) {
    throw new RuntimeException(
        'config.php not found. Copy config.example.php to config.php first.'
    );
}

$config = require $configFile;

try {

    $generator = new CatalogGenerator(
        new EtsyClient($config)
    );

    $catalog = $generator->generate();

    JsonWriter::save(
        $catalog,
        $config['output']['path']
    );

    $message = sprintf(
        "✔ Catalog generated successfully.\n\nProducts: %d\nCategories: %d\nOutput: %s\n",
        count($catalog['products']),
        count($catalog['categories']),
        $config['output']['path']
    );

    if (PHP_SAPI === 'cli') {

        echo $message;

    } else {

        echo '<pre>';
        echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        echo '</pre>';

    }

} catch (Throwable $exception) {

    if (PHP_SAPI === 'cli') {

        fwrite(
            STDERR,
            sprintf(
                "✖ %s\n",
                $exception->getMessage()
            )
        );

    } else {

        http_response_code(500);

        echo '<pre>';
        echo htmlspecialchars(
            $exception->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        );
        echo '</pre>';

    }

    exit(1);
}
