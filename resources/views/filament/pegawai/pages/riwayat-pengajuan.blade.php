<x-filament-panels::page>
    <!--
        Halaman ini merender komponen tabel yang didefinisikan 
        dalam kelas RiwayatPengajuan (metode table()).
    -->
    <div class="fi-riwayat-pengajuan-page">
        <!-- Merender komponen tabel interaktif -->
        {{ $this->table }}
    </div>
</x-filament-panels::page>