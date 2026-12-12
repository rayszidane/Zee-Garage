<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Cabang - Zee Garage</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 20px;
        }
        .header {
            border-bottom: 3px solid #ffc107;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #111827;
        }
        .brand span {
            background-color: #ffc107;
            color: #000;
            padding: 2px 8px;
            border-radius: 3px;
            margin-right: 6px;
        }
        .subtitle {
            font-size: 11px;
            color: #475569;
            margin-top: 4px;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 10px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #18181b;
            color: #ffc107;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .badge-aktif {
            background-color: #dcfce7;
            color: #166534;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-nonaktif {
            background-color: #e2e8f0;
            color: #475569;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">
            <span>ZEE</span> {{ strtoupper($profile->nama_perusahaan ?? 'ZEE GARAGE') }} — LAPORAN DATA CABANG
        </div>
        <div class="subtitle">
            {{ $profile->alamat ?? 'Jl. BSD Grand Boulevard Kav. Commercial No. 01, BSD City' }} | Telp: {{ $profile->telepon ?? '+62 811-9876-001' }} | Email: {{ $profile->email ?? 'cs@zeegarage.co.id' }}
        </div>
    </div>

    <div class="meta">
        <strong>Total Cabang Terdaftar:</strong> {{ $garages->count() }} Cabang &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Dicetak pada:</strong> {{ $printedAt }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 145px;">Nama Cabang</th>
                <th style="width: 95px;">Kota</th>
                <th>Alamat Lengkap</th>
                <th style="width: 90px;">Telepon</th>
                <th style="width: 105px;">Jam Operasional</th>
                <th style="width: 135px;">Spesialisasi</th>
                <th style="width: 55px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($garages as $index => $garage)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $garage->nama_cabang }}</strong></td>
                    <td>{{ $garage->kota }}</td>
                    <td>{{ $garage->alamat }}</td>
                    <td>{{ $garage->telepon }}</td>
                    <td>{{ $garage->jam_operasional }}</td>
                    <td>{{ $garage->spesialisasi }}</td>
                    <td>
                        <span class="{{ $garage->status === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                            {{ $garage->status }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dokumen resmi dihasilkan oleh Sistem Informasi Company Profile {{ $profile->nama_perusahaan ?? 'Zee Garage' }}.
    </div>
</body>
</html>
