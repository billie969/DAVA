/**
 * Sistem Informasi DAVA - Standalone Client JavaScript
 * public/js/dava-app.js
 * 
 * Berkas ini menyediakan implementasi logika Alpine.js secara modular
 * untuk Antemortem, Postmortem, Rekonsiliasi, dan Otentikasi Demo.
 */

// 1. Komponen Antemortem
function antemortemForm(initialCiri = []) {
    return {
        ciriKhususList: Array.isArray(initialCiri) ? initialCiri : [],
        dokumenList: [],
        tambahCiriKhusus() {
            this.ciriKhususList.push({
                kategori: 'Tanda Lahir / Tahi Lalat',
                lokasi: '',
                deskripsi: ''
            });
        },
        hapusCiriKhusus(index) {
            if (this.ciriKhususList.length > 0) {
                this.ciriKhususList.splice(index, 1);
            }
        },
        tambahDokumen() {
            this.dokumenList.push({
                jenis: 'foto_wajah_korban',
                judul: ''
            });
        },
        hapusDokumen(index) {
            if (this.dokumenList.length > 0) {
                this.dokumenList.splice(index, 1);
            }
        }
    };
}

// 2. Komponen Postmortem
function postmortemForm(initialTemuan = []) {
    return {
        temuanMedisList: Array.isArray(initialTemuan) ? initialTemuan : [],
        dokumenList: [],
        tambahTemuan() {
            this.temuanMedisList.push({
                kategori: 'Trauma / Luka',
                lokasi: '',
                deskripsi: ''
            });
        },
        hapusTemuan(index) {
            if (this.temuanMedisList.length > 0) {
                this.temuanMedisList.splice(index, 1);
            }
        },
        tambahDokumen() {
            this.dokumenList.push({
                jenis: 'foto_jenazah',
                judul: ''
            });
        },
        hapusDokumen(index) {
            if (this.dokumenList.length > 0) {
                this.dokumenList.splice(index, 1);
            }
        }
    };
}

// 3. Komponen Matriks Rekonsiliasi
function rekonsiliasiMatrix(initialItems = []) {
    return {
        searchQuery: '',
        statusFilter: 'semua',
        minScore: 0,
        modalOpen: false,
        activeItem: null,

        items: Array.isArray(initialItems) ? initialItems : [],

        get filteredData() {
            return this.items.filter(item => {
                const query = this.searchQuery.toLowerCase().trim();
                const matchQuery = !query || 
                    item.nomor_rekonsiliasi.toLowerCase().includes(query) ||
                    item.nama_korban.toLowerCase().includes(query) ||
                    item.kode_antemortem.toLowerCase().includes(query) ||
                    item.kode_postmortem.toLowerCase().includes(query) ||
                    item.nomor_jenazah.toLowerCase().includes(query);

                const matchStatus = this.statusFilter === 'semua' || item.status_kecocokan === this.statusFilter;
                const matchScore = parseFloat(item.skor_kecocokan) >= parseFloat(this.minScore);

                return matchQuery && matchStatus && matchScore;
            });
        },

        formatStatus(status) {
            switch(status) {
                case 'teridentifikasi_terkonfirmasi': return 'Teridentifikasi';
                case 'kemungkinan_cocok': return 'Kemungkinan Cocok';
                case 'meragukan': return 'Meragukan';
                case 'bukan_kecocokan': return 'Bukan Kecocokan';
                default: return status;
            }
        },

        bukaModalKomparasi(item) {
            this.activeItem = item;
            this.modalOpen = true;
        }
    };
}

// 4. Komponen Login Demo
function loginDemo() {
    return {
        email: 'admin@dava.go.id',
        password: 'password123',
        selectRole(userEmail, userPass) {
            this.email = userEmail;
            this.password = userPass;
        }
    };
}

// Registrasi global ke objek window
window.antemortemForm = antemortemForm;
window.postmortemForm = postmortemForm;
window.rekonsiliasiMatrix = rekonsiliasiMatrix;
window.loginDemo = loginDemo;

// Daftarkan ke Alpine.js saat inisialisasi
document.addEventListener('alpine:init', () => {
    if (window.Alpine) {
        window.Alpine.data('antemortemForm', antemortemForm);
        window.Alpine.data('postmortemForm', postmortemForm);
        window.Alpine.data('rekonsiliasiMatrix', rekonsiliasiMatrix);
        window.Alpine.data('loginDemo', loginDemo);
    }
});
