// =============================================
// Cek apakah file JavaScript tersambung
// =============================================
console.log("Kantin Kampus B siap!");


// =============================================
// Tahap 4: tombol menu untuk layar HP
// =============================================
const tombolMenu = document.getElementById("tombol-menu");
const nav = document.getElementById("nav");

tombolMenu.addEventListener("click", function () {
    nav.classList.toggle("terbuka");
});


// =============================================
// Pertemuan 10: JavaScript tetap mengecek lebih dulu di browser.
// Kalau benar, form DIKIRIM ke pesan.php (tidak dicegah lagi).
// Pertemuan 11: checkbox diganti kotak jumlah porsi.
// =============================================
const formPesan = document.getElementById("form-pesan");

// form hanya ada di kantin.php, di pesan.php bagian ini dilewati
if (formPesan !== null) {
    formPesan.addEventListener("submit", function (event) {

        const nama = document.getElementById("nama").value.trim();
        const kotakPorsi = document.querySelectorAll(".porsi");
        const catatan = document.getElementById("catatan").value.trim();

        const errorNama = document.getElementById("error-nama");
        const errorMenu = document.getElementById("error-menu");
        const errorCatatan = document.getElementById("error-catatan");

        // kosongkan pesan lama dulu
        errorNama.textContent = "";
        errorMenu.textContent = "";
        errorCatatan.textContent = "";

        let benar = true;

        if (nama === "") {
            errorNama.textContent = "Nama wajib diisi.";
            benar = false;
        }

        // jumlahkan semua porsi yang diisi
        let totalPorsi = 0;
        for (const kotak of kotakPorsi) {
            totalPorsi = totalPorsi + Number(kotak.value);
        }

        if (totalPorsi === 0) {
            errorMenu.textContent = "Pilih minimal satu menu.";
            benar = false;
        }

        if (catatan.length < 20) {
            errorCatatan.textContent = "Catatan minimal 20 huruf.";
            benar = false;
        }

        // hanya dicegah kalau ada yang salah
        if (!benar) {
            event.preventDefault();
        }
    });
}