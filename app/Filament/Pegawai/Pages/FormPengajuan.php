<?php

namespace App\Filament\Pegawai\Pages;

use BackedEnum;
use Filament\Forms;
use App\Models\Pegawai;
use Filament\Pages\Page;
use App\Models\Kendaraan;
use App\Models\Pengajuan;
use Illuminate\Support\Carbon;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Filament\Pegawai\Pages\KendaraanPegawai; 
use App\Filament\Pegawai\Pages\RiwayatPengajuan; 
use Filament\Notifications\Notification;

class FormPengajuan extends Page implements Forms\Contracts\HasForms
{
    use InteractsWithForms;

    // Tambahkan properti ini untuk menyembunyikan halaman dari navigasi sidebar
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Form Pengajuan';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected string $view = 'filament.pegawai.pages.form-pengajuan';
    protected static ?int $navigationSort = 1;

    // Properti untuk Livewire Form State
    public ?int $kendaraan_id = null;
    public ?Kendaraan $kendaraan = null;

    // Properti Public yang menampung state form (Snapshot data)
    public $nip;
    public $nama;
    public $jabatan;
    public $tempat_tugas;
    public $ttd;
    
    // Properti untuk field Kendaraan
    public $merk;
    public $nomor_polisi;
    public $kondisi;

