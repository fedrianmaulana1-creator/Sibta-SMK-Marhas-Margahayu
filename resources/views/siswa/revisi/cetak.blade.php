<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Bimbingan Tugas Akhir - {{ $siswa->name }}</title>
    <style>
        @page { size: A4 portrait; margin: 18mm 15mm; }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            font-size: 11pt;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .no-print {
            background: #1e293b;
            color: #fff;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: sans-serif;
            font-size: 12px;
            margin-bottom: 16px;
        }
        .btn-print {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        @media print {
            .no-print { display: none !important; }
        }
        .kop {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }
        .kop h2 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop h1 {
            margin: 2px 0;
            font-size: 16pt;
            text-transform: uppercase;
        }
        .kop p {
            margin: 0;
            font-size: 9.5pt;
            color: #374151;
        }
        .judul-dokumen {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            text-decoration: underline;
            margin: 14px 0;
            text-transform: uppercase;
        }
        .identitas {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10.5pt;
        }
        .identitas td {
            padding: 3px 4px;
            vertical-align: top;
        }
        .identitas td.label {
            width: 165px;
            font-weight: bold;
        }
        .identitas td.sep {
            width: 12px;
        }
        .tabel-log {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 10pt;
        }
        .tabel-log th, .tabel-log td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }
        .tabel-log th {
            background-color: #f3f4f6;
            text-align: center;
            font-weight: bold;
        }
        .ttd-wrap {
            width: 100%;
            margin-top: 28px;
            border-collapse: collapse;
            font-size: 10.5pt;
        }
        .ttd-wrap td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .ttd-space {
            height: 60px;
        }
    </style>
</head>
<body>

    <div class="no-print">
        <span>Pratinjau Kartu Bimbingan Tugas Akhir (Siap Simpan sebagai PDF)</span>
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <!-- Kop Sekolah -->
    <div class="kop">
        <h2>Yayasan Pendidikan Marhas Hasanah</h2>
        <h1>SMK Marhas Margahayu</h1>
        <p>Jl. Terusan Kopo No. 385/299, Margahayu, Kabupaten Bandung, Jawa Barat</p>
    </div>

    <div class="judul-dokumen">Kartu Kendali Bimbingan Tugas Akhir</div>

    <!-- Identitas Siswa -->
    <table class="identitas">
        <tr>
            <td class="label">Nama Siswa</td>
            <td class="sep">:</td>
            <td>{{ $siswa->name }}</td>
        </tr>
        <tr>
            <td class="label">NIS</td>
            <td class="sep">:</td>
            <td>{{ $siswa->nis_nip ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Kelas / Jurusan</td>
            <td class="sep">:</td>
            <td>{{ $siswa->kelas ?? '-' }} / {{ $siswa->jurusan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Guru Pembimbing</td>
            <td class="sep">:</td>
            <td>{{ $guruPembimbing->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Judul Tugas Akhir</td>
            <td class="sep">:</td>
            <td>{{ $judulTa->judul ?? 'Belum ditetapkan' }}</td>
        </tr>
    </table>

    <!-- Tabel Riwayat Bimbingan -->
    <table class="tabel-log">
        <thead>
            <tr>
                <th style="width: 32px;">No</th>
                <th style="width: 95px;">Tanggal</th>
                <th style="width: 105px;">Bab / Tahapan</th>
                <th>Catatan Evaluasi &amp; Revisi Pembimbing</th>
                <th style="width: 95px;">Status</th>
                <th style="width: 80px;">Paraf</th>
            </tr>
        </thead>
        <tbody>
            @forelse($revisiList as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td style="text-align: center;">
                        {{ $item->tanggal_bimbingan ? \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d/m/Y') : '-' }}
                    </td>
                    <td>{{ $item->bab_bimbingan ?? '-' }}</td>
                    <td>{{ $item->catatan_guru ?? $item->catatan ?? '-' }}</td>
                    <td style="text-align: center;">{{ ucfirst(str_replace('_', ' ', $item->status ?? 'Selesai')) }}</td>
                    <td></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 16px;">Belum ada catatan bimbingan yang tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <table class="ttd-wrap">
        <tr>
            <td>
                Mengetahui,<br>
                Ketua Kompetensi Keahlian
                <div class="ttd-space"></div>
                <strong>( ........................................ )</strong>
            </td>
            <td>
                Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                Guru Pembimbing Tugas Akhir
                <div class="ttd-space"></div>
                <strong><u>{{ $guruPembimbing->name ?? '........................................' }}</u></strong><br>
                NIP. {{ $guruPembimbing->nis_nip ?? '-' }}
            </td>
        </tr>
    </table>

</body>
</html>