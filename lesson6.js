// 01 HTML tayyor bo'lganda ishlash
$(function () {
  const $yordamTugmasi = $('#yordam-tugmasi');
  const $yordam = $('#jquery-yordam');
  const $yuklash = $('#material-yuklash');
  const $holat = $('#ajax-holat');
  const $royxat = $('#ajax-royxat');
  const $bolim = $('#ajax-materiallar');
  const harakat = window.matchMedia('(prefers-reduced-motion: reduce)');

  // 02 Bitta funksiyada panel va animatsiyani boshqarish
  function panelniAlmashtir($tugma, $panel) {
    const ochiq = $tugma.attr('aria-expanded') === 'true';
    $tugma.attr('aria-expanded', String(!ochiq));
    let davomiylik = 220;
    if (harakat.matches) {
      davomiylik = 0;
    }
    $panel.stop(true, true).slideToggle(davomiylik);
  }

  $yordamTugmasi.on('click', function () {
    panelniAlmashtir($yordamTugmasi, $yordam);
  });

  // 03 JSON tuzilishini tekshirish
  function malumotMos(malumotlar) {
    if (!Array.isArray(malumotlar)) {
      return false;
    }
    return malumotlar.every(function (element) {
      return element !== null &&
        typeof element.sarlavha === 'string' &&
        typeof element.qisqa === 'string' &&
        typeof element.batafsil === 'string';
    });
  }

  // 04 Javobdan yangi elementlar yaratish
  function materiallarniChiqar(malumotlar) {
    $royxat.empty();
    if (malumotlar.length === 0) {
      $holat.text('Material topilmadi.');
      return;
    }
    $.each(malumotlar, function (indeks, element) {
      const nishon = 'ajax-batafsil-' + indeks;
      const $karta = $('<article>').addClass('ajax-card');
      const $sarlavha = $('<h3>').text(element.sarlavha);
      const $qisqa = $('<p>').text(element.qisqa);
      const $tugma = $('<button>')
        .addClass('detail-toggle button button-soft')
        .attr('type', 'button')
        .attr('aria-expanded', 'false')
        .attr('aria-controls', nishon)
        .text('Batafsil');
      const $batafsil = $('<p>')
        .addClass('ajax-detail')
        .attr('id', nishon)
        .text(element.batafsil);
      $karta.append($sarlavha, $qisqa, $tugma, $batafsil);
      $royxat.append($karta);
    });
    $holat.text(malumotlar.length + ' ta material yuklandi.');
  }

  // 05 Keyin yaratilgan tugmalarga hodisa bog'lash
  $royxat.on('click', '.detail-toggle', function () {
    const $tugma = $(this);
    panelniAlmashtir($tugma, $tugma.next('.ajax-detail'));
  });

  // 06 AJAX so'rovini yuborish va javob holatlari
  $yuklash.on('click', function () {
    if (window.location.protocol === 'file:') {
      $holat.text('AJAX uchun saytni Live Server orqali oching.');
      return;
    }
    $yuklash.prop('disabled', true);
    $bolim.attr('aria-busy', 'true');
    $royxat.empty();
    $holat.text('Materiallar yuklanmoqda...');
    $.ajax({
      url: 'data/materiallar.json',
      method: 'GET',
      dataType: 'json',
      timeout: 5000,
      cache: false
    })
      .done(function (malumotlar) {
        if (!malumotMos(malumotlar)) {
          $holat.text('JSON tuzilmasi topshiriqqa mos emas.');
          return;
        }
        materiallarniChiqar(malumotlar);
      })
      .fail(function (xhr, holat) {
        if (holat === 'parsererror') {
          $holat.text('JSON yozilishida xato bor.');
        } else if (holat === 'timeout') {
          $holat.text('So‘rov vaqti tugadi. Qayta urinib ko‘ring.');
        } else {
          $holat.text('Yuklash bajarilmadi. HTTP holati: ' + xhr.status);
        }
      })
      .always(function () {
        $yuklash.prop('disabled', false);
        $bolim.attr('aria-busy', 'false');
      });
  });

// 07 Tayyorlik funksiyasining yakuni
});

