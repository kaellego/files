<?php

/**
 * @var \App\Model\DirectoryItem[] $directories
 * @var \App\Model\FileItem[] $files
 * @var array $breadcrumbs
 * @var ?string $parentPathLink
 */
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listagem de Arquivos</title>
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      line-height: 1.6;
      color: #333;
      background-color: #f8f9fa;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    header {
      background-color: #f1f1f1;
      padding: 15px 20px;
      border-bottom: 1px solid #ddd;
      border-radius: 8px 8px 0 0;
    }

    h1 {
      margin: 0;
      font-size: 1.5em;
    }

    .breadcrumbs {
      font-size: 0.9em;
      color: #666;
      word-break: break-all;
    }

    .breadcrumbs a {
      color: #007bff;
      text-decoration: none;
    }

    .breadcrumbs a:hover {
      text-decoration: underline;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #f9f9f9;
      font-weight: 600;
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    td a {
      color: #007bff;
      text-decoration: none;
      font-weight: 500;
    }

    td a.file-link {
      color: #333;
    }

    td a:hover {
      text-decoration: underline;
      color: #0056b3;
    }

    .icon {
      display: inline-block;
      width: 20px;
      text-align: center;
      margin-right: 8px;
    }

    .size,
    .date {
      font-size: 0.9em;
      color: #555;
    }

    footer {
      text-align: center;
      padding: 15px;
      font-size: 0.8em;
      color: #888;
    }
  </style>
</head>

<body>

  <div class="container">
    <header>
      <h1>Listagem de Arquivos</h1>
      <div class="breadcrumbs">
        <?php foreach ($breadcrumbs as $index => $crumb): ?>
          <?php if ($index > 0) echo ' / '; ?>
          <a href="<?= htmlspecialchars($crumb['link']) ?>"><?= htmlspecialchars($crumb['name']) ?></a>
        <?php endforeach; ?>
      </div>
    </header>

    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th class="size">Tamanho</th>
          <th class="date">Modificado em</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($parentPathLink !== null): ?>
          <tr>
            <td><span class="icon">📁</span><a href="<?= htmlspecialchars($parentPathLink) ?>">.. (Voltar)</a></td>
            <td class="size">-</td>
            <td class="date">-</td>
          </tr>
        <?php endif; ?>

        <?php foreach ($directories as $dir): ?>
          <tr>
            <td><span class="icon">📁</span><a href="<?= htmlspecialchars($dir->link) ?>"><?= htmlspecialchars($dir->name) ?></a></td>
            <td class="size">-</td>
            <td class="date"><?= date('d/m/Y H:i', $dir->modifiedTimestamp) ?></td>
          </tr>
        <?php endforeach; ?>

        <?php foreach ($files as $file): ?>
          <tr>
            <td><span class="icon">📄</span><a class="file-link" href="<?= htmlspecialchars($file->url) ?>" download><?= htmlspecialchars($file->name) ?></a></td>
            <td class="size"><?= htmlspecialchars($file->getFormattedSize()) ?></td>
            <td class="date"><?= date('d/m/Y H:i', $file->modifiedTimestamp) ?></td>
          </tr>
        <?php endforeach; ?>

        <?php if (empty($directories) && empty($files)): ?>
          <tr>
            <td colspan="3" style="text-align:center; padding: 20px;">Este diretório está vazio.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <footer>
      <p>Servido com Slim Framework</p>
    </footer>
  </div>

</body>

</html>