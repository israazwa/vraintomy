<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai</title>
    <style>
        body {
            color: #333;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        header img {
            height: 32px;
        }

        header h1 {
            font-size: 20px;
            font-weight: bold;
            margin-left: 12px;
        }

        .main-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .printed-time {
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 24px;
        }

        .container {
            padding: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background-color: #1a202c;
            color: #f7fafc;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            word-wrap: break-word;
        }

        th {
            text-align: center;
        }

        td {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bg-red {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .bg-yellow {
            background-color: #fef3c7;
            color: #92400e;
        }

        .bg-white {
            background-color: #ffffff;
            color: #111827;
        }

        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 14px;
            color: #555;
        }

        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }

            body {
                font-size: 12px;
                color: #000;
            }

            header, .print-hidden {
                display: none !important;
            }

            table {
                page-break-inside: auto;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
    @vite('resources/js/tanggal.js')
</head>

<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <p class="main-title">REKAPITULASI NILAI VRaintomy</p>
            <p class="printed-time">Dicetak: {{ $printedAt ?? now()->format('d/m/Y H:i') }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pretest</th>
                    <th>Posttest</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="
                    @if($user['pretest'] === '-' && $user['posttest'] === '-') bg-red
                    @elseif($user['pretest'] === '-' || $user['posttest'] === '-') bg-yellow
                    @else bg-white
                    @endif
                ">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $user['nama'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td class="text-center">{{ $user['pretest'] }}</td>
                    <td class="text-center">{{ $user['posttest'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data nilai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer print-hidden">
            Dicetak pada: <strong>{{ $printedAt ?? now()->format('d/m/Y H:i') }}</strong>
        </div>
    </div>
</body>
</html>