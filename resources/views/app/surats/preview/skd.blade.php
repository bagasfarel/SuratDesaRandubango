@php
    $data = isset($surat) ? $surat->pengajuan->user->identitas : null;
    // dd($data);
@endphp

<!DOCTYPE html>
<html>

<head>
    <title>Surat Domisili</title>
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

        {{-- KOP SURAT --}}
        <div style="text-align:center">
            <b>PEMERINTAH KABUPATEN MOJOKERTO</b><br>
            KECAMATAN MOJOSARI<br>
            <b>DESA RANDUBANGO</b><br>
            Jl. Kusuma Bangsa No. 53 Email: Randubangodesa@gmail.com
            <hr>
        </div>

        <div style="text-align:center">
            <b>SURAT KETERANGAN DOMISILI</b><br>
            Nomor : 648/583/416-308.11/2026
        </div>

        <br>

        <p>
            Yang bertanda tangan di bawah ini :
        </p>

        <table>
            <tr>
                <td>Nama</td>
                <td>: <span data-preview="nama_pejabat">{{ $surat->nama_pejabat ?? '' }}</span></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>: <span data-preview="jabatan">{{ $surat->jabatan ?? '' }}</span></td>
            </tr>
        </table>
        <br>

        <p>
            dengan ini menerangkan bahwa :
        </p>

        <table>
            <tr>
                <td width="150">Nama Lengkap</td>
                <td>: <span data-preview="nama">{{ $data->nama ?? '' }}</span></td>
            </tr>

            <tr>
                <td>NIK</td>
                <td>: <span data-preview="nik">{{ $data->nik ?? '' }}</span></td>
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

            <tr>
                <td>Alamat</td>
                <td>: <span data-preview="alamat">{{ $data->alamat ?? '' }}</span></td>
            </tr>
        </table>
        <br>

        <p>
            Orang tersebut di atas adalah benar-benar warga kami yang bertempat tinggal di
            RT 008 / RW 003 Dusun Randubango Desa Randubango
            dan tercatat dengan :
        </p>

        <p>
            No KK : <span data-preview="no_kk">{{ $surat->no_kk ?? '' }}</span><br>
            Kepala Keluarga : <span data-preview="kepala_keluarga">{{ $surat->kepala_keluarga ?? '' }}</span>
        </p>

        <p>
            Surat ini dibuat untuk keperluan :
            <span data-preview="keperluan">{{ $surat->keperluan ?? '' }}</span>
        </p>

        <br><br>

        <table width="100%">
            <tr>
                <td style="text-align:center">
                    Tanda Tangan Pemohon
                    <br><br><br><br>
                    <b><span data-preview="pemohon">{{ $data->nama ?? '' }}</span></b>
                </td>

                <td style="text-align:center">
                    Kepala Desa Randubango<br><br><br><br>
                    <b><span data-preview="nama_pejabat">{{ $surat->nama_pejabat ?? '' }}</span></b>
                </td>
            </tr>
        </table>

    </div>

</body>

</html>
