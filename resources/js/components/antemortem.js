/**
 * Komponen Alpine.js Formulir Antemortem
 * Menangani penambahan/penghapusan ciri khusus fisik & dokumen pendukung secara dinamis.
 */
export function antemortemForm(initialCiri = []) {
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
