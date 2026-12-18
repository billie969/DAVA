/**
 * Komponen Alpine.js Formulir Postmortem
 * Menangani penambahan/penghapusan temuan autopsi fisik & berkas odontogram/DNA dinamis.
 */
export function postmortemForm(initialTemuan = []) {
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
