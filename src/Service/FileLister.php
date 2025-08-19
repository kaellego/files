<?php
// src/Service/FileLister.php

namespace App\Service;

use App\Config;
use App\Model\DirectoryItem;
use App\Model\FileItem;
use InvalidArgumentException;
use RuntimeException;

class FileLister
{
  private string $baseDir;
  private array $hiddenItems;

  // O construtor agora é mais simples, sem dependência da URL
  public function __construct()
  {
    $configuredPath = Config::BASE_DIR;
    $this->baseDir = realpath($configuredPath);

    if ($this->baseDir === false) {
      throw new RuntimeException("Diretório base inválido ou inacessível: " . htmlspecialchars($configuredPath));
    }
    $this->hiddenItems = Config::HIDDEN_ITEMS;
  }

  // A URL base agora é um parâmetro aqui
  public function getList(string $relativePath, string $baseUrl): array
  {
    $currentPath = $this->validateAndGetRealPath($relativePath);
    $items = @scandir($currentPath);
    if ($items === false) {
      throw new RuntimeException("Não foi possível ler o diretório: " . htmlspecialchars($relativePath));
    }

    $directories = [];
    $files = [];

    foreach ($items as $item) {
      if (in_array($item, $this->hiddenItems)) continue;
      $itemDiskPath = $currentPath . DIRECTORY_SEPARATOR . $item;
      $itemUrlPath = $relativePath ? $relativePath . '/' . $item : $item;

      if (is_dir($itemDiskPath)) {
        // Monta o link do diretório com a URL base
        $directories[] = new DirectoryItem($item, $baseUrl . '/' . $itemUrlPath, filemtime($itemDiskPath));
      } else {
        // Monta a URL do arquivo com a URL base
        $files[] = new FileItem($item, $baseUrl . '/' . rawurlencode($itemUrlPath), filesize($itemDiskPath), filemtime($itemDiskPath));
      }
    }

    sort($directories);
    sort($files);

    $parentPath = $this->getParentPath($relativePath);

    return [
      'directories' => $directories,
      'files' => $files,
      'breadcrumbs' => $this->generateBreadcrumbs($relativePath, $baseUrl),
      'parentPathLink' => $parentPath !== null ? ($baseUrl . '/' . $parentPath) : null,
    ];
  }

  private function validateAndGetRealPath(string $relativePath): string
  {
    $currentPath = realpath($this->baseDir . DIRECTORY_SEPARATOR . $relativePath);
    if ($currentPath === false || strpos($currentPath, $this->baseDir) !== 0) {
      throw new InvalidArgumentException('Acesso a diretório não autorizado.');
    }
    return $currentPath;
  }

  // O breadcrumb também precisa da URL base
  private function generateBreadcrumbs(string $relativePath, string $baseUrl): array
  {
    $breadcrumbs = [['name' => 'Início', 'link' => $baseUrl]];
    $parts = array_filter(explode('/', $relativePath));
    $currentCrumbPath = '';
    foreach ($parts as $part) {
      $currentCrumbPath .= $part . '/';
      $breadcrumbs[] = ['name' => $part, 'link' => $baseUrl . '/' . rtrim($currentCrumbPath, '/')];
    }
    return $breadcrumbs;
  }

  private function getParentPath(string $relativePath): ?string
  {
    if (!empty($relativePath)) {
      $parentPath = dirname($relativePath);
      return ($parentPath === '.' || $parentPath === '') ? '' : $parentPath;
    }
    return null;
  }
}
