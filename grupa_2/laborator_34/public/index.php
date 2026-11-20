<?php
require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Container\Container;
use Slim\Factory\AppFactory;
use Slim\Middleware\BodyParsingMiddleware;
use Slim\Middleware\MethodOverrideMiddleware;
use App\Middleware\StaticFilesMiddleware;
use App\Controllers\EquipmentReportController;
use App\Controllers\EquipmentReportEmailController;
use App\Services\EmailSenderInterface;
use App\Services\EquipmentReportGenerator;
use App\Services\EquipmentReportGeneratorInterface;
use App\Services\SmtpEmailSender;

Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

$container = new Container();
$container->bind(EquipmentReportGeneratorInterface::class, EquipmentReportGenerator::class);
$container->bind(EmailSenderInterface::class, SmtpEmailSender::class);
$container->bind(EquipmentReportController::class);
$container->bind(EquipmentReportEmailController::class);

$app = AppFactory::create(null, $container);
$app->addRoutingMiddleware();

// Middleware-ul pentru fișiere statice
$app->add(new StaticFilesMiddleware(__DIR__));

$app->add(new MethodOverrideMiddleware());
$app->add(new BodyParsingMiddleware());

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../app/routes.php';

$app->run();