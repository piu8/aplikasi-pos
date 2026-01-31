import './bootstrap';

import Alpine from 'alpinejs';

import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';


document.addEventListener('DOMContentLoaded', () => {

    if (document.querySelector('#supplierTable')) {
        new DataTable('#supplierTable', {
            columnDefs: [
                { width: '140px', targets: [0] },   // No Supplier
                { width: '200px', targets: [1] },   // Nama PIC
                { width: null, targets: [2], orderable: false },       // Alamat — null = isi sisa ruang
                { width: '160px', targets: [3], orderable: false }  // Aksi
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: { previous: "Sebelumnya", next: "Berikutnya" }
            }
        });
    }

    if (document.querySelector('#barangTable')) {
        new DataTable('#barangTable', {
            columnDefs: [
                { orderable: false, targets: 6 } // kolom Aksi
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    }

    if (document.querySelector('#pembelianTable')) {
        new DataTable('#pembelianTable', {
            order: [[1, 'desc']], // urutkan berdasarkan tanggal
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    }

    if (document.querySelector('#penjualanTable')) {
        new DataTable('#penjualanTable', {
            order: [[1, 'desc']], // urutkan berdasarkan tanggal
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    }

});

window.Alpine = Alpine;

Alpine.start();


