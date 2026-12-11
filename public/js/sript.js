// public/js/script.js

document.addEventListener("DOMContentLoaded", function () {
  // 1. Mengaktifkan Tooltips dari Bootstrap (jika Anda memakai ikon info)
  var tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]'),
  );
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // 2. Format Rupiah Otomatis pada Form Input Transaksi
  const inputNominal = document.querySelector('input[name="jumlah_nominal"]');

  if (inputNominal) {
    inputNominal.addEventListener("keyup", function (e) {
      this.value = formatRupiah(this.value);
    });
  }
});

/* --- Fungsi Bantuan Pembentuk Format Uang --- */
function formatRupiah(angka) {
  // Menghilangkan karakter selain angka
  var number_string = angka.replace(/[^,\d]/g, "").toString(),
    split = number_string.split(","),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  // Tambahkan titik jika yang diinput sudah menjadi angka ribuan
  if (ribuan) {
    let separator = sisa ? "." : "";
    rupiah += separator + ribuan.join(".");
  }

  rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
  return rupiah;
}
