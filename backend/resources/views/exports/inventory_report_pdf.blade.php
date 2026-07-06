<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris</title>
    <style>
        @page { margin: 40px 40px 60px 40px; }
        body { font-family: sans-serif; font-size: 12px; color: #000; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .bg-blue { background-color: #1e3a8a; color: #ffffff; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-data th, .table-data td { border: 1px solid #000000; padding: 5px; vertical-align: middle; }
        .table-data th { padding: 8px 5px; } /* Added padding for table header */
        .title { font-size: 20px; font-weight: bold; margin-bottom: 5px; }
        .subtitle { font-size: 12px; margin-bottom: 20px; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .info-table td { padding: 3px 0; }
        .info-label { width: 150px; }
        
        /* Footer fixed for DOMPDF */
        footer {
            position: fixed; 
            bottom: -40px; 
            left: 0px; 
            right: 0px;
            height: 30px; 
            font-size: 10px;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
        .footer-table { width: 100%; }
        .footer-table td { padding: 0; vertical-align: top; }
        .page-number:after { content: "Halaman " counter(page) " / " counter(pages); }
    </style>
</head>
<body>
    <footer>
        <table class="footer-table">
            <tr>
                <td style="text-align: left; width: 33%;">
                    Dicetak oleh: {{ auth()->check() ? auth()->user()->name : 'Sistem' }}
                </td>
                <td style="text-align: center; width: 33%;">
                    Tanggal Cetak: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }} WIB
                </td>
                <td style="text-align: right; width: 33%;" class="page-number"></td>
            </tr>
        </table>
    </footer>

    <div class="text-center">
        <div class="title">LAPORAN INVENTARIS</div>
        <div class="subtitle">Tanggal Dihasilkan: {{ $generatedAt }}</div>
    </div>

    <table class="info-table">
        <tr>
            <td colspan="2" class="text-bold">Filter yang Digunakan:</td>
        </tr>
        <tr>
            <td class="info-label">Pencarian</td>
            <td>{{ empty($filters['search']) ? 'Semua' : $filters['search'] }}</td>
        </tr>
        <tr>
            <td>Status Penugasan</td>
            <td>{{ empty($filters['assignment_status']) ? 'Semua' : ucfirst($filters['assignment_status']) }}</td>
        </tr>
        <tr>
            <td>Periode Pembelian</td>
            <td>
                {{ empty($filters['purchase_date_start']) ? 'Awal' : $filters['purchase_date_start'] }}
                s.d.
                {{ empty($filters['purchase_date_end']) ? 'Sekarang' : $filters['purchase_date_end'] }}
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td colspan="2" class="text-bold">Ringkasan:</td>
        </tr>
        <tr>
            <td class="info-label">Total Items</td>
            <td>{{ $summary['total_items'] }}</td>
        </tr>
        <tr>
            <td>Total Nilai</td>
            <td>Rp{{ number_format($summary['total_value'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Ditugaskan</td>
            <td>{{ $summary['total_assigned'] }}</td>
        </tr>
        <tr>
            <td>Belum Ditugaskan</td>
            <td>{{ $summary['total_unassigned'] }}</td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th class="bg-blue">No</th>
                <th class="bg-blue">Kode</th>
                <th class="bg-blue">Nama Barang</th>
                <th class="bg-blue">Kategori</th>
                <th class="bg-blue">Status</th>
                <th class="bg-blue text-center">Qty</th>
                <th class="bg-blue">Ditugaskan Ke</th>
                <th class="bg-blue text-center">Tgl Beli</th>
                <th class="bg-blue">Harga Beli</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventories as $index => $inventory)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $inventory->code }}</td>
                <td>{{ $inventory->name }}</td>
                <td>{{ $inventory->category ? $inventory->category->name : '-' }}</td>
                <td>{{ $inventory->inventoryStatus ? $inventory->inventoryStatus->name : '-' }}</td>
                <td class="text-center">{{ $inventory->quantity }}</td>
                <td>{{ $inventory->member ? $inventory->member->name . ' (' . ($inventory->member->department ? $inventory->member->department->name : '-') . ')' : '-' }}</td>
                <td class="text-center">{{ $inventory->purchase_date ? \Carbon\Carbon::parse($inventory->purchase_date)->format('Y-m-d') : '-' }}</td>
                <td>Rp{{ number_format($inventory->purchase_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
