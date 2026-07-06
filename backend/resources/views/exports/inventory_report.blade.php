<table>
    <tr>
        <td colspan="9" style="font-weight: bold; font-size: 20px; text-align: center; vertical-align: middle;">LAPORAN INVENTARIS</td>
    </tr>
    <tr>
        <td colspan="9" style="text-align: center; vertical-align: middle;">Tanggal Dihasilkan: {{ $generatedAt }}</td>
    </tr>
    <tr>
        <td colspan="9"></td>
    </tr>
    
    <!-- Filter Info -->
    <tr>
        <td style="font-weight:bold;">Filter yang Digunakan:</td>
    </tr>

    <tr>
        <td>Pencarian</td>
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
    <tr></tr>

    <!-- Ringkasan -->

    <tr>
        <td style="font-weight:bold;">Ringkasan:</td>
    </tr>

    <tr>
        <td>Total Items</td>
        <td>{{ $summary['total_items'] }}</td>
    </tr>

    <tr>
        <td>Total Nilai</td>
        <td>{{ $summary['total_value'] }}</td>
    </tr>

    <tr>
        <td>Ditugaskan</td>
        <td>{{ $summary['total_assigned'] }}</td>
    </tr>

    <tr>
        <td>Belum Ditugaskan</td>
        <td>{{ $summary['total_unassigned'] }}</td>
    </tr>

    <tr></tr>

    <!-- Table Header -->
    <tr>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">No</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Kode</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Nama Barang</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Kategori</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Status</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Qty</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Ditugaskan Ke</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Tgl Beli</th>
        <th style="font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle; background-color: #1e3a8a; color: #ffffff;">Harga Beli</th>
    </tr>

    <!-- Table Body -->
    @foreach($inventories as $index => $inventory)
    <tr>
        <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">{{ $index + 1 }}</td>
        <td style="border: 1px solid #000000; vertical-align: middle;">{{ $inventory->code }}</td>
        <td style="border: 1px solid #000000; vertical-align: middle;">{{ $inventory->name }}</td>
        <td style="border: 1px solid #000000; vertical-align: middle;">{{ $inventory->category ? $inventory->category->name : '-' }}</td>
        <td style="border: 1px solid #000000; vertical-align: middle;">{{ $inventory->inventoryStatus ? $inventory->inventoryStatus->name : '-' }}</td>
        <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">{{ $inventory->quantity }}</td>
        <td style="border: 1px solid #000000; vertical-align: middle;">{{ $inventory->member ? $inventory->member->name . ' (' . ($inventory->member->department ? $inventory->member->department->name : '-') . ')' : '-' }}</td>
        <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">{{ $inventory->purchase_date ? \Carbon\Carbon::parse($inventory->purchase_date)->format('Y-m-d') : '-' }}</td>
        <td style="border: 1px solid #000000; vertical-align: middle;">{{ $inventory->purchase_price }}</td>
    </tr>
    @endforeach
</table>
