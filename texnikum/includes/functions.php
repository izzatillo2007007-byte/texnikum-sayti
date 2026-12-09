<?php

// Matnni sahifaga xavfsiz chiqarish (XSS dan himoya)
function e($matn): string
{
    return htmlspecialchars((string) $matn, ENT_QUOTES, 'UTF-8');
}

// Aloqa formasini tekshiradi va xabarni faylga saqlaydi.
// Qaytaradi: [qiymatlar, xato maydonlar, natija matni]
function aloqa_formasi(): array
{
    $qiymat = ['ism' => '', 'telefon' => '', 'xabar' => ''];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        // Muvaffaqiyatli yuborilgandan keyingi xabar
        $natija = $_SESSION['natija'] ?? '';
        unset($_SESSION['natija']);
        return [$qiymat, [], $natija];
    }

    foreach ($qiymat as $nom => $bosh) {
        $kelgan = $_POST[$nom] ?? '';
        $qiymat[$nom] = is_string($kelgan) ? trim($kelgan) : '';
    }

    $xatolar = [];
    if (!preg_match('/^.{2,50}$/u', $qiymat['ism']))         { $xatolar[] = 'ism'; }
    if (!preg_match('/^\+998\d{9}$/', $qiymat['telefon']))   { $xatolar[] = 'telefon'; }
    if (!preg_match('/^.{5,1000}$/su', $qiymat['xabar']))    { $xatolar[] = 'xabar'; }

    if ($xatolar) {
        return [$qiymat, $xatolar, "❌ Iltimos, maydonlarni to'g'ri to'ldiring!"];
    }

    // Birinchi qator <?php exit; — faylni brauzerdan ochib o'qib bo'lmaydi
    $fayl = __DIR__ . '/../data/xabarlar.php';
    if (!is_dir(dirname($fayl))) { mkdir(dirname($fayl), 0755, true); }
    if (!is_file($fayl))         { file_put_contents($fayl, "<?php exit; ?>\n", LOCK_EX); }

    $qator = json_encode(
        ['vaqt' => date('Y-m-d H:i:s')] + $qiymat,
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
    );

    if (file_put_contents($fayl, $qator . "\n", FILE_APPEND | LOCK_EX) === false) {
        return [$qiymat, [], "❌ Xabarni saqlab bo'lmadi. Keyinroq urinib ko'ring."];
    }

    // Sahifa yangilansa xabar qayta yuborilmasligi uchun yo'naltiramiz
    $_SESSION['natija'] = "✅ Rahmat, {$qiymat['ism']}! Xabaringiz yuborildi.";
    header('Location: index.php#aloqa', true, 303);
    exit;
}
