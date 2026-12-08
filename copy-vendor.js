// Menyalin file dist library dari node_modules ke public/assets/vendor (Zero CDN).
// node_modules tidak dipakai saat runtime, jadi hanya file yang dimuat browser yang disalin.
// Jalankan ulang dengan: npm run copy-vendor
import { copyFileSync, mkdirSync, rmSync } from 'node:fs';
import { basename, dirname, join } from 'node:path';

const VENDOR_DIR = 'public/assets/vendor';

// Format: folder tujuan => daftar file sumber (relatif terhadap node_modules).
const VENDOR_FILES = {
    bootstrap: [
        'bootstrap/dist/css/bootstrap.min.css',
        'bootstrap/dist/js/bootstrap.bundle.min.js',
    ],
    jquery: ['jquery/dist/jquery.min.js'],
    datatables: [
        'datatables.net/js/dataTables.min.js',
        'datatables.net-bs5/js/dataTables.bootstrap5.min.js',
        'datatables.net-bs5/css/dataTables.bootstrap5.min.css',
    ],
    chartjs: ['chart.js/dist/chart.umd.min.js'],
    orgchart: [
        'orgchart/dist/js/jquery.orgchart.min.js',
        'orgchart/dist/css/jquery.orgchart.min.css',
    ],
};

// Folder vendor dihapus dulu agar file versi lama tidak tertinggal.
rmSync(VENDOR_DIR, { recursive: true, force: true });

for (const [library, files] of Object.entries(VENDOR_FILES)) {
    for (const file of files) {
        const source = join('node_modules', file);
        const target = join(VENDOR_DIR, library, basename(file));

        mkdirSync(dirname(target), { recursive: true });
        copyFileSync(source, target);
    }
}
