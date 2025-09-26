// // =======================
// // File: admin-produk-form.js
// // Dipakai di halaman CREATE & EDIT produk
// // =======================
// console.log("admin-produk-form.js loaded");

// // =======================
// // Tambah baris harga & kategori
// // =======================
// function tambahHargaKategoriRow(harga = "", kategori = "") {
//     const container = document.getElementById("hargaKategoriContainer");
//     const row = document.createElement("div");
//     row.className =
//         "harga-row grid grid-cols-1 sm:grid-cols-3 gap-3 items-center bg-white p-3 rounded-lg shadow-sm border border-gray-200";

//     // Format harga jadi Rupiah kalau ada nilai
//     let formattedHarga = harga
//         ? new Intl.NumberFormat("id-ID", {
//               style: "currency",
//               currency: "IDR",
//               minimumFractionDigits: 0,
//           }).format(harga)
//         : "";

//     // Isi row
//     row.innerHTML = `
//         <input type="text" name="harga_kategori[]" 
//                class="w-full flex-1 border rounded-md px-2 py-1" 
//                placeholder="Masukkan harga (Rp)" 
//                value="${formattedHarga}" 
//                oninput="formatRupiah(this)" required>

//         <div class="flex gap-2 flex-1 kategori-wrapper">
//             <select name="kategori_harga[]" class="flex-1 border rounded-md px-2 py-1 kategori-select" required>
//                 <option value="" disabled ${
//                     kategori === "" ? "selected" : ""
//                 }>Pilih Satuan</option>
//                 ${buatOptionSatuan(kategori)}
//             </select>
//             <button type="button" class="bg-blue-50 border p-2 rounded toggle-edit"
//                     onclick="toggleEditKategori(this)">
//                 <i class="fas fa-edit text-blue-600"></i>
//             </button>
//         </div>

//         <button type="button" onclick="hapusRow(this)" 
//                 class="bg-red-50 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100">
//             <i class="fas fa-trash"></i>
//         </button>
//     `;

//     container.appendChild(row);
// }

// // =======================
// // Generate option satuan
// // =======================
// function buatOptionSatuan(selected = "") {
//     const options = [
//         "Bungkus",
//         "Batang",
//         "Botol",
//         "Slop",
//         "Rtg",
//         "Butir",
//         "Dus",
//         "Kg",
//     ];
//     return options
//         .map(
//             (opt) =>
//                 `<option value="${opt}" ${
//                     selected === opt ? "selected" : ""
//                 }>${opt}</option>`
//         )
//         .join("");
// }

// // =======================
// // Hapus baris harga
// // =======================
// function hapusRow(btn) {
//     btn.closest(".harga-row").remove();
// }

// // =======================
// // Format angka jadi Rupiah
// // =======================
// function formatRupiah(input) {
//     let angka = input.value.replace(/[^,\d]/g, "");
//     if (!angka) {
//         input.value = "";
//         return;
//     }
//     input.value =
//         "Rp " +
//         new Intl.NumberFormat("id-ID", {
//             minimumFractionDigits: 0,
//         }).format(angka);
// }

// // =======================
// // Ubah dropdown satuan jadi input custom
// // =======================
// function toggleEditKategori(btn) {
//     const wrapper = btn.closest(".kategori-wrapper");
//     const select = wrapper.querySelector(".kategori-select");
//     const input = wrapper.querySelector(".kategori-input");

//     if (select) {
//         // Mode edit → ganti select jadi input
//         const currentValue = select.value;
//         const newInput = document.createElement("input");
//         newInput.type = "text";
//         newInput.name = "kategori_harga[]";
//         newInput.value = currentValue;
//         newInput.className =
//             "flex-1 border rounded-md px-2 py-1 kategori-input";

//         wrapper.replaceChild(newInput, select);
//         btn.innerHTML = '<i class="fas fa-save text-green-600"></i>';
//     } else if (input) {
//         // Mode simpan → ganti input jadi select
//         const newValue = input.value.trim();
//         const newSelect = document.createElement("select");
//         newSelect.name = "kategori_harga[]";
//         newSelect.className =
//             "flex-1 border rounded-md px-2 py-1 kategori-select";

//         // Tambah opsi default + opsi bawaan
//         newSelect.innerHTML =
//             `<option value="" disabled>Pilih Satuan</option>` +
//             buatOptionSatuan(newValue);

//         // Kalau nilai baru belum ada → tambahkan
//         if (
//             newValue &&
//             ![...newSelect.options].some((opt) => opt.value === newValue)
//         ) {
//             const option = document.createElement("option");
//             option.value = newValue;
//             option.textContent = newValue;
//             option.selected = true;
//             newSelect.appendChild(option);
//         } else {
//             newSelect.value = newValue || "";
//         }

//         wrapper.replaceChild(newSelect, input);
//         btn.innerHTML = '<i class="fas fa-edit text-blue-600"></i>';
//     }
// }

// // =======================
// // Saat submit form → bersihkan harga & pastikan kategori beres
// // =======================
// document.addEventListener("DOMContentLoaded", () => {
//     const form = document.querySelector("form");
//     if (form) {
//         form.addEventListener("submit", () => {
//             // Bersihin harga biar cuma angka
//             document
//                 .querySelectorAll("input[name='harga_kategori[]']")
//                 .forEach((input) => {
//                     input.value = input.value.replace(/[^0-9]/g, "");
//                 });

//             // Pastikan kategori yang masih input text tetap name="kategori_harga[]"
//             document.querySelectorAll(".kategori-input").forEach((input) => {
//                 input.name = "kategori_harga[]";
//             });
//         });
//     }
// });
