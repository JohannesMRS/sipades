{{-- Kelas js mengaktifkan animasi dan menu HP. Jika skrip gagal dimuat atau belum siap dalam 6 detik, kelas dilepas dan halaman tampil seperti tanpa JavaScript --}}
<script>
  (function (root) {
    var fallback = function () { if (!root.hasAttribute('data-siap')) root.classList.remove('js'); };
    root.classList.add('js');
    document.addEventListener('DOMContentLoaded', fallback);
    setTimeout(fallback, 6000);
  })(document.documentElement);
</script>
