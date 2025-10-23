<!DOCTYPE html>
<html>
<head>
    <title>Raport {{ $siswa->nama }}</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 2px 0;
            font-size: 14px;
        }
        .student-info {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .student-info td {
            padding: 5px;
            vertical-align: top;
        }
        .student-info td:first-child {
            width: 120px; /* Lebar kolom label */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .rata-rata {
            text-align: right;
            font-weight: bold;
            margin-top: 20px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAPORT SISWA</h1>
        <p>Tahun Ajaran: {{ $tahunAjaran }}</p>
        <p>Semester: {{ $semester }}</p>
    </div>

    <table class="student-info">
        <tr>
            <td>Nama Siswa</td>
            <td>: {{ $siswa->nama }}</td>
        </tr>
        <tr>
            <td>NIS</td>
            <td>: {{ $siswa->nis }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>: {{ $siswa->kelas }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Mata Pelajaran</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($nilais as $index => $nilai)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $nilai->mataPelajaran->nama_mapel }}</td>
                    <td class="text-center">{{ $nilai->nilai }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data nilai untuk semester ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="rata-rata">
        Rata-rata Nilai: {{ number_format($rataRata, 2) }}
    </div>

    <div style="margin-top: 50px; text-align: right;">
        <p>Boyolali, {{ date('d F Y') }}</p>
        <p style="margin-top: 60px;">(Nama Guru/Wali Kelas)</p>
    </div>
</body>
</html>
