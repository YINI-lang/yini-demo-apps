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

try {
    $result = $parser->load(__DIR__ . '/config.yini', strict: true);
} catch (FileReadException | ParseException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}

$app = $result->data->App;
$server = $app->Server;

echo 'Application', PHP_EOL;
echo '-----------', PHP_EOL;
echo 'Name: ', $app->name, PHP_EOL;
echo 'Version: ', $app->version, PHP_EOL;
echo 'Debug: ', ($app->debug ? 'true' : 'false'), PHP_EOL;
echo 'Features: ', implode(', ', $app->features), PHP_EOL;

echo PHP_EOL, 'Server', PHP_EOL;
echo '------', PHP_EOL;
echo 'Host: ', $server->host, PHP_EOL;
echo 'Port: ', $server->port, PHP_EOL;
echo 'Use TLS: ', ($server->useTLS ? 'true' : 'false'), PHP_EOL;
