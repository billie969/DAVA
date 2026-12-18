/**
 * Komponen Alpine.js Matriks Rekonsiliasi DVI
 * Menangani pencarian live, filter status, threshold skor kecocokan desimal, dan modal komparasi side-by-side.
 */
export function rekonsiliasiMatrix(initialItems = []) {
    return {
        searchQuery: '',
        statusFilter: 'semua',
        minScore: 0,
        modalOpen: false,
        activeItem: null,

        // Data rekonsiliasi AM vs PM dari database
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
