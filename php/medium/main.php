<?php

use Yini\Exception\FileReadException;
use Yini\Exception\ParseException;
use Yini\Parser;

if (!extension_loaded('mbstring')) {
    fwrite(STDERR, 'The PHP mbstring extension is required. Run php --ini to check your PHP configuration.' . PHP_EOL);
    exit(1);
}

require __DIR__ . '/vendor/autoload.php';

$parser = new Parser();
$configFile = __DIR__ . '/settings.yini';

try {
    // The default mode is lenient.
    $result = $parser->load($configFile);
    $settings = $result->data->Settings;
    $network = $settings->Network;
    $capabilities = $settings->Capabilities;
    $database = $settings->{'DB Config'};

    echo 'Application Settings', PHP_EOL;
    echo '--------------------', PHP_EOL;
    echo 'Service ID: ', $settings->serviceId, PHP_EOL;
    echo 'Release: ', $settings->release, PHP_EOL;
    echo 'Debug mode: ', ($settings->debugMode ? 'true' : 'false'), PHP_EOL;

    echo PHP_EOL, 'Network', PHP_EOL;
    echo '-------', PHP_EOL;
    echo 'Bind address: ', $network->bindAddress, PHP_EOL;
    echo 'Bind port: ', $network->bindPort, PHP_EOL;
    echo 'Allowed origins:', PHP_EOL;
    foreach ($network->allowedOrigins as $origin) {
        echo '- ', $origin, PHP_EOL;
    }

    echo PHP_EOL, 'Capabilities', PHP_EOL;
    echo '------------', PHP_EOL;
    echo 'Search enabled: ', ($capabilities->enableSearch ? 'true' : 'false'), PHP_EOL;
    echo 'Pool units: ', $capabilities->pools->min_units, ' to ', $capabilities->pools->max_units, PHP_EOL;

    echo PHP_EOL, 'Database', PHP_EOL;
    echo '--------', PHP_EOL;
    echo 'Host: ', $database->host, PHP_EOL;
    echo 'SSL: ', ($database->ssl ? 'true' : 'false'), PHP_EOL;
    echo 'Username: ', $database->Security->username, PHP_EOL;

    echo PHP_EOL, 'Parsed settings as JSON:', PHP_EOL;
    echo json_encode($result->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), PHP_EOL;

    // Strict mode requires the /END marker in settings.yini.
    $parser->load($configFile, strict: true);
    echo PHP_EOL, 'Strict mode: loaded successfully', PHP_EOL;
} catch (FileReadException | ParseException | JsonException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
