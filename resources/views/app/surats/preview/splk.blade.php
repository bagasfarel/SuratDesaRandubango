@php
    $isPdf = isset($surat);
    $data = $isPdf ? $surat->pengajuan->user->identitas : null;
@endphp

<!DOCTYPE html>

<html>

<head>
    <title>SPLK</title>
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
    </style>
</head>

<body>
    <div class="container">

        <div class="text-center">
            <b>PEMERINTAH KABUPATEN MOJOKERTO</b><br>
            KECAMATAN MOJOSARI<br>
            <b>DESA RANDUBANGO</b><br>
            Jl. Kusuma Bangsa No. 53 Email: Randubangodesa@gmail.com Kode Pos: 61382
            <hr>
        </div>

        <div class="text-center">
            <b style="font-size:14px;">
                SURAT PENGANTAR LAPORAN KEHILANGAN
            </b>
            <br>
            Nomor : 000.2.7.3/586/416-308.11/2026
        </div>

        <br>

        <p>
            Yang bertanda tangan di bawah ini Kepala Desa Randubango,
            Kecamatan Mojosari, Kabupaten Mojokerto, Provinsi Jawa Timur
            menerangkan dengan sebenarnya bahwa :
        </p>

        <table>
            <tr>
                <td width="170">Nama Lengkap</td>
                <td>: <span data-preview="nama">{{ $data->nama ?? '' }}</span></td>
            </tr>

            <tr>
                <td>NIK / No. KTP</td>
                <td>: <span data-preview="nik">{{ $data->nik ?? '' }}</span></td>
            </tr>

            <tr>
                <td>No. KK</td>
                <td>: <span data-preview="no_kk">{{ $isPdf ? $surat->no_kk ?? '' : '' }}</span></td>
            </tr>

            <tr>
                <td>Kepala Keluarga</td>
                <td>: <span data-preview="kepala_keluarga">{{ $isPdf ? $surat->kepala_keluarga ?? '' : '' }}</span></td>
            </tr>

            <tr>
                <td>Tempat / Tanggal Lahir</td>
                <td>:
                    <span data-preview="ttl">
                        {{ $data->tempat_lahir ?? '' }},
                        {{ isset($data->tanggal_lahir)
                            ? \Carbon\Carbon::parse($data->tanggal_lahir)->locale('id')->translatedFormat('d F Y')
                            : '' }}
                    </span>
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
                <td>Alamat / Tempat Tinggal</td>
                <td>: <span data-preview="alamat">{{ $data->alamat ?? '' }}</span></td>
            </tr>

            <tr>
                <td>Agama</td>
                <td>: <span data-preview="agama">{{ $data->agama ?? '' }}</span></td>
            </tr>

            <tr>
                <td>Status</td>
                <td>: <span data-preview="status">{{ $data->status ?? '' }}</span></td>
            </tr>

            <tr>
                <td>Pekerjaan</td>
                <td>: <span data-preview="pekerjaan">{{ $data->pekerjaan ?? '' }}</span></td>
            </tr>

            <tr>
                <td>Kewarganegaraan</td>
                <td>: <span data-preview="kewarganegaraan">{{ $data->kewarganegaraan ?? '' }}</span></td>
            </tr>
        </table>

        <br>

        <p>
            Orang tersebut adalah benar-benar warga Desa Randubango
            dengan data seperti di atas.
        </p>

        <p>
            Orang tersebut telah datang kepada kami untuk melapor
            dan mengaku telah kehilangan sebagai berikut:
        </p>

        <table>
            <tr>
                <td width="170">Rincian</td>
                <td>:
                    <span data-preview="rincian">
                        {{ $isPdf ? $surat->rincian : '' }}
                    </span>
                </td>
            </tr>

            <tr>
                <td>Keterangan</td>
                <td>:
                    <span data-preview="keterangan">
                        {{ $isPdf ? $surat->keterangan : '' }}
                    </span>
                </td>
            </tr>
        </table>

        <br>

        <p>
            Demikian surat keterangan ini dibuat dengan sebenarnya,
            untuk dipergunakan sebagaimana mestinya.
        </p>

        <br><br>

        <table width="100%">
            <tr>

                <td style="text-align:center">
                    Tanda Tangan Pemohon
                    <br><br><br><br>

                    <b>
                        <span data-preview="pemohon">
                            {{ $data->nama ?? '' }}
                        </span>
                    </b>
                </td>

                <td style="text-align:center">
                    Randubango,
                    <span data-preview="tanggal">
                        {{ $isPdf ? \Carbon\Carbon::parse($surat->created_at)->locale('id')->translatedFormat('d F Y') : '' }}
                    </span>
                    <br>

                    Kepala Desa Randubango

                    <br><br><br><br>

                    <b>
                        <span data-preview="nama_pejabat">
                            {{ $isPdf ? $surat->nama_pejabat : '' }}
                        </span>
                    </b>
                </td>

            </tr>
        </table>

    </div>
</body>

</html>
