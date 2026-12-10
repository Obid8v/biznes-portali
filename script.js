// 01 Sahifa elementlarini tanlash
const rejimTugmasi = document.querySelector('#rejim-tugmasi');
const holatMatni = document.querySelector('#holat');
const qaydMaydoni = document.querySelector('#qayd');
const belgiHisobi = document.querySelector('#belgi-hisobi');
const kuzatTugmalari = document.querySelectorAll('.kuzat-tugma');

// 02 Portal holatini obyekt ichida saqlash
const portal = {
  nom: 'Iqtisodiyot va Biznes Portali',
  kuzatilgan: 0,
  tungi: false,
  qayd: '',
  hisobMatni: function () {
    return this.nom + ': ' + this.kuzatilgan + ' ta yo‘nalish kuzatuvga qo‘shildi.';
  }
};

// 03 Parametrli funksiya va dastlabki natija
function holatniYoz(matn) {
  if (holatMatni) {
    holatMatni.textContent = matn;
  }
}

holatniYoz(portal.hisobMatni());

// 04 Click hodisasida ko'rinishni almashtirish
function rejimniAlmashtir() {
  portal.tungi = !portal.tungi;
  document.body.classList.toggle('night-mode', portal.tungi);
  if (rejimTugmasi) {
    rejimTugmasi.setAttribute('aria-pressed', String(portal.tungi));
  }
}

if (rejimTugmasi) {
  rejimTugmasi.addEventListener('click', rejimniAlmashtir);
}

// 05 Input hodisasida matn uzunligini hisoblash
function qaydniHisobla() {
  if (!qaydMaydoni || !belgiHisobi) {
    return;
  }
  portal.qayd = qaydMaydoni.value;
  belgiHisobi.textContent = portal.qayd.length + ' / 80 belgi';
}

if (qaydMaydoni) {
  qaydMaydoni.addEventListener('input', qaydniHisobla);
  qaydniHisobla();
}

// 06 JavaScript orqali bir martalik animatsiya
const harakatSozlamasi = window.matchMedia(
  '(prefers-reduced-motion: reduce)'
);

function tugmaniJonlantir(tugma) {
  tugma.getAnimations().forEach(function (animatsiya) {
    animatsiya.cancel();
  });
  if (harakatSozlamasi.matches) {
    return;
  }
  tugma.animate(
    [
      { transform: 'scale(1)' },
      { transform: 'scale(1.06)' },
      { transform: 'scale(1)' }
    ],
    { duration: 260, easing: 'ease-out', iterations: 1 }
  );
}

// 07 Uchta tugmaga bir xil ishlovni bog'lash
kuzatTugmalari.forEach(function (tugma) {
  tugma.addEventListener('click', function (hodisa) {
    const bosilganTugma = hodisa.currentTarget;
    const saqlandi = bosilganTugma.classList.toggle('is-saved');
    const kartochka = bosilganTugma.closest('.card');

    if (kartochka) {
      kartochka.classList.toggle('saved-card', saqlandi);
    }

    bosilganTugma.setAttribute('aria-pressed', String(saqlandi));

    if (saqlandi) {
      portal.kuzatilgan = portal.kuzatilgan + 1;
      bosilganTugma.textContent = 'Kuzatilmoqda';
    } else {
      portal.kuzatilgan = portal.kuzatilgan - 1;
      bosilganTugma.textContent = 'Kuzatish';
    }

    holatniYoz(portal.hisobMatni());
    tugmaniJonlantir(bosilganTugma);
  });
});