</main>
<footer class="footer-ks mt-5">
 <div class="container py-5"><div class="row g-4 align-items-start">
  <div class="col-lg-5"><div class="d-flex align-items-center gap-2 mb-3"><span class="brand-mark">KS</span><span class="brand-text text-white">KAKANG <b>SENDUK</b><small>PONOROGO · 2026</small></span></div><p class="text-white-50 mb-0">Ruang informasi finalis dan sistem pemungutan suara untuk proyek pembelajaran pengembangan web.</p></div>
  <div class="col-lg-3"><h6 class="text-gold">Jelajahi</h6><a href="<?= e(url('pages/kontestan.php')) ?>">Daftar Finalis</a><a href="<?= e(url('pages/klasemen.php')) ?>">Klasemen Suara</a><a href="<?= e(url('auth/login.php')) ?>">Akun Pemilih</a></div>
  <div class="col-lg-4"><h6 class="text-gold">Catatan penggunaan</h6><p class="small text-white-50 mb-0">Aplikasi ini merupakan implementasi jobsheet sekolah, bukan situs resmi Pemerintah Kabupaten Ponorogo. Foto finalis ditautkan dari sumber publik penyelenggara halaman voting 2026; penggunaan ulang perlu memperhatikan izin pemilik foto.</p></div>
 </div><hr class="border-secondary my-4"><div class="d-flex flex-column flex-md-row justify-content-between gap-2 small text-white-50"><span>© <?= date('Y') ?> Proyek Voting Kakang Senduk Ponorogo</span><span>Dibangun dengan PHP, MySQL, Bootstrap, dan Duitku</span></div></div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/aplikasi.js')) ?>"></script>
</body></html>
