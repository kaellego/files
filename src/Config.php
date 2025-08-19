<?php
// src/Config.php

namespace App;

class Config
{
  /**
   * ========================================================================
   * AQUI VOCÊ DEFINE O CAMINHO COMPLETO (ABSOLUTO) PARA A PASTA DE ARQUIVOS
   * ========================================================================
   *
   * DICA: Use sempre a barra normal (/) no caminho, mesmo no Windows.
   * --- EXEMPLOS ---
   * Windows: public const BASE_DIR = 'C:/Users/SeuUsuario/Downloads';
   * Linux:   public const BASE_DIR = '/var/www/html/downloads';
   */
  public const BASE_DIR = 'C:/caminho/para/sua/pasta/de/arquivos'; // <-- MUDE ESTA LINHA

  /**
   * Itens a serem ignorados na listagem.
   */
  public const HIDDEN_ITEMS = [
    '.',
    '..',
    '.htaccess',
    '.htpasswd',
    'index.php'
  ];
}
