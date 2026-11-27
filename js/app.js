// Small enhancements; every page still works without JavaScript.
(function () {
  // Mobile menu
  var drawer = document.querySelector('[data-drawer]');
  document.querySelectorAll('[data-drawer-open]').forEach(function (btn) {
    btn.addEventListener('click', function () { drawer && drawer.classList.add('is-open'); });
  });
  document.querySelectorAll('[data-drawer-close]').forEach(function (btn) {
    btn.addEventListener('click', function () { drawer && drawer.classList.remove('is-open'); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer) drawer.classList.remove('is-open');
  });

  // Filter panel toggle on small screens
  document.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = document.querySelector(btn.getAttribute('data-toggle-target'));
      if (target) target.classList.toggle('is-open');
    });
  });

  // Quantity steppers
  document.querySelectorAll('[data-qty]').forEach(function (wrap) {
    var input = wrap.querySelector('input');
    wrap.querySelectorAll('[data-step]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var min = parseInt(input.min || '1', 10), max = parseInt(input.max || '10', 10);
        var next = (parseInt(input.value, 10) || min) + parseInt(btn.getAttribute('data-step'), 10);
        input.value = Math.max(min, Math.min(max, next));
      });
    });
  });

  // Gallery thumbnails
  document.querySelectorAll('[data-gallery]').forEach(function (gallery) {
    var main = gallery.querySelector('[data-gallery-main]');
    gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        main.src = thumb.getAttribute('data-gallery-thumb');
        gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (t) { t.classList.remove('is-active'); });
        thumb.classList.add('is-active');
      });
    });
  });

  // Submit a select's form when it changes (sort order)
  document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () { el.form && el.form.submit(); });
  });

  // Ask before destructive actions
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('submit', function (e) {
      if (!window.confirm(el.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  // Preview an image chosen in a file input
  document.querySelectorAll('[data-image-preview]').forEach(function (input) {
    var preview = document.querySelector(input.getAttribute('data-image-preview'));
    input.addEventListener('change', function () {
      if (preview && input.files && input.files[0]) preview.src = URL.createObjectURL(input.files[0]);
    });
  });
})();
