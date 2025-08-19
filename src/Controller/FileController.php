<?php
// src/Controller/FileController.php

namespace App\Controller;

use App\Service\FileLister;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\PhpRenderer;
use Exception;

class FileController
{
  private FileLister $fileLister;
  private PhpRenderer $view;

  // O construtor não precisa mais se preocupar com a URL base
  public function __construct(FileLister $fileLister, PhpRenderer $view)
  {
    $this->fileLister = $fileLister;
    $this->view = $view;
  }

  public function list(Request $request, Response $response, array $args): Response
  {
    try {
      $relativePath = $args['path'] ?? '';

      // Aqui pegamos a URL base a partir da requisição
      $uri = $request->getUri();
      $baseUrl = $uri->getScheme() . '://' . $uri->getAuthority();

      // E passamos como argumento para o serviço
      $data = $this->fileLister->getList($relativePath, $baseUrl);

      return $this->view->render($response, 'file_list.php', $data);
    } catch (Exception $e) {
      $response->getBody()->write("<h1>Erro</h1><p>Ocorreu um problema: " . htmlspecialchars($e->getMessage()) . "</p>");
      return $response->withStatus(500);
    }
  }
}
