@php
    $isPdf = isset($surat);
    $data = $isPdf ? $surat->pengajuan->user->identitas : null;
@endphp
<!DOCTYPE html>
<html>

<head>
    <title>SKKM</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }

        hr {
            border: 2px solid black;
        }

        .container {
            padding: 40px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .ttd {
            margin-top: 50px;
        }

        .tanggungan-table {
            width: 100%;
            border: 1px solid #000;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .tanggungan-table th,
        .tanggungan-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">

        {{-- KOP SURAT --}}
        <div class="text-center">
            <b>PEMERINTAH KABUPATEN MOJOKERTO</b><br>
            KECAMATAN MOJOSARI<br>
            <b>DESA RANDUBANGO</b><br>
            Jl. Kusuma Bangsa No. 53 Email: Randubangodesa@gmail.com Kode Pos: 61382
            <hr>
        </div>

        <div class="text-center">
            <b style="font-size:14px;">SURAT KETERANGAN KURANG MAMPU</b><br>
            Nomor : 401/584/416-308.11/2026
        </div>

        <br>

        <p>
            Yang bertanda tangan di bawah ini Kepala Desa Randubango,
            Kecamatan Mojosari, Kabupaten Mojokerto, Provinsi Jawa Timur
            menerangkan dengan sebenarnya bahwa:
        </p>

        {{-- DATA IDENTITAS --}}
        <table>
            <tr>
                <td width="150">Nama Lengkap</td>
                <td>: <span data-preview="nama">{{ $data->nama ?? '' }}</span></td>
            </tr>
            <tr>
                <td>No. KTP</td>
                <td>: <span data-preview="nik">{{ $data->nik ?? '' }}</span></td>
            </tr>
            <tr>
                <td>Tempat / Tanggal Lahir</td>
                <td>: <span data-preview="ttl">{{ $data->tempat_lahir ?? '' }},
                        {{ isset($data->tanggal_lahir)
                            ? \Carbon\Carbon::parse($data->tanggal_lahir)->locale('id')->translatedFormat('d F Y')
                            : '' }}</span>
                </td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: <span
                        data-preview="gender">{{ match ($data->gender ?? null) {
                            'male' => 'Laki-laki',
                            'female' => 'Perempuan',
                            default => '',
                        } }}</span>
                </td>
            </tr>
            <tr>
                <td>Kewarganegaraan</td>
                <td>: <span data-preview="kewarganegaraan">{{ $data->kewarganegaraan ?? '' }}</span></td>
            </tr>
            <tr>
                <td>Agama</td>
                <td>: <span data-preview="agama">{{ $data->agama ?? '' }}</span></td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>: <span data-preview="pekerjaan">{{ $data->pekerjaan ?? '' }}</span></td>
            </tr>
            <tr>
                <td>Alamat / Tempat Tinggal</td>
                <td>: <span data-preview="alamat">{{ $data->alamat ?? '' }}</span></td>
            </tr>
        </table>

        <br>

        <p>
            Bahwa yang tersebut namanya di atas, sepanjang pengetahuan kami,
            merupakan keluarga yang <b>KURANG MAMPU</b> dan tidak memiliki penghasilan tetap.
        </p>

        {{-- TANGGUNGAN --}}
        <div class="text-center">
            <b>DAFTAR TANGGUNGAN KELUARGA</b>
        </div>
        <table class="tanggungan-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>L/P</th>
                    <th>TTL</th>
                    <th>SHDK</th>
                </tr>
            </thead>

            <tbody id="tanggungan-body">
                @if ($isPdf)
                    @foreach ($surat->tanggungan as $i => $t)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $t['nik'] }}</td>
                            <td>{{ $t['nama'] }}</td>
                            <td>{{ $t['gender'] }}</td>
                            <td>{{ $t['ttl'] }}</td>
                            <td>{{ $t['shdk'] }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        <br>
        <p>
            Surat ini dibuat untuk keperluan:
            <b><span data-preview="keperluan">
                    {{ $isPdf ? $surat->pengajuan->keperluan : '' }}
                </span></b>
        </p>

        <br>

        <p>
            Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>

        {{-- TANDA TANGAN --}}
        <div class="text-right ttd">
            <span
                data-preview="tanggal">{{ $isPdf ? \Carbon\Carbon::parse($surat->created_at)->locale('id')->translatedFormat('d F Y') : '' }}</span><br>
            <span data-preview="jabatan">{{ $isPdf ? $surat->jabatan : '' }}</span><br><br><br><br>
            <b><span data-preview="nama_pejabat">
                    {{ $isPdf ? $surat->nama_pejabat : '' }}
                </span></b>
        </div>

    </div>

</body>

</html>
