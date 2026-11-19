// ⚠️ ห้ามแก้ไฟล์นี้ — sync จาก htdocs/6ix-design (แก้ที่ต้นฉบับแล้วรัน npm run sync)
/* 6IX theme สำหรับหน้า HTML/PHP ที่ไม่ใช้ React (sync จาก htdocs/6ix-design/static)
 * ใส่ใน <head> แบบไม่ defer:  <script src=".../theme.js"></script>
 * - ตั้งธีมก่อน render (กันจอกะพริบ) — ค่าเดียวกับเว็บ React: cookie/localStorage "6ix-theme"
 * - ปุ่มที่มี data-6ix-theme-toggle กดแล้วสลับธีม (ไม่ต้องเขียน JS เพิ่ม)
 */
(function () {
  var KEY = '6ix-theme';
  var ROOT = '6ix9ine.dev';
  var html = document.documentElement;

  function stored() {
    try {
      var m = document.cookie.match(/(?:^|; )6ix-theme=(light|dark)/);
      if (m) return m[1];
      var v = localStorage.getItem(KEY);
      return v === 'light' || v === 'dark' ? v : null;
    } catch {
      return null;
    }
  }

  function system() {
    return window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function label(t) {
    var text = t === 'dark' ? 'เปลี่ยนเป็นโหมดสว่าง' : 'เปลี่ยนเป็นโหมดมืด';
    var btns = document.querySelectorAll('[data-6ix-theme-toggle]');
    for (var i = 0; i < btns.length; i++) {
      btns[i].setAttribute('aria-label', text);
      btns[i].setAttribute('title', text);
    }
  }

  function apply(t) {
    html.classList.toggle('dark', t === 'dark');
    label(t);
  }

  function set(t) {
    apply(t);
    try {
      localStorage.setItem(KEY, t);
    } catch {
      /* โหมดส่วนตัว / ปิด storage — จำได้เฉพาะหน้านี้ */
    }
    var h = location.hostname;
    if (h === ROOT || h.slice(-(ROOT.length + 1)) === '.' + ROOT) {
      document.cookie =
        KEY +
        '=' +
        t +
        '; Domain=.' +
        ROOT +
        '; Path=/; Max-Age=31536000; SameSite=Lax' +
        (location.protocol === 'https:' ? '; Secure' : '');
    }
  }

  apply(stored() || system());

  document.addEventListener('DOMContentLoaded', function () {
    label(html.classList.contains('dark') ? 'dark' : 'light');
  });
  document.addEventListener('click', function (e) {
    var btn = e.target && e.target.closest ? e.target.closest('[data-6ix-theme-toggle]') : null;
    if (btn) set(html.classList.contains('dark') ? 'light' : 'dark');
  });
  if (window.matchMedia) {
    matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
      if (!stored()) apply(system());
    });
  }

  window.SixTheme = { set: set };
})();
