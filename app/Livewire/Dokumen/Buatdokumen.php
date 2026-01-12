<?php

namespace App\Livewire\Dokumen;

use Livewire\Component;
use App\Models\SuratPesanan;

class Buatdokumen extends Component {
    // Properties untuk Surat Pesanan
    public $nama_pemesan, $jabatan_pemesan, $paket_pekerjaan, $tanggal_pemesan, $alamat_pemesan;
    public $nama_penyedia, $nama_wakil_penyedia, $alamat_penyedia, $tanggal_penyedia;

    // Rules validasi
    protected $rules = [
        'nama_pemesan' => 'required|string|max:255',
        'jabatan_pemesan' => 'required|string|max:255',
        'paket_pekerjaan' => 'required|string|max:255',
        'tanggal_pemesan' => 'required|date',
        'alamat_pemesan' => 'required|string',
        'nama_penyedia' => 'required|string|max:255',
        'nama_wakil_penyedia' => 'required|string|max:255',
        'alamat_penyedia' => 'required|string',
        'tanggal_penyedia' => 'required|date',
    ];

    // Custom error messages
    protected $messages = [
        'nama_pemesan.required' => 'Nama Pemesan wajib diisi',
        'jabatan_pemesan.required' => 'Jabatan wajib diisi',
        'paket_pekerjaan.required' => 'Paket Pekerjaan wajib diisi',
        'tanggal_pemesan.required' => 'Tanggal wajib diisi',
        'alamat_pemesan.required' => 'Alamat wajib diisi',
        'nama_penyedia.required' => 'Nama Penyedia wajib diisi',
        'nama_wakil_penyedia.required' => 'Nama Wakil Penyedia wajib diisi',
        'alamat_penyedia.required' => 'Alamat Penyedia wajib diisi',
        'tanggal_penyedia.required' => 'Tanggal wajib diisi',
    ];

    public function simpanSuratPesanan()
    {
        // Validasi input
        $this->validate();

        try {
            // Simpan ke database
            SuratPesanan::create([
                'nama_pemesan' => $this->nama_pemesan,
                'jabatan_pemesan' => $this->jabatan_pemesan,
                'paket_pekerjaan' => $this->paket_pekerjaan,
                'tanggal_pemesan' => $this->tanggal_pemesan,
                'alamat_pemesan' => $this->alamat_pemesan,
                'nama_penyedia' => $this->nama_penyedia,
                'nama_wakil_penyedia' => $this->nama_wakil_penyedia,
                'alamat_penyedia' => $this->alamat_penyedia,
                'tanggal_penyedia' => $this->tanggal_penyedia,
            ]);

            // Flash success message
            session()->flash('message', 'Surat Pesanan berhasil disimpan!');

            // Reset form
            $this->resetForm();

            // Close modal (jika menggunakan Flux UI)
            $this->dispatch('modal-close', name: 'tambah-suratpesanan');

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function batalSuratPesanan()
    {
        $this->resetForm();
        $this->dispatch('modal-close', name: 'tambah-suratpesanan');
    }

    public function resetForm()
    {
        $this->reset([
            'nama_pemesan',
            'jabatan_pemesan',
            'paket_pekerjaan',
            'tanggal_pemesan',
            'alamat_pemesan',
            'nama_penyedia',
            'nama_wakil_penyedia',
            'alamat_penyedia',
            'tanggal_penyedia'
        ]);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.dokumen.buatdokumen');
    }
}
