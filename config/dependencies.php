<?php

use CursoMVC\Services\TelegramErrorFormatter;
use DI\ContainerBuilder;
use League\Plates\Engine;
use Monolog\ErrorHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\TelegramBotHandler;
use Monolog\Level;
use Monolog\Logger;
use Monolog\Processor\WebProcessor;
use Psr\Log\LoggerInterface;

$builder = new ContainerBuilder();
$builder->addDefinitions([
    PDO::class => function (): PDO {
        return new PDO(
            sprintf('mysql:host=%s;dbname=%s', getenv('DB_HOST') ?: 'localhost', getenv('DB_NAME') ?: 'alura_plays'),
            getenv('DB_USER') ?: 'root',
            getenv('DB_PASSWORD') ?: ''
        );
    },
    Engine::class => function () {
        $templatePath = __DIR__ . '/../views';
        return new Engine($templatePath);
    },
    LoggerInterface::class => function () {
        $logger = new Logger('LoggerService');

        $logger->pushHandler(new StreamHandler(__DIR__ . '/../src/Logs/debug.log', Level::Debug));

        // alertas no Telegram só quando o token e o chat estiverem configurados
        $apiKey = getenv('TELEGRAM_BOT_TOKEN');
        $chatId = getenv('TELEGRAM_CHAT_ID');

        if ($apiKey && $chatId) {
            $handler = new TelegramBotHandler($apiKey, $chatId, Level::Warning);
            $handler->setFormatter(new TelegramErrorFormatter());
            $handler->setParseMode('HTML');

            $logger->pushHandler($handler);
        }

        $logger->pushProcessor(new WebProcessor());

        ErrorHandler::register($logger);

        return $logger;
    },
]);

$container = $builder->build();

$container->get(LoggerInterface::class);

return $container;
