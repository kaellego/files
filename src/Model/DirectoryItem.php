<?php
// src/Model/DirectoryItem.php

namespace App\Model;

class DirectoryItem
{
  public string $name;
  public string $link;
  public int $modifiedTimestamp;

  public function __construct(string $name, string $link, int $modifiedTimestamp)
  {
    $this->name = $name;
    $this->link = $link;
    $this->modifiedTimestamp = $modifiedTimestamp;
  }
}