// 01 HTML tayyor bo'lganda ishlash
$(function () {
  const $yordamTugmasi = $('#yordam-tugmasi');
  const $yordam = $('#jquery-yordam');
  const $yuklash = $('#material-yuklash');
  const $holat = $('#ajax-holat');
  const $royxat = $('#ajax-royxat');
  const $bolim = $('#ajax-materiallar');
  const harakat = window.matchMedia('(prefers-reduced-motion: reduce)');

  // 02 Bitta funksiyada panel va animatsiyani boshqarish
  function panelniAlmashtir($tugma, $panel) {
    const ochiq = $tugma.attr('aria-expanded') === 'true';
    $tugma.attr('aria-expanded', String(!ochiq));
    let davomiylik = 220;
    if (harakat.matches) {
      davomiylik = 0;
    }
    $panel.stop(true, true).slideToggle(davomiylik);
  }

  $yordamTugmasi.on('click', function () {
    panelniAlmashtir($yordamTugmasi, $yordam);
  });

  // 03 JSON tuzilishini tekshirish
  function malumotMos(malumotlar) {
    if (!Array.isArray(malumotlar)) {
      return false;
    }
    return malumotlar.every(function (element) {
      return element !== null &&
        typeof element.sarlavha === 'string' &&
        typeof element.qisqa === 'string' &&
        typeof element.batafsil === 'string';
    });
  }

  // 04 Javobdan yangi elementlar yaratish
  function materiallarniChiqar(malumotlar) {
    $royxat.empty();
    if (malumotlar.length === 0) {
      $holat.text('Material topilmadi.');
      return;
    }
    $.each(malumotlar, function (indeks, element) {
      const nishon = 'ajax-batafsil-' + indeks;
      const $karta = $('<article>').addClass('ajax-card');
      const $sarlavha = $('<h3>').text(element.sarlavha);
      const $qisqa = $('<p>').text(element.qisqa);
      const $tugma = $('<button>')
        .addClass('detail-toggle button button-soft')
        .attr('type', 'button')
        .attr('aria-expanded', 'false')
        .attr('aria-controls', nishon)
        .text('Batafsil');
      const $batafsil = $('<p>')
        .addClass('ajax-detail')
        .attr('id', nishon)
        .text(element.batafsil);
      $karta.append($sarlavha, $qisqa, $tugma, $batafsil);
      $royxat.append($karta);
    });
    $holat.text(malumotlar.length + ' ta material yuklandi.');
  }

  // 05 Keyin yaratilgan tugmalarga hodisa bog'lash
  $royxat.on('click', '.detail-toggle', function () {
    const $tugma = $(this);
    panelniAlmashtir($tugma, $tugma.next('.ajax-detail'));
  });

  // 06 AJAX so'rovini yuborish va javob holatlari
  $yuklash.on('click', function () {
    if (window.location.protocol === 'file:') {
      $holat.text('AJAX uchun saytni Live Server orqali oching.');
      return;
    }
    $yuklash.prop('disabled', true);
    $bolim.attr('aria-busy', 'true');
    $royxat.empty();
    $holat.text('Materiallar yuklanmoqda...');
    $.ajax({
      url: 'data/materiallar.json',
      method: 'GET',
      dataType: 'json',
      timeout: 5000,
      cache: false
    })
      .done(function (malumotlar) {
        if (!malumotMos(malumotlar)) {
          $holat.text('JSON tuzilmasi topshiriqqa mos emas.');
          return;
        }
        materiallarniChiqar(malumotlar);
      })
      .fail(function (xhr, holat) {
        if (holat === 'parsererror') {
          $holat.text('JSON yozilishida xato bor.');
        } else if (holat === 'timeout') {
          $holat.text('So‘rov vaqti tugadi. Qayta urinib ko‘ring.');
        } else {
          $holat.text('Yuklash bajarilmadi. HTTP holati: ' + xhr.status);
        }
      })
      .always(function () {
        $yuklash.prop('disabled', false);
        $bolim.attr('aria-busy', 'false');
      });
  });

// 07 Tayyorlik funksiyasining yakuni
});