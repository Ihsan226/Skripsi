/**
 * Dimsum Yummyy — Export Utility v2
 * Print / PDF (print dialog) + Excel (SheetJS dengan styling)
 */

/* ─────────────────────────────────────────────
   Helpers
───────────────────────────────────────────── */
function _getPageTitle() {
    const h = document.querySelector('#printArea h3, #printArea h4, h3, h2');
    return h ? h.textContent.trim() : document.title.split(' - ')[0];
}

function _today() {
    const d = new Date();
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
}

function _getFilterInfo() {
    const awal   = document.querySelector('[name="tanggal_awal"]')?.value;
    const akhir  = document.querySelector('[name="tanggal_akhir"]')?.value;
    const search = document.querySelector('[name="search"], [name="akun"]')?.value;
    const parts  = [];
    if (awal)   parts.push('Dari: ' + awal);
    if (akhir)  parts.push('Sampai: ' + akhir);
    if (search) parts.push('Filter: ' + search);
    return parts.join('   |   ');
}

/* ─────────────────────────────────────────────
   PRINT HEADER — Sisipkan ke DOM sebelum print,
   hapus sesudah selesai
───────────────────────────────────────────── */
function _injectPrintHeader() {
    const existing = document.getElementById('_dynPrintHeader');
    if (existing) existing.remove();

    const filterInfo = _getFilterInfo();
    const el = document.createElement('div');
    el.id = '_dynPrintHeader';
    el.innerHTML = `
        <div style="display:flex;align-items:center;justify-content:space-between;
                    border-bottom:2px solid #1f4acc;padding-bottom:12px;margin-bottom:20px;">
            <div>
                <div style="font-size:20pt;font-weight:800;color:#1f4acc;letter-spacing:1px;">
                    Dimsum Yummyy
                </div>
                <div style="font-size:9pt;color:#64748b;margin-top:2px;">
                    Sistem Pencatatan Keuangan
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:14pt;font-weight:700;color:#0f172a;">${_getPageTitle()}</div>
                <div style="font-size:9pt;color:#64748b;margin-top:2px;">Dicetak: ${_today()}</div>
                ${filterInfo ? `<div style="font-size:8pt;color:#94a3b8;margin-top:2px;">${filterInfo}</div>` : ''}
            </div>
        </div>`;
    const area = document.getElementById('printArea');
    if (area) area.insertBefore(el, area.firstChild);
    return el;
}

/* ─────────────────────────────────────────────
   PRINT
───────────────────────────────────────────── */
function doExportPrint() {
    const hdr = _injectPrintHeader();
    window.print();
    setTimeout(() => hdr.remove(), 1500);
}

/* ─────────────────────────────────────────────
   PDF — sama seperti print, browser menyimpan PDF
───────────────────────────────────────────── */
function doExportPDF() {
    const tip = document.getElementById('pdfTip');
    if (tip) {
        tip.classList.remove('d-none');
        setTimeout(() => tip.classList.add('d-none'), 4000);
    }
    const hdr = _injectPrintHeader();
    setTimeout(() => {
        window.print();
        setTimeout(() => hdr.remove(), 2000);
    }, 350);
}

/* ─────────────────────────────────────────────
   EXCEL — SheetJS dengan styling manual
───────────────────────────────────────────── */
function doExportExcel(filename) {
    if (typeof XLSX === 'undefined') {
        alert('Library SheetJS belum dimuat. Periksa koneksi internet.');
        return;
    }

    filename = filename || 'laporan';
    const area   = document.getElementById('printArea');
    const tables = area
        ? area.querySelectorAll('table')
        : document.querySelectorAll('table');

    if (!tables.length) {
        alert('Tidak ada tabel yang dapat diekspor.');
        return;
    }

    const wb        = XLSX.utils.book_new();
    const pageTitle = _getPageTitle();
    const today     = _today();
    const filterTxt = _getFilterInfo();

    /* Warna tema */
    const COLOR_HEADER_BG  = '1F4ACC'; // biru navy
    const COLOR_HEADER_FG  = 'FFFFFF';
    const COLOR_FOOTER_BG  = 'E8F0FE';
    const COLOR_FOOTER_FG  = '1F4ACC';
    const COLOR_EVEN_ROW   = 'F8FAFF';
    const COLOR_BORDER     = 'CBD5E1';
    const COLOR_TITLE_FG   = '0F172A';
    const COLOR_META_FG    = '64748B';
    const COLOR_POSITIVE   = '198754';
    const COLOR_NEGATIVE   = 'DC3545';

    const borderThin = {
        top:    { style: 'thin', color: { rgb: COLOR_BORDER } },
        bottom: { style: 'thin', color: { rgb: COLOR_BORDER } },
        left:   { style: 'thin', color: { rgb: COLOR_BORDER } },
        right:  { style: 'thin', color: { rgb: COLOR_BORDER } },
    };

    const fontBase = { name: 'Calibri', sz: 11 };
    const fontBold = { name: 'Calibri', sz: 11, bold: true };
    const fontTitle = { name: 'Calibri', sz: 16, bold: true, color: { rgb: COLOR_TITLE_FG } };
    const fontSubtitle = { name: 'Calibri', sz: 10, color: { rgb: COLOR_META_FG } };
    const fontHeader = { name: 'Calibri', sz: 11, bold: true, color: { rgb: COLOR_HEADER_FG } };
    const fontFooter = { name: 'Calibri', sz: 11, bold: true, color: { rgb: COLOR_FOOTER_FG } };

    tables.forEach(function (tbl, idx) {
        /* ── Nama sheet ── */
        let sheetName = 'Data ' + (idx + 1);
        const headingEl = tbl.closest('.card, .tab-pane')
            ?.querySelector('h5, h6');
        if (headingEl) {
            sheetName = headingEl.textContent.trim()
                .replace(/[:\\/?*\[\]]/g, '')
                .substring(0, 28);
        }

        /* ── Baca isi tabel HTML ── */
        const rows   = Array.from(tbl.querySelectorAll('tr'));
        const numCols = Math.max(...rows.map(r =>
            Array.from(r.cells).reduce((s, c) => s + (c.colSpan || 1), 0)
        ));

        /* Baris metadata di atas tabel */
        const META_ROWS = 5; // judul, subtitle, filter, kosong, kosong
        const aoa = []; // array-of-arrays untuk XLSX

        /* ── Baris metadata ── */
        aoa.push([pageTitle]);       // row 1: judul
        aoa.push(['Dimsum Yummyy — Sistem Pencatatan Keuangan']);
        aoa.push(['Dicetak: ' + today]);
        aoa.push([filterTxt || '']);
        aoa.push(['']);              // spasi

        /* ── Data dari tabel ── */
        rows.forEach(row => {
            const cells = Array.from(row.cells);
            const rowData = [];
            cells.forEach(cell => {
                const txt = cell.textContent.trim().replace(/\s+/g, ' ');
                // Coba parse angka rupiah
                const num = _parseRupiah(txt);
                rowData.push(num !== null ? num : txt);
                // Isi colspan
                for (let s = 1; s < (cell.colSpan || 1); s++) rowData.push('');
            });
            aoa.push(rowData);
        });

        /* ── Buat worksheet ── */
        const ws = XLSX.utils.aoa_to_sheet(aoa);

        /* ── Lebar kolom otomatis ── */
        const colWidths = Array(numCols).fill(0);
        aoa.forEach(row => {
            (row || []).forEach((cell, ci) => {
                const len = String(cell || '').length;
                if (len > colWidths[ci]) colWidths[ci] = len;
            });
        });
        ws['!cols'] = colWidths.map(w => ({ wch: Math.max(Math.min(w + 4, 50), 10) }));

        /* ── Merge sel judul ── */
        ws['!merges'] = ws['!merges'] || [];
        for (let r = 0; r < META_ROWS - 1; r++) {
            ws['!merges'].push({ s: { r, c: 0 }, e: { r, c: numCols - 1 } });
        }

        /* ── Styling manual per sel ── */
        const range = XLSX.utils.decode_range(ws['!ref'] || 'A1');

        for (let R = range.s.r; R <= range.e.r; R++) {
            for (let C = range.s.c; C <= range.e.c; C++) {
                const addr = XLSX.utils.encode_cell({ r: R, c: C });
                if (!ws[addr]) ws[addr] = { t: 's', v: '' };

                const cell = ws[addr];
                cell.s = cell.s || {};

                const isMetaTitle    = R === 0;
                const isMetaSubtitle = R === 1 || R === 2 || R === 3;
                const isDataRow      = R >= META_ROWS;
                const dataRowIdx     = R - META_ROWS; // 0-based

                /* Identifikasi thead / tfoot dari baris tabel */
                let isThead = false, isTfoot = false;
                if (isDataRow && dataRowIdx < rows.length) {
                    const tr = rows[dataRowIdx];
                    isThead = tr.closest('thead') !== null;
                    isTfoot = tr.closest('tfoot') !== null;
                }

                if (isMetaTitle) {
                    cell.s = {
                        font: fontTitle,
                        alignment: { horizontal: 'left', vertical: 'center' },
                    };
                } else if (isMetaSubtitle) {
                    cell.s = {
                        font: fontSubtitle,
                        alignment: { horizontal: 'left', vertical: 'center' },
                    };
                } else if (isThead) {
                    cell.s = {
                        font: fontHeader,
                        fill: { patternType: 'solid', fgColor: { rgb: COLOR_HEADER_BG } },
                        alignment: { horizontal: 'center', vertical: 'center', wrapText: true },
                        border: borderThin,
                    };
                } else if (isTfoot) {
                    cell.s = {
                        font: fontFooter,
                        fill: { patternType: 'solid', fgColor: { rgb: COLOR_FOOTER_BG } },
                        alignment: { horizontal: C === 0 ? 'left' : 'right', vertical: 'center' },
                        border: borderThin,
                    };
                } else if (isDataRow) {
                    const isEven = dataRowIdx % 2 === 0;
                    /* Deteksi angka positif/negatif untuk warna */
                    const val = cell.v;
                    let fontColor = '0F172A';
                    if (typeof val === 'number') {
                        if (val > 0) fontColor = COLOR_POSITIVE;
                        if (val < 0) fontColor = COLOR_NEGATIVE;
                    }

                    cell.s = {
                        font: { ...fontBase, color: { rgb: fontColor } },
                        fill: isEven
                            ? { patternType: 'solid', fgColor: { rgb: COLOR_EVEN_ROW } }
                            : { patternType: 'solid', fgColor: { rgb: 'FFFFFF' } },
                        alignment: {
                            horizontal: (typeof val === 'number') ? 'right' : 'left',
                            vertical: 'center',
                            wrapText: false,
                        },
                        border: borderThin,
                    };

                    /* Format number sebagai Rupiah */
                    if (typeof val === 'number') {
                        cell.z = '"Rp "#,##0';
                    }
                }
            }
        }

        /* Tinggi baris metadata */
        ws['!rows'] = ws['!rows'] || [];
        ws['!rows'][0] = { hpt: 28 }; // judul
        ws['!rows'][1] = { hpt: 16 };
        ws['!rows'][2] = { hpt: 14 };
        ws['!rows'][3] = { hpt: 13 };

        /* Freeze pane di bawah baris header tabel */
        ws['!freeze'] = { xSplit: 0, ySplit: META_ROWS + 1, topLeftCell: 'A' + (META_ROWS + 2) };

        XLSX.utils.book_append_sheet(wb, ws, sheetName || ('Sheet' + (idx + 1)));
    });

    XLSX.writeFile(wb, filename + '.xlsx');
}

/* ─────────────────────────────────────────────
   Helper: parse teks "Rp 1.234.000" → number
───────────────────────────────────────────── */
function _parseRupiah(str) {
    if (!str || typeof str !== 'string') return null;
    const cleaned = str.replace(/Rp\s*/i, '').replace(/\./g, '').replace(',', '.').trim();
    if (cleaned === '-' || cleaned === '') return null;
    const num = parseFloat(cleaned);
    return isNaN(num) ? null : num;
}
