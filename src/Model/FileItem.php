<?php
// src/Model/FileItem.php

namespace App\Model;

class FileItem
{
  public string $name;
  public string $url;
  public int $sizeBytes;
  public int $modifiedTimestamp;

  public function __construct(string $name, string $url, int $sizeBytes, int $modifiedTimestamp)
  {
    $this->name = $name;
    $this->url = $url;
    $this->sizeBytes = $sizeBytes;
    $this->modifiedTimestamp = $modifiedTimestamp;
  }

  public function getFormattedSize(): string
  {
    $bytes = $this->sizeBytes;
    if ($bytes >= 1073741824) {
      return number_format($bytes / 1073741824, 2) . ' GB';
    }
    if ($bytes >= 1048576) {
      return number_format($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
      return number_format($bytes / 1024, 2) . ' KB';
    }
    if ($bytes > 1) {
      return $bytes . ' bytes';
    }
    if ($bytes == 1) {
      return $bytes . ' byte';
    }
    return '0 bytes';
  }
}
