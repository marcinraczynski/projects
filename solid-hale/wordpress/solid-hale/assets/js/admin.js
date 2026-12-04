/* Wybór zdjęcia z biblioteki mediów w ramce „Treści strony”. */
jQuery(function ($) {
  $('#sh-pola').on('click', '.sh-wybierz', function () {
    var box = $(this).closest('.sh-obraz');
    var ramka = wp.media({ title: 'Wybierz zdjęcie', button: { text: 'Użyj zdjęcia' }, library: { type: 'image' }, multiple: false });
    ramka.on('select', function () {
      var z = ramka.state().get('selection').first().toJSON();
      box.find('input').val(z.id);
      box.find('img').attr('src', (z.sizes && z.sizes.thumbnail ? z.sizes.thumbnail : z).url);
    });
    ramka.open();
  });
  $('#sh-pola').on('click', '.sh-domyslne', function () {
    var box = $(this).closest('.sh-obraz');
    box.find('input').val('');
    box.find('img').attr('src', box.data('domyslne') || box.find('img').attr('src'));
  });
});
/* Galeria realizacji: wybór wielu zdjęć z biblioteki mediów. */
jQuery(function ($) {
  $(document).on('click', '.sh-galeria-wybierz', function () {
    var box = $(this).closest('.sh-galeria'), pole = box.find('input[name="sh_galeria"]');
    var ramka = wp.media({ title: 'Zdjęcia galerii', button: { text: 'Użyj zdjęć' }, library: { type: 'image' }, multiple: 'add' });
    ramka.on('open', function () {
      var sel = ramka.state().get('selection');
      (pole.val() || '').split(',').filter(Boolean).forEach(function (id) { var a = wp.media.attachment(id); a.fetch(); sel.add(a); });
    });
    ramka.on('select', function () {
      var z = ramka.state().get('selection').toJSON();
      pole.val(z.map(function (x) { return x.id; }).join(','));
      box.find('.sh-galeria-podglad').html(z.map(function (x) { return '<img src="' + (x.sizes && x.sizes.thumbnail ? x.sizes.thumbnail : x).url + '" alt="">'; }).join(''));
    });
    ramka.open();
  });
  $(document).on('click', '.sh-galeria-czysc', function () {
    var box = $(this).closest('.sh-galeria');
    box.find('input[name="sh_galeria"]').val(''); box.find('.sh-galeria-podglad').empty();
  });
});