    public function mount(): void
    {
        // 1. Ambil ID kendaraan dari URL
        $this->kendaraan_id = request()->query('kendaraan');

        if ($this->kendaraan_id) {
            $this->kendaraan = Kendaraan::find($this->kendaraan_id);
            
            // 🚨 VALIDASI TAMBAHAN (Sesuai Permintaan): Cek Status Kendaraan
            if (!$this->kendaraan || $this->kendaraan->status !== 'Ready') {
                Notification::make()
                    ->title('Kendaraan tidak tersedia atau sudah digunakan.')
                    ->danger()
                    ->send();
                
                // Redirect jika kendaraan tidak ready
                $this->redirect(KendaraanPegawai::getUrl()); 
                return; // Hentikan proses mount
            }
            // -------------------------------------------------------------
        } else {
            // Jika tidak ada ID Kendaraan, langsung redirect
            $this->redirect(KendaraanPegawai::getUrl());
            return;
        }

        // 2. Ambil data Pegawai yang sedang login dari relasi user
        $user = Auth::user();
        // Asumsi: user memiliki relasi ke tabel pegawai (melalui id_pegawai)
        $pegawai = Pegawai::find($user->id_pegawai); 

        // 3. Siapkan data awal form
        $formData = [];
        
        if ($pegawai) {
             $formData = [
                'nip'           => $pegawai->nip,
                'nama'          => $pegawai->nama,
                'jabatan'       => $pegawai->jabatan,
                'tempat_tugas'  => $pegawai->tempat_tugas,
             ];
        }

        if ($this->kendaraan) {
            $formData['merk']         = $this->kendaraan->merk;
            $formData['nomor_polisi'] = $this->kendaraan->nomor_polisi;
            $formData['kondisi']      = $this->kendaraan->kondisi;
        }

        // 4. Isi form dan properti public
        $this->form->fill($formData);

        // Update properti public agar sinkron
        $this->nip = $formData['nip'] ?? null;
        $this->nama = $formData['nama'] ?? null;
        $this->jabatan = $formData['jabatan'] ?? null;
        $this->tempat_tugas = $formData['tempat_tugas'] ?? null;
        $this->merk = $formData['merk'] ?? null;
        $this->nomor_polisi = $formData['nomor_polisi'] ?? null;
        $this->kondisi = $formData['kondisi'] ?? null;
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make('Data Kendaraan')
                ->schema([
                    TextInput::make('merk')
                        ->label('Merk Kendaraan')
                        ->readOnly(),

                    TextInput::make('nomor_polisi')
                        ->label('Nomor Polisi')
                        ->readOnly(),

                    TextInput::make('kondisi')
                        ->label('Kondisi')
                        ->readOnly(),
                ])
                ->columns(3),

            Section::make('Data Pegawai')
                ->schema([
                    TextInput::make('nip')
                        ->label('NIP')
                        ->required()
                        ->live(debounce: 500)
                        ->afterStateUpdated(function ($state) {
                            $this->fillPegawaiData($state);
                        }),

                    // PENTING: Gunakan readOnly() dan dehydrated(true) agar data terbawa saat submit
                    TextInput::make('nama')
                        ->label('Nama')
                        ->readOnly() 
                        ->dehydrated(true), 

                    TextInput::make('jabatan')
                        ->label('Jabatan')
                        ->readOnly() 
                        ->dehydrated(true), 

                    TextInput::make('tempat_tugas')
                        ->label('Tempat Tugas')
                        ->readOnly() 
                        ->dehydrated(true), 
                ])
                ->columns(2),

            Section::make('Upload Tanda Tangan')
                ->schema([
                    FileUpload::make('ttd')
                        ->label('Tanda Tangan')
                        ->required()
                        ->disk('public')
                        ->directory('tandatangan'), 
                ]),
        ];
    }

    /**
     * Mengisi data Pegawai berdasarkan NIP yang dimasukkan.
     */
    public function fillPegawaiData(?string $nip): void
    {
        $pegawai = Pegawai::where('nip', $nip)->first();

        $dataToFill = [
            'nama'          => null,
            'jabatan'       => null,
            'tempat_tugas'  => null,
        ];

        if ($pegawai) {
            $dataToFill = [
                'nama'          => $pegawai->nama,
                'jabatan'       => $pegawai->jabatan,
                'tempat_tugas'  => $pegawai->tempat_tugas,
            ];
            // Menggunakan Facade Notification
            Notification::make()
                ->title('Data Pegawai berhasil ditemukan.')
                ->success()
                ->send();
        } else if (!empty($nip)) {
             // Menggunakan Facade Notification
             Notification::make()
                 ->title('NIP tidak ditemukan dalam database Pegawai.')
                 ->warning()
                 ->send();
        }
        
        // Update properti public class
        $this->nama = $dataToFill['nama'];
        $this->jabatan = $dataToFill['jabatan'];
        $this->tempat_tugas = $dataToFill['tempat_tugas'];

        // Panggil fill() untuk me-render ulang komponen
        $this->form->fill();
    }

    public function submit(): void
    {
        // 1. Ambil semua data dari form state dan validasi
        $data = $this->form->getState();

        if (!$this->kendaraan) {
            Notification::make()
                ->title('Kendaraan belum dipilih!')
                ->danger()
                ->send();
            return;
        }
        
        // 🚨 VALIDASI FINAL: Pastikan kendaraan masih 'ready' sebelum membuat pengajuan
        if ($this->kendaraan->status !== 'Ready') {
            Notification::make()
                ->title('Kendaraan sudah tidak tersedia, silakan pilih yang lain.')
                ->danger()
                ->send();
            return;
        }
        // -------------------------------------------------------------


        // 2. Pastikan NIP yang dimasukkan valid dan ada
        $pegawai = Pegawai::where('nip', $data['nip'])->first();

        if (!$pegawai) {
            // Menggunakan Facade Notification
            Notification::make()
                ->title('Data Pegawai untuk NIP ini tidak valid!')
                ->danger()
                ->send();
            return;
        }

        // 3. Simpan pengajuan
        Pengajuan::create([
            'id_pegawai'        => $pegawai->id_pegawai, 
            'id_kendaraan'      => $this->kendaraan->id_kendaraan,
            'status_pengajuan'  => 'pending',
            // Simpan snapshot data
            'snap_nip'          => $data['nip'],
            'snap_nama'         => $data['nama'],
            'snap_jabatan'      => $data['jabatan'],
            'snap_tempat_tugas' => $data['tempat_tugas'],
            'tanggal_pengajuan' => Carbon::now()->toDateString(),
            'ttd'               => $data['ttd'],
        ]);

        // Menggunakan Facade Notification
        Notification::make()
            ->title('Pengajuan berhasil dikirim! Menunggu persetujuan Admin.')
            ->success()
            ->send();
        
        // 4. REDIRECT KE HALAMAN RIWAYAT PENGAJUAN
        $this->redirect(RiwayatPengajuan::getUrl()); 
    }
}