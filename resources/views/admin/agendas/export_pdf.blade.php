<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Agenda</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }
        .header {
            width: 100%;
            margin-bottom: 10px;
        }
        .header td {
            vertical-align: middle;
        }
        .logo {
            width: 70px;
        }
        .title {
            text-align: center;
        }
        h2, h3 {
            margin: 4px 0;
        }
        .filter {
            font-size: 10px;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
        }
        th {
            background-color: #f0f0f0;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            width: 100%;
            margin-top: 40px;
        }
        .ttd {
            width: 30%;
            text-align: center;
            float: right;
        }
    </style>
</head>
<body>

    {{-- ================= HEADER ================= --}}
    <table width="100%">
        <tr>
            <td width="15%">
                <img src="{{ public_path('images/logo-ki-kalsel.png') }}" width="70">
            </td>
            <td align="center">
                <h2>KOMISI INFORMASI</h2>
                <h3>PROVINSI KALIMANTAN SELATAN</h3>

                <small>
                    @if ($filterInfo['tanggal'])
                        Tanggal:
                        {{ \Carbon\Carbon::parse($filterInfo['tanggal'])->format('d M Y') }}
                    @elseif ($filterInfo['bulan'] && $filterInfo['tahun'])
                        Bulan:
                        {{ \Carbon\Carbon::create()->month($filterInfo['bulan'])->translatedFormat('F') }}
                        {{ $filterInfo['tahun'] }}
                    @elseif ($filterInfo['tahun'])
                        Tahun: {{ $filterInfo['tahun'] }}
                    @else
                        Semua Periode
                    @endif
                </small>
            </td>
        </tr>
    </table>
    <hr>


    <hr>

    {{-- ================= AGENDA KOMISIONER ================= --}}
    <h3>Agenda Komisioner</h3>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Judul</th>
                <th width="20%">Waktu</th>
                <th width="20%">Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($agendaKomisioner as $i => $agenda)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $agenda->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($agenda->start_time)->format('d M Y, H:i') }}</td>
                    <td>{{ $agenda->location }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada agenda komisioner</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= JADWAL SIDANG ================= --}}
    <h3>Jadwal Sidang</h3>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Judul</th>
                <th width="20%">Waktu</th>
                <th width="20%">Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwalSidang as $i => $agenda)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $agenda->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($agenda->start_time)->format('d M Y, H:i') }}</td>
                    <td>{{ $agenda->location }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada jadwal sidang</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= FOOTER ================= --}}
    <div class="footer">
        <div class="ttd">
            <p>Banjarbaru, {{ $filterInfo['cetak'] }}</p>
            <br><br><br>
            <p><strong>Ketua Komisi Informasi</strong></p>
        </div>
    </div>

</body>
</html>
