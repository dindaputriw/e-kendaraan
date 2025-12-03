<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Permohonan Penggunaan Kendaraan Dinas</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; }
        .kop { text-align: center; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 20px; }
        .judul-surat { text-align: center; font-weight: bold; text-decoration: underline; margin-top: 10px; }
        .data { margin-left: 20px; margin-top: 10px; }
        .bold { font-weight: bold; }
        .ttd { width: 100%; margin-top: 50px; text-align: center; }
    </style>
</head>
<body>

    {{-- === KOP SURAT === --}}
    <div class="kop">
        <div class="bold" style="font-size:14pt;">{{ $instansi }}</div>
        <div class="bold" style="font-size:12pt;">{{ $kantor }}</div>
        <div style="font-size:11pt;">
            Jalan Masjid Agung Timur Nomor 4 Surabaya 60235<br>
            Telp. (031) 8285319 &nbsp;&nbsp; Faksimile (031) 8285319<br>
            Email: kotasurabaya@kemenag.go.id
        </div>
    </div>

    {{-- === JUDUL & NOMOR SURAT === --}}
    <div class="judul-surat">PERMOHONAN PENGGUNAAN KENDARAAN DINAS</div>
    <table style="margin-top:15px;">
        <tr><td width="100">Nomor</td><td>: {{ $nomor_surat }}</td></tr>
        <tr><td>Hal</td><td>: Permohonan Penggunaan Kendaraan Dinas</td></tr>
    </table>

    <br>
    <div>
        Dengan hormat,<br><br>
        Sehubungan dengan pelaksanaan tugas kedinasan pada <span class="bold">{{ $kantor }}</span>, bersama ini kami mengajukan permohonan penggunaan kendaraan dinas:
    </div>

    {{-- === DATA PEGAWAI === --}}
    <br>
    <strong>Pegawai Pemohon</strong>
    <table class="data">
        <tr><td width="200">Nama</td><td>: {{ $nama }}</td></tr>
        <tr><td>NIP</td><td>: {{ $nip }}</td></tr>
        <tr><td>Jabatan</td><td>: {{ $jabatan }}</td></tr>
        <tr><td>Tempat Tugas</td><td>: {{ $tempat_tugas }}</td></tr>
    </table>

    {{-- === DATA KENDARAAN === --}}
    <br>
    <strong>Pengajuan Kendaraan Dinas</strong>
    <table class="data">
        <tr><td width="200">Merk Kendaraan</td><td>: {{ $merk }}</td></tr>
        <tr><td>Nomor Polisi</td><td>: {{ $nomor_polisi }}</td></tr>
        <tr><td>Kondisi Kendaraan</td><td>: {{ $kondisi }}</td></tr>
    </table>

    <br>
    <div>
        Demikian permohonan ini kami sampaikan, besar harapan kami dapat disetujui.
        Atas perhatian dan kebijaksanaannya kami ucapkan terima kasih.
    </div>

    {{-- === TANDA TANGAN === --}}
    <br><br><br>
    <table class="ttd">
        <tr>
            <td></td>
            <td style="text-align:center;">
                Surabaya, {{ $tanggal_pengajuan }}<br>
                Hormat Kami,<br><br>
                @if (!empty($ttd_path))
                    <img src="{{ $ttd_path }}" style="height:80px;"><br>
                @else
                    <br><br><br>
                @endif
                <span class="bold">{{ $nama }}</span><br>
                NIP. {{ $nip }}
            </td>
        </tr>
    </table>

</body>
</html>
