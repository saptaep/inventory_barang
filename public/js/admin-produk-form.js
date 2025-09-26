// =======================
// File: admin-produk-form.js
// Dipakai di halaman CREATE & EDIT produk
// =======================
console.log("admin-produk-form.js loaded");

// Tambah baris harga & kategori
function tambahHargaKategoriRow(harga = "", kategori = "") {
    const container = document.getElementById("hargaKategoriContainer");
    const row = document.createElement("div");
    row.className =
        "harga-row grid grid-cols-1 sm:grid-cols-3 gap-3 items-center bg-white p-3 rounded-lg shadow-sm border border-gray-200";

    let formattedHarga = harga
        ? new Intl.NumberFormat("id-ID", {
              style: "currency",
              currency: "IDR",
              minimumFractionDigits: 0,
          }).format(harga)
        : "";

    row.innerHTML = `
        <input type="text" name="harga_kategori[]" 
               class="w-full flex-1 border rounded-md px-2 py-1" 
               placeholder="Masukkan harga (Rp)" 
               value="${formattedHarga}" 
               oninput="formatRupiah(this)" required>

        <div class="flex gap-2 flex-1 kategori-wrapper">
            <select name="kategori_harga[]" class="flex-1 border rounded-md px-2 py-1 kategori-select" required>
                <option value="" disabled ${
                    kategori === "" ? "selected" : ""
                }>Pilih Satuan</option>
                <option value="Bungkus" ${
                    kategori === "Bungkus" ? "selected" : ""
                }>Bungkus</option>
                <option value="Batang" ${
                    kategori === "Batang" ? "selected" : ""
                }>Batang</option>
                <option value="Botol" ${
                    kategori === "Botol" ? "selected" : ""
                }>Botol</option>
                <option value="Slop" ${
                    kategori === "Slop" ? "selected" : ""
                }>Slop</option>
                <option value="Rtg" ${
                    kategori === "Rtg" ? "selected" : ""
                }>Rtg</option>
                <option value="Butir" ${
                    kategori === "Butir" ? "selected" : ""
                }>Butir</option>
                <option value="Dus" ${
                    kategori === "Dus" ? "selected" : ""
                }>Dus</option>
                <option value="Kg" ${
                    kategori === "Kg" ? "selected" : ""
                }>Kg</option>
            </select>
            <button type="button" class="bg-blue-50 border p-2 rounded toggle-edit"
                    onclick="toggleEditKategori(this)">
                <i class="fas fa-edit text-blue-600"></i>
            </button>
        </div>

        <button type="button" onclick="hapusRow(this)" class="bg-red-50 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(row);
}

// Hapus baris harga
function hapusRow(btn) {
    btn.closest(".harga-row").remove();
}

// Format angka jadi Rupiah
function formatRupiah(input) {
    let angka = input.value.replace(/[^,\d]/g, "");
    if (!angka) {
        input.value = "";
        return;
    }
    input.value =
        "Rp " +
        new Intl.NumberFormat("id-ID", {
            minimumFractionDigits: 0,
        }).format(angka);
}


// Kapital huruf pertama
function capitalizeFirstLetter(input) {
    let val = input.value;
    if (val.length > 0) {
        input.value = val.charAt(0).toUpperCase() + val.slice(1);
    }
}

// Ubah dropdown satuan jadi input manual
function convertToInput(button) {
    const wrapper = button.parentElement;
    const select = wrapper.querySelector("select");
    const currentValue = select.value;

    // Buat input text
    const input = document.createElement("input");
    input.type = "text";
    input.className = "p-2 border rounded w-full";
    input.value = currentValue;
    input.placeholder = "Tulis satuan baru";

    // Kalau selesai edit (blur / Enter)
    input.addEventListener("blur", () => {
        saveCustomOption(wrapper, input, select);
    });
    input.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            saveCustomOption(wrapper, input, select);
        }
    });

    wrapper.replaceChild(input, select);
    input.focus();
}

// Simpan custom satuan ke dropdown
function saveCustomOption(wrapper, input, select) {
    const newValue = input.value.trim();
    if (newValue === "") {
        wrapper.replaceChild(select, input);
        return;
    }

    // Cek apakah option sudah ada
    let exists = false;
    [...select.options].forEach((opt) => {
        if (opt.value.toLowerCase() === newValue.toLowerCase()) {
            exists = true;
        }
    });

    // Kalau belum ada → tambahkan option baru
    if (!exists) {
        const newOption = document.createElement("option");
        newOption.value = newValue;
        newOption.textContent = newValue;
        select.appendChild(newOption);
    }

    // Set value ke satuan baru
    select.value = newValue;

    // Replace kembali ke select
    wrapper.replaceChild(select, input);
}
// Edit/Simpan kategori
function toggleEditKategori(btn) {
    const wrapper = btn.closest(".kategori-wrapper");
    const select = wrapper.querySelector(".kategori-select");

    if (select) {
        // Mode edit → ganti select jadi input
        const currentValue = select.value;
        const input = document.createElement("input");
        input.type = "text";
        input.name = "kategori_harga[]";
        input.value = currentValue;
        input.className = "flex-1 border rounded-md px-2 py-1 kategori-input";
        wrapper.replaceChild(input, select);

        btn.innerHTML = '<i class="fas fa-save text-green-600"></i>';
    } else {
        // Mode simpan → ganti input jadi select
        const input = wrapper.querySelector(".kategori-input");
        const newValue = input.value.trim();

        const selectNew = document.createElement("select");
        selectNew.name = "kategori_harga[]";
        selectNew.className = "flex-1 border rounded-md px-2 py-1 kategori-select";

        const options = ["Bungkus", "Batang", "Botol", "Slop", "Rtg", "Butir", "Dus", "Kg"];
        let found = false;

        options.forEach((opt) => {
            const option = document.createElement("option");
            option.value = opt;
            option.textContent = opt;
            if (opt === newValue) {
                option.selected = true;
                found = true;
            }
            selectNew.appendChild(option);
        });

        if (!found && newValue !== "") {
            const option = document.createElement("option");
            option.value = newValue;
            option.textContent = newValue;
            option.selected = true;
            selectNew.appendChild(option);
        }

        wrapper.replaceChild(selectNew, input);

        btn.innerHTML = '<i class="fas fa-edit text-blue-600"></i>';
    }
}


// Saat submit form
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", () => {
            // Bersihin harga biar cuma angka
            document.querySelectorAll("input[name='harga_kategori[]']").forEach((input) => {
                input.value = input.value.replace(/[^0-9]/g, "");
            });

            // Pastikan kategori yang masih input text tetap name="kategori_harga[]"
            document.querySelectorAll(".kategori-input").forEach((input) => {
                input.name = "kategori_harga[]";
            });
        });
    }
});
