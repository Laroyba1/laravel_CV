"use strict";

// 1. Validasi form kontak
const formKontak = document.getElementById("formKontak");
const statusForm = document.getElementById("statusForm");
const daftarField = [
  { id: "nama", errorId: "errorNama", label: "Nama" },
  { id: "email", errorId: "errorEmail", label: "Email" },
  { id: "pesan", errorId: "errorPesan", label: "Pesan" }
];

function validasiField(field) {
  const input = document.getElementById(field.id);
  const nilai = input.value.trim();
  let pesanError = "";
  if (nilai === "") {
    pesanError = field.label + " tidak boleh kosong.";
  } else if (field.id === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nilai)) {
    pesanError = "Format email tidak valid. Contoh: nama@email.com.";
  }
  document.getElementById(field.errorId).textContent = pesanError;
  input.setAttribute("aria-invalid", String(pesanError !== ""));
  return pesanError === "";
}

function validasiForm() {
  // map menjalankan validasi pada semua field, termasuk setelah field pertama gagal.
  const hasil = daftarField.map(validasiField);
  return hasil.every(Boolean);
}

formKontak.addEventListener("submit", function (event) {
  event.preventDefault();
  const valid = validasiForm();
  statusForm.classList.toggle("success", valid);
  statusForm.textContent = valid
    ? "Pesan berhasil dikirim! (Simulasi, data tidak dikirim ke server.)"
    : "Periksa kembali isian yang ditandai.";
  if (!valid) formKontak.querySelector('[aria-invalid="true"]').focus();
});

daftarField.forEach(function (field) {
  document.getElementById(field.id).addEventListener("input", function () {
    validasiField(field);
    statusForm.textContent = "";
    statusForm.classList.remove("success");
  });
});

// 2. Navigasi responsif
const btnMenu = document.getElementById("btnMenu");
const menuNavigasi = document.getElementById("menuNavigasi");

function tutupMenu() {
  menuNavigasi.classList.remove("menu-terbuka");
  btnMenu.setAttribute("aria-expanded", "false");
  btnMenu.setAttribute("aria-label", "Buka menu navigasi");
}

btnMenu.addEventListener("click", function () {
  const terbuka = menuNavigasi.classList.toggle("menu-terbuka");
  btnMenu.setAttribute("aria-expanded", String(terbuka));
  btnMenu.setAttribute("aria-label", terbuka ? "Tutup menu navigasi" : "Buka menu navigasi");
});
menuNavigasi.querySelectorAll("a").forEach(function (link) {
  link.addEventListener("click", tutupMenu);
});
document.addEventListener("keydown", function (event) {
  if (event.key === "Escape") tutupMenu();
});

// 3. Dark mode dan light mode
const btnTema = document.getElementById("btnTema");

function ubahTema() {
  const gelap = document.body.classList.toggle("dark-mode");
  btnTema.textContent = gelap ? "Mode Terang" : "Mode Gelap";
  btnTema.setAttribute("aria-pressed", String(gelap));
}
btnTema.addEventListener("click", ubahTema);

// 4. Highlight kartu keahlian
const kartuKeahlian = document.querySelectorAll(".skill-card");

function toggleKeahlian(kartu) {
  const aktif = kartu.classList.toggle("skill-aktif");
  kartu.setAttribute("aria-pressed", String(aktif));
}
kartuKeahlian.forEach(function (kartu) {
  kartu.addEventListener("click", function () {
    toggleKeahlian(kartu);
  });
  kartu.addEventListener("keydown", function (event) {
    if (event.key === "Enter" || event.key === " ") {
      event.preventDefault();
      toggleKeahlian(kartu);
    }
  });
});

// 5. Accordion pengalaman dan pendidikan
const tombolDetail = document.querySelectorAll(".accordion-toggle");

function toggleDetail(tombol) {
  const detail = document.getElementById(tombol.getAttribute("aria-controls"));
  const terbuka = tombol.getAttribute("aria-expanded") !== "true";
  detail.hidden = !terbuka;
  tombol.setAttribute("aria-expanded", String(terbuka));
  tombol.textContent = terbuka ? "Sembunyikan detail" : "Lihat detail";
}
tombolDetail.forEach(function (tombol) {
  tombol.addEventListener("click", function () {
    toggleDetail(tombol);
  });
});
console.log("Praktikum 4: lima fitur interaktif CV siap digunakan.");
