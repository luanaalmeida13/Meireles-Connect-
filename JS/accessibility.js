(function () {
  var STORAGE_KEY_ZOOM = 'a11y_fontZoom';
  var STORAGE_KEY_CB = 'a11y_colorblind';
  var STORAGE_KEY_DARK = 'a11y_darkMode';
  var ZOOM_MIN = 80, ZOOM_MAX = 140, ZOOM_STEP = 10, ZOOM_DEFAULT = 100;
  var CB_CLASSES = ['a11y-cb-protanopia', 'a11y-cb-deuteranopia', 'a11y-cb-tritanopia', 'a11y-cb-achromatopsia'];

  function applyZoom(value) {
    document.documentElement.style.zoom = (value / 100);
  }

  function applyColorblind(mode) {
    var html = document.documentElement;
    CB_CLASSES.forEach(function (c) { html.classList.remove(c); });
    if (mode && mode !== 'none') {
      html.classList.add('a11y-cb-' + mode);
    }
  }

  function getZoom() {
    var v = parseInt(localStorage.getItem(STORAGE_KEY_ZOOM), 10);
    if (isNaN(v)) v = ZOOM_DEFAULT;
    return Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, v));
  }

  function setZoom(v) {
    v = Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, v));
    localStorage.setItem(STORAGE_KEY_ZOOM, v);
    applyZoom(v);
    return v;
  }

  function getColorblind() {
    return localStorage.getItem(STORAGE_KEY_CB) || 'none';
  }

  function setColorblind(mode) {
    localStorage.setItem(STORAGE_KEY_CB, mode);
    applyColorblind(mode);
  }

  function getDarkMode() {
    return localStorage.getItem(STORAGE_KEY_DARK) === '1';
  }

  function applyDarkMode(ativo) {
    document.documentElement.classList.toggle('a11y-dark-mode', ativo);
  }

  function setDarkMode(ativo) {
    localStorage.setItem(STORAGE_KEY_DARK, ativo ? '1' : '0');
    applyDarkMode(ativo);
  }

  function getCookie(name) {
    var match = document.cookie.match('(?:^|; )' + name + '=([^;]*)');
    return match ? decodeURIComponent(match[1]) : '';
  }

  function getLanguage() {
    var cookie = getCookie('googtrans');

    var parts = cookie.split('/');
    return parts[2] || 'pt';
  }

  function setLanguage(lang) {
    if (lang === 'pt') {
      document.cookie = 'googtrans=; path=/; expires=Thu, 01 Jan 1970 00:00:00 UTC';
      document.cookie = 'googtrans=; path=/; domain=' + location.hostname + '; expires=Thu, 01 Jan 1970 00:00:00 UTC';
    } else {
      document.cookie = 'googtrans=/pt/' + lang + '; path=/';
      document.cookie = 'googtrans=/pt/' + lang + '; path=/; domain=' + location.hostname;
    }
    location.reload();
  }


  applyZoom(getZoom());
  applyColorblind(getColorblind());
  applyDarkMode(getDarkMode());

  document.addEventListener('DOMContentLoaded', function () {
    var widget = document.getElementById('a11yWidget');
    if (!widget) return;

    var toggleBtn = document.getElementById('a11yToggle');
    var panel = document.getElementById('a11yPanel');
    var closeBtn = document.getElementById('a11yClose');
    var minusBtn = document.getElementById('a11yFontMinus');
    var plusBtn = document.getElementById('a11yFontPlus');
    var resetFontBtn = document.getElementById('a11yFontReset');
    var cbSelect = document.getElementById('a11yColorblind');
    var darkToggle = document.getElementById('a11yDarkMode');
    var langSelect = document.getElementById('a11yLanguage');
    var resetAllBtn = document.getElementById('a11yResetAll');

    cbSelect.value = getColorblind();
    darkToggle.checked = getDarkMode();
    langSelect.value = getLanguage();

    function openPanel() {
      panel.hidden = false;
      toggleBtn.setAttribute('aria-expanded', 'true');
      document.addEventListener('click', onOutsideClick, true);
      document.addEventListener('keydown', onKeydown);
    }

    function closePanel() {
      panel.hidden = true;
      toggleBtn.setAttribute('aria-expanded', 'false');
      document.removeEventListener('click', onOutsideClick, true);
      document.removeEventListener('keydown', onKeydown);
    }

    function onOutsideClick(e) {
      if (!widget.contains(e.target)) closePanel();
    }

    function onKeydown(e) {
      if (e.key === 'Escape') closePanel();
    }

    toggleBtn.addEventListener('click', function () {
      if (panel.hidden) openPanel(); else closePanel();
    });
    closeBtn.addEventListener('click', closePanel);

    minusBtn.addEventListener('click', function () {
      setZoom(getZoom() - ZOOM_STEP);
    });
    plusBtn.addEventListener('click', function () {
      setZoom(getZoom() + ZOOM_STEP);
    });
    resetFontBtn.addEventListener('click', function () {
      setZoom(ZOOM_DEFAULT);
    });

    cbSelect.addEventListener('change', function () {
      setColorblind(cbSelect.value);
    });

    darkToggle.addEventListener('change', function () {
      setDarkMode(darkToggle.checked);
    });

    langSelect.addEventListener('change', function () {
      setLanguage(langSelect.value);
    });

    resetAllBtn.addEventListener('click', function () {
      setZoom(ZOOM_DEFAULT);
      setColorblind('none');
      cbSelect.value = 'none';
      setDarkMode(false);
      darkToggle.checked = false;
      setLanguage('pt');
    });
  });
})();
