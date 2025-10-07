<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="<?= $this->description ?>">
        <title><?= $this->title ?></title>
        <?php if ($this->css !== ''): ?>
            <link rel="stylesheet" href="/css/<?= $this->css ?>">
        <?php endif; ?>
    </head>
    <body>
        <?= $this->contents ?>
        <?php if ($this->js !== ''): ?>
            <script src="/js/<?= $this->js ?>"></script>
        <?php endif; ?>
    </body>
</html>
