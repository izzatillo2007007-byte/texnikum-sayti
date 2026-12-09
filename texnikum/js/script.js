/* =====================================================
   JAVASCRIPT - saytni "jonlantiradi"
   Har bir qism alohida funksiya sifatida yozilgan.
   ===================================================== */

/* ---------- 1. TELEFON MENYUSI ---------- */
const burger = document.getElementById("burger");
const menyu = document.getElementById("menyu");

burger.addEventListener("click", function () {
    menyu.classList.toggle("ochiq");        // menyuni ochadi/yopadi
});
// Havolaga bosilsa menyu yopiladi
menyu.querySelectorAll("a").forEach(function (a) {
    a.addEventListener("click", function () { menyu.classList.remove("ochiq"); });
});

/* ---------- 2. TUNGI / KUNDUZGI REJIM ---------- */
const rejimTugma = document.getElementById("rejim-tugma");

// Oldin tanlangan rejim brauzerda (localStorage) saqlanadi
if (localStorage.getItem("rejim") === "tungi") {
    document.body.classList.add("tungi");
    rejimTugma.textContent = "☀️";
}

rejimTugma.addEventListener("click", function () {
    document.body.classList.toggle("tungi");
    const tungimi = document.body.classList.contains("tungi");
    rejimTugma.textContent = tungimi ? "☀️" : "🌙";
    localStorage.setItem("rejim", tungimi ? "tungi" : "kunduzgi");
});

/* ---------- 3. BANNERDA YOZILADIGAN MATN ---------- */
const sozlar = ["bugun o'rganing!", "bizdan boshlang!", "IT dan boshlang!"];
const yozuv = document.getElementById("yozuv");
let soz = 0, harf = 0, ochirish = false;

function yozish() {
    const hozirgi = sozlar[soz];
    if (!ochirish) {
        harf++;
        if (harf === hozirgi.length) { ochirish = true; setTimeout(yozish, 1500); return; }
    } else {
        harf--;
        if (harf === 0) { ochirish = false; soz = (soz + 1) % sozlar.length; }
    }
    yozuv.textContent = hozirgi.substring(0, harf);
    setTimeout(yozish, ochirish ? 50 : 100);
}
yozish();

/* ---------- 4. SKROLL: header soyasi, tepaga tugmasi, aktiv havola ---------- */
const header = document.getElementById("header");
const tepaga = document.getElementById("tepaga");
const bolimlar = document.querySelectorAll("section[id]");
const havolalar = document.querySelectorAll("nav a");

window.addEventListener("scroll", function () {
    // Header soyasi
    header.classList.toggle("soyali", window.scrollY > 20);

    // Tepaga tugmasi 400px dan keyin chiqadi
    tepaga.style.display = window.scrollY > 400 ? "block" : "none";

    // Qaysi bo'limda turganimizni menyuda ko'rsatish
    let hozirgiId = "";
    bolimlar.forEach(function (b) {
        if (window.scrollY >= b.offsetTop - 120) { hozirgiId = b.id; }
    });
    havolalar.forEach(function (a) {
        a.classList.toggle("faol-havola", a.getAttribute("href") === "#" + hozirgiId);
    });
});

tepaga.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
});

/* ---------- 5. SKROLLDA ELEMENTLAR PAYDO BO'LISHI + RAQAMLAR SANALISHI ---------- */
function raqamSanash(el) {
    const maqsad = Number(el.dataset.son);   // HTML dagi data-son qiymati
    let hozir = 0;
    const qadam = Math.ceil(maqsad / 60);
    const taymer = setInterval(function () {
        hozir += qadam;
        if (hozir >= maqsad) { hozir = maqsad; clearInterval(taymer); }
        el.textContent = hozir;
    }, 30);
}

const kuzatuvchi = new IntersectionObserver(function (royxat) {
    royxat.forEach(function (element) {
        if (element.isIntersecting) {
            element.target.classList.add("korindi");
            const sanagich = element.target.querySelector(".sanagich");
            if (sanagich) { raqamSanash(sanagich); }
            kuzatuvchi.unobserve(element.target);   // bir marta ishlaydi
        }
    });
}, { threshold: 0.2 });

