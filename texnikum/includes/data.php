<?php
// Saytdagi barcha ma'lumotlar. Yangi yo'nalish yoki yangilik qo'shish uchun shu faylni o'zgartiring.

$sayt_nomi = 'Toshkent Axborot Texnologiyalari Texnikumi';

// havola (id) => menyudagi nomi
$menyu = [
    'bosh'          => 'Bosh sahifa',
    'biz-haqimizda' => 'Biz haqimizda',
    'yonalishlar'   => "Yo'nalishlar",
    'yangiliklar'   => 'Yangiliklar',
    'qabul'         => 'Qabul',
    'aloqa'         => 'Aloqa',
    'yangi_menyu'   => 'yangi_menyu',
    'lululi'        => 'lululu',
];

// [son, belgi, nomi]
$raqamlar = [
    [1500, '+', 'Talabalar'],
    [80,   '+', "O'qituvchilar"],
    [15,   '',  'Laboratoriya'],
    [95,   '%', 'Ishga joylashish'],
];

// [belgi, nomi, tavsif, o'qish yili]
$yonalishlar = [
    ['💻', 'Dasturlash', 'Web va mobil ilovalar yaratish: HTML, CSS, JavaScript, Python.', 3],
    ['🌐', 'Kompyuter tarmoqlari', 'Tarmoqlarni sozlash, serverlar va axborot xavfsizligi.', 3],
    ['🎨', 'Grafik dizayn', 'Photoshop, Illustrator, logotip va veb-dizayn asoslari.', 2],
    ['⚡', 'Elektronika', 'Elektron sxemalar, mikrokontrollerlar va avtomatika.', 3],
    ['📊', 'Buxgalteriya (IT)', '1C dasturi, Excel va elektron hisob-kitob asoslari.', 2],
    ['🔧', 'Kompyuter ustasi', "Kompyuter va telefonlarni ta'mirlash, yig'ish va sozlash.", 2],
];

$galereya = ['🏫', '💻', '🔬', '🏆', '📚', '🎓'];

// [belgi, sana, sarlavha, matn]
$yangiliklar = [
    ['🏆', '12-noyabr, 2026', "Dasturlash olimpiadasida 1-o'rin", "Talabalarimiz respublika olimpiadasida g'olib bo'lishdi."],
    ['🖥️', '5-noyabr, 2026', 'Yangi kompyuter xonasi ochildi', "30 ta zamonaviy kompyuterli yangi laboratoriya ishga tushdi."],
    ['🤝', '28-oktabr, 2026', 'IT kompaniyalar bilan hamkorlik', "Bitiruvchilar uchun amaliyot va ish o'rinlari taklif etildi."],
];

// [fikr, muallif]
$fikrlar = [
    ["Bu yerda o'rgangan bilimlarim tufayli birinchi kursdayoq ishlay boshladim.", 'Jasur, Dasturlash'],
    ["O'qituvchilar juda yaxshi, laboratoriyalar esa zamonaviy.", 'Madina, Grafik dizayn'],
    ["Tarmoqlar bo'yicha amaliy mashg'ulotlar menga juda ko'p narsa berdi.", 'Bekzod, Tarmoqlar'],
];

$qadamlar = [
    'Pasport va attestat nusxasini tayyorlang.',
    "3x4 o'lchamdagi 6 ta rasm oling.",
    "Texnikumga kelib arizani to'ldiring.",
    "Imtihondan o'ting va talaba bo'ling!",
];

// savol => javob
$savollar = [
    'Qabul qachon boshlanadi?' => 'Hujjat qabuli 20-iyundan 20-avgustgacha davom etadi.',
    "O'qish pullikmi?"         => "Davlat granti va to'lov-kontrakt asosida o'qish mumkin.",
    'Yotoqxona bormi?'         => 'Ha, boshqa shahardan kelgan talabalar uchun yotoqxona mavjud.',
];
