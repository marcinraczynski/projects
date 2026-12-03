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
