<?php

namespace App\Livewire\Modals;

use Livewire\Component;
use App\Models\SuratPesanan;

class Modbuatpesanan extends Component
{
    public $nomor_surat, $nama_pemesan, $jabatan_pemesan, $paket_pekerjaan, $tanggal_pemesan, $alamat_pemesan;
    public $nama_penyedia, $nama_wakil_penyedia, $alamat_penyedia, $tanggal_penyedia;

    protected $rules = [
        'nama_pemesan' => 'required',
        'jabatan_pemesan' => 'required',
        'paket_pekerjaan' => 'required',
        'tanggal_pemesan' => 'required|date',
        'alamat_pemesan' => 'required',
        'nama_penyedia' => 'required',
        'nama_wakil_penyedia' => 'required',
        'alamat_penyedia' => 'required',
        'tanggal_penyedia' => 'required|date',
    ];

    public function simpan()
    {
        $this->validate();

        try {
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

            session()->flash('message', 'Surat Pesanan berhasil disimpan!');
            
            // Reset form
            $this->reset();
            
            // Emit event untuk menutup modal (jika menggunakan Alpine.js)
            $this->dispatch('surat-pesanan-saved');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function batal()
    {
        $this->reset();
        $this->dispatch('close-modal');
    }

    public function render()
    {
        return view('livewire.modals.modbuatpesanan');
    }
}