document.querySelectorAll(".yashirin").forEach(function (el) { kuzatuvchi.observe(el); });

/* ---------- 6. YO'NALISHLARNI FILTRLASH ---------- */
const filtrTugmalar = document.querySelectorAll(".filtr-tugma");
const kartalar = document.querySelectorAll("#yonalish-royxati .karta");

filtrTugmalar.forEach(function (tugma) {
    tugma.addEventListener("click", function () {
        filtrTugmalar.forEach(function (t) { t.classList.remove("faol"); });
        tugma.classList.add("faol");

        const tanlangan = tugma.dataset.filtr;
        kartalar.forEach(function (karta) {
            const korsat = tanlangan === "hammasi" || karta.dataset.yil === tanlangan;
            karta.classList.toggle("berk", !korsat);
        });
    });
});

/* ---------- 7. FIKRLAR SLAYDERI ---------- */
const fikrlar = document.querySelectorAll(".fikr");
let joriy = 0;

function fikrKorsat(n) {
    fikrlar[joriy].classList.remove("faol-fikr");
    joriy = (n + fikrlar.length) % fikrlar.length;
    fikrlar[joriy].classList.add("faol-fikr");
}
document.getElementById("keyingi").addEventListener("click", function () { fikrKorsat(joriy + 1); });
document.getElementById("oldingi").addEventListener("click", function () { fikrKorsat(joriy - 1); });
setInterval(function () { fikrKorsat(joriy + 1); }, 6000);   // har 6 soniyada o'zi almashadi

/* ---------- 8. SAVOL-JAVOB (akkordeon) ---------- */
document.querySelectorAll(".savol-tugma").forEach(function (tugma) {
    tugma.addEventListener("click", function () {
        const savol = tugma.parentElement;
        savol.classList.toggle("ochiq");
        tugma.querySelector("span").textContent = savol.classList.contains("ochiq") ? "−" : "+";
    });
});

/* ---------- 9. ALOQA FORMASINI TEKSHIRISH ---------- */
const forma = document.getElementById("aloqa-forma");
const natija = document.getElementById("forma-natija");

forma.addEventListener("submit", function (e) {
    const ism = document.getElementById("ism");
    const telefon = document.getElementById("telefon");
    const xabar = document.getElementById("xabar");
    let xatoBor = false;

    // Avval hammasini tozalaymiz
    [ism, telefon, xabar].forEach(function (m) { m.classList.remove("xato"); });

    if (ism.value.trim().length < 2) { ism.classList.add("xato"); xatoBor = true; }

    // Telefon: +998 va 9 ta raqam
    if (!/^\+998\d{9}$/.test(telefon.value.trim())) { telefon.classList.add("xato"); xatoBor = true; }

    if (xabar.value.trim().length < 5) { xabar.classList.add("xato"); xatoBor = true; }
    // Xato bo'lsa yubormaymiz, aks holda forma PHP ga ketadi
    if (xatoBor) {
        e.preventDefault();
        natija.textContent = "❌ Iltimos, maydonlarni to'g'ri to'ldiring!";
        natija.className = "yomon";
    }
});

/* ---------- YANGI MENYU TUGMALARI ---------- */

// 1-tugma: matn chiqaradi
const tugma1 = document.getElementById("tugma1");
const natija1 = document.getElementById("natija1");

tugma1.addEventListener("click", function () {
    natija1.textContent = "Tugma ishlayapti! 🎉";
});

// 2-tugma: bo'lim rangini o'zgartiradi
const tugma2 = document.getElementById("tugma2");
const lululiBolim = document.getElementById("lululi");

tugma2.addEventListener("click", function () {
    lululiBolim.classList.toggle("kulrang");
});

// 3-tugma: matn chiqaradi
const tugma3 = document.getElementById("tugma3");

tugma3.addEventListener("click", function () {
    document.getElementById("natija2").textContent = "Yangi tugma bosildi!";
});