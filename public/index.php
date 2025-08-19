<?php
// public/index.php

use App\Controller\FileController;
use App\Service\FileLister;
use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;

require __DIR__ . '/../vendor/autoload.php';

// Cria o Container de Injeção de Dependência
$container = new Container();

// Adiciona as "receitas" de como criar nossos objetos ao container
$container->set(PhpRenderer::class, function () {
  return new PhpRenderer(__DIR__ . '/../templates');
});

// O FileLister agora é muito mais simples de ser criado
$container->set(FileLister::class, function () {
  return new FileLister();
});

// Cria a aplicação Slim a partir do container
AppFactory::setContainer($container);
$app = AppFactory::create();

// Define a rota principal.
$app->get('/[{path:.*}]', FileController::class . ':list');

// Adiciona um middleware para tratamento de erros
$app->addErrorMiddleware(true, true, true);

// Executa a aplicação
$app->run();
