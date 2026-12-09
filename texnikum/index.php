<?php
date_default_timezone_set('Asia/Tashkent');
session_start();

require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/functions.php';

[$qiymat, $xatolar, $natija] = aloqa_formasi();

require __DIR__ . '/includes/header.php';
?>

    <!-- ========== BOSH BANNER ========== -->
    <section id="bosh" class="banner">
        <div class="container">
            <h2>Kelajak kasbini <span id="yozuv"></span></h2>
            <p>Zamonaviy bilim, amaliy ko'nikma va kafolatlangan ish o'rni.</p>
            <a href="#qabul" class="tugma">Qabulga yozilish</a>
            <a href="#yonalishlar" class="tugma tugma-oq">Yo'nalishlar</a>
        </div>
    </section>

    <!-- ========== BIZ HAQIMIZDA ========== -->
    <section id="biz-haqimizda" class="bolim">
        <div class="container">
            <h2 class="sarlavha">Biz haqimizda</h2>
            <p class="matn">
                <?= e($sayt_nomi) ?> 2005-yilda tashkil etilgan.
                Bizda yosh mutaxassislar zamonaviy laboratoriyalarda tajribali
                o'qituvchilar rahbarligida kasb o'rganadi.
            </p>

            <div class="qatorlar">
                <?php foreach ($raqamlar as [$son, $belgi, $nomi]): ?>
                    <div class="raqam-karta yashirin">
                        <h3><span class="sanagich" data-son="<?= e($son) ?>">0</span><?= e($belgi) ?></h3>
                        <p><?= e($nomi) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ========== YO'NALISHLAR ========== -->
    <section id="yonalishlar" class="bolim kulrang">
        <div class="container">
            <h2 class="sarlavha">Ta'lim yo'nalishlari</h2>

            <div class="filtr">
                <button class="filtr-tugma faol" data-filtr="hammasi">Hammasi</button>
                <button class="filtr-tugma" data-filtr="3">3 yillik</button>
                <button class="filtr-tugma" data-filtr="2">2 yillik</button>
            </div>

            <div class="qatorlar" id="yonalish-royxati">
                <?php foreach ($yonalishlar as [$belgi, $nomi, $tavsif, $yil]): ?>
                    <div class="karta yashirin" data-yil="<?= e($yil) ?>">
                        <div class="belgi"><?= e($belgi) ?></div>
                        <h3><?= e($nomi) ?></h3>
                        <p><?= e($tavsif) ?></p>
                        <span>O'qish muddati: <?= e($yil) ?> yil</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ========== GALEREYA ========== -->
    <section id="galereya" class="bolim kulrang">
        <div class="container">
            <h2 class="sarlavha">Galereya</h2>
            <div class="galereya">
                <?php foreach ($galereya as $rasm): ?>
                    <div class="galereya-element yashirin"><?= e($rasm) ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ========== YANGILIKLAR ========== -->
    <section id="yangiliklar" class="bolim">
        <div class="container">
            <h2 class="sarlavha">So'nggi yangiliklar</h2>
            <div class="qatorlar">
                <?php foreach ($yangiliklar as [$belgi, $sana, $sarlavha, $matn]): ?>
                    <article class="yangilik yashirin">
                        <div class="yangilik-rasm"><?= e($belgi) ?></div>
                        <div class="yangilik-matn">
                            <small><?= e($sana) ?></small>
                            <h3><?= e($sarlavha) ?></h3>
                            <p><?= e($matn) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ========== FIKRLAR (slayder) ========== -->
    <section class="bolim kulrang">
        <div class="container">
            <h2 class="sarlavha">Talabalar fikri</h2>
            <div class="slayder">
                <?php foreach ($fikrlar as $i => [$fikr, $muallif]): ?>
                    <div class="fikr<?= $i === 0 ? ' faol-fikr' : '' ?>">
                        <p>“<?= e($fikr) ?>”</p>
                        <b>— <?= e($muallif) ?></b>
                    </div>
                <?php endforeach; ?>
                <div class="slayder-tugmalar">
                    <button id="oldingi">❮</button>
                    <button id="keyingi">❯</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== QABUL ========== -->
    <section id="qabul" class="bolim">
        <div class="container">
            <h2 class="sarlavha">Qabul 2026-2027</h2>
            <p class="matn">Hujjat topshirish uchun quyidagi qadamlarni bajaring:</p>
            <ol class="qadamlar">
                <?php foreach ($qadamlar as $qadam): ?>
                    <li><?= e($qadam) ?></li>
                <?php endforeach; ?>
            </ol>

            <h3 class="kichik-sarlavha">Ko'p beriladigan savollar</h3>
            <div class="savollar">
                <?php foreach ($savollar as $savol => $javob): ?>
                    <div class="savol">
                        <button class="savol-tugma"><?= e($savol) ?> <span>+</span></button>
                        <div class="javob"><p><?= e($javob) ?></p></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ========== YANGI MENYU ========== -->
    <section id="yangi_menyu" class="bolim">
        <div class="container">
            <h2 class="sarlavha">Yangi menyu</h2>
            <p class="matn">Bu yerga o'zingiz xohlagan matnni yozing.</p>

            <div style="text-align:center;">
                <a href="#qabul" class="tugma">Qabulga o'tish</a>
                <a href="#aloqa" class="tugma tugma-oq-qora">Aloqa</a>
                <button id="tugma1" class="tugma">Bosing</button>
            </div>

            <p id="natija1" class="matn" style="margin-top:20px;"></p>
        </div>
    </section>

    <!-- ========== LULULU ========== -->
    <section id="lululi" class="bolim kulrang">
        <div class="container">
            <h2 class="sarlavha">Lululu</h2>
            <p class="matn">Bu yerga ham matn yozing.</p>

            <div style="text-align:center;">
                <button id="tugma3" class="tugma">Yangi tugma</button>
                <button id="tugma2" class="tugma">Rangni o'zgartirish</button>
                <a href="https://t.me/" target="_blank" rel="noopener" class="tugma">Telegram</a>
            </div>

            <p id="natija2" class="matn" style="margin-top:20px;"></p>
        </div>
    </section>

    <!-- ========== ALOQA ========== -->
    <section id="aloqa" class="bolim kulrang">
        <div class="container">
            <h2 class="sarlavha">Biz bilan bog'laning</h2>
            <div class="aloqa-ichi">
                <div class="aloqa-quti">
                    <p>📍 Toshkent shahri, Chilonzor tumani</p>
                    <p>📞 +998 71 123 45 67</p>
                    <p>✉️ info@ittexnikum.uz</p>
                    <p>🕘 Dushanba - Shanba, 09:00 - 17:00</p>
                </div>

                <!-- JavaScript brauzerda, PHP serverda tekshiradi -->
                <form id="aloqa-forma" class="aloqa-quti" method="post" action="index.php#aloqa" novalidate>
                    <input type="text" id="ism" name="ism" placeholder="Ismingiz"
                           value="<?= e($qiymat['ism']) ?>"
                           class="<?= in_array('ism', $xatolar) ? 'xato' : '' ?>">
                    <input type="tel" id="telefon" name="telefon" placeholder="Telefon: +998901234567"
                           value="<?= e($qiymat['telefon']) ?>"
                           class="<?= in_array('telefon', $xatolar) ? 'xato' : '' ?>">
                    <textarea id="xabar" name="xabar" rows="4" placeholder="Xabaringiz"
                              class="<?= in_array('xabar', $xatolar) ? 'xato' : '' ?>"><?= e($qiymat['xabar']) ?></textarea>
                    <p id="forma-natija" class="<?= str_starts_with($natija, '✅') ? 'yaxshi' : 'yomon' ?>"><?= e($natija) ?></p>
                    <button type="submit" class="tugma">Yuborish</button>
                </form>
            </div>
        </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
