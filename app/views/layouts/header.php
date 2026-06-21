<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina ?? 'SGP Escolar') ?> — SGP Escolar</title>
    <!-- CSS puro do sistema — sem frameworks externos -->
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (!empty($estilosExtras) && is_array($estilosExtras)): ?>
        <?php foreach ($estilosExtras as $arquivo): ?>
            <link rel="stylesheet" href="<?= htmlspecialchars($arquivo) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <link rel="shortcut icon" href="assets/img/logo_cemu-removebg-preview.png" type="image/x-icon">
</head>
<body>
