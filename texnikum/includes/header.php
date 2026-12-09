<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($sayt_nomi) ?> rasmiy veb-sayti">
    <title><?= e($sayt_nomi) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header id="header">
        <div class="container header-ichi">
            <a href="#bosh" class="logo">🎓 IT Texnikum</a>

            <nav id="menyu">
                <?php foreach ($menyu as $id => $nomi): ?>
                    <a href="#<?= e($id) ?>"><?= e($nomi) ?></a>
                <?php endforeach; ?>
            </nav>

            <div class="header-tugmalar">
                <button id="rejim-tugma" title="Rejimni almashtirish">🌙</button>
                <button id="burger" title="Menyu">☰</button>
            </div>
        </div>
    </header>
