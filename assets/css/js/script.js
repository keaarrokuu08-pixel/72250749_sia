
// Memastikan pengguna yakin sebelum menghapus data
function konfirmasiHapus() {
    return confirm("Apakah Anda yakin ingin menghapus data ini?");
}

// Memeriksa formulir sebelum dikirim
function validasiForm() {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (event) {
            const input = form.querySelectorAll("[required]");

            for (let i = 0; i < input.length; i++) {
                if (input[i].value.trim() === "") {
                    alert("Semua kolom wajib diisi!");
                    event.preventDefault();
                    return;
                }
            }
        });
    }
}

// Menjalankan validasi ketika halaman selesai dimuat
document.addEventListener("DOMContentLoaded", validasiForm);
