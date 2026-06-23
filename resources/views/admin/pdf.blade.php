<!DOCTYPE html>
<html>

<head>

    <title>Laporan Absensi Magang</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header{
            text-align:center;
            margin-bottom:20px;
        }

        .header h1{
            margin:0;
            font-size:22px;
        }

        .header h2{
            margin:5px 0;
            font-size:16px;
            font-weight:normal;
        }

        .header p{
            margin:2px;
            color:#555;
        }

        hr{
            margin:15px 0;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#2563eb;
            color:white;
            padding:10px;
            border:1px solid #ccc;
        }

        table td{
            border:1px solid #ccc;
            padding:8px;
        }

        .footer{
            margin-top:30px;
            text-align:right;
        }

    </style>

</head>

<body>

    <div class="header">

        <h1>TOYOTA AUTO2000 PLAJU</h1>

        <h2>
            Sistem Informasi Absensi Peserta Magang
        </h2>

        <p>
            Jl. Jenderal Ahmad Yani, 14 Ulu,
            Palembang, Sumatera Selatan
        </p>

        <p>
            Tanggal Cetak :
            {{ date('d-m-Y H:i') }}
        </p>

    </div>

    <hr>

    <h3>
        Laporan Data Absensi Peserta Magang
    </h3>

    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>Nama Peserta</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

            @foreach($data as $d)

                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $d->user->name ?? '-' }}
                    </td>

                    <td>
                        {{ $d->tanggal }}
                    </td>

                    <td>
                        {{ $d->jam_masuk }}
                    </td>

                    <td>
                        {{ $d->jam_pulang ?? '-' }}
                    </td>

                    <td>
                        {{ strtoupper($d->status) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <div class="footer">

        <p>
            Total Data :
            {{ count($data) }}
            Absensi
        </p>

    </div>

</body>

</html>