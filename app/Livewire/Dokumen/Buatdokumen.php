<?php

namespace App\Livewire\Dokumen;

use Livewire\Component;
use App\Models\SuratPesanan;
use Livewire\WithPagination;

class Buatdokumen extends Component
{
    use WithPagination;

    // Properties untuk Surat Pesanan
    public $nama_pemesan, $jabatan_pemesan, $paket_pekerjaan, $tanggal_pemesan, $alamat_pemesan;
    public $nama_penyedia, $nama_wakil_penyedia, $alamat_penyedia, $tanggal_penyedia;
    
    // Properties untuk Edit
    public $editMode = false;
    public $suratPesananId;
    public $showModal = false;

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
            if ($this->editMode) {
                // Update data
                $suratPesanan = SuratPesanan::find($this->suratPesananId);
                $suratPesanan->update([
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

                session()->flash('message', 'Surat Pesanan berhasil diupdate!');
            } else {
                // Simpan data baru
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
            }

            // Reset form
            $this->resetForm();

            // Close modal
            $this->showModal = false;

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function editSuratPesanan($id)
    {
        $this->editMode = true;
        $this->showModal = true;
        $suratPesanan = SuratPesanan::find($id);
        
        $this->suratPesananId = $suratPesanan->id;
        $this->nama_pemesan = $suratPesanan->nama_pemesan;
        $this->jabatan_pemesan = $suratPesanan->jabatan_pemesan;
        $this->paket_pekerjaan = $suratPesanan->paket_pekerjaan;
        $this->tanggal_pemesan = $suratPesanan->tanggal_pemesan;
        $this->alamat_pemesan = $suratPesanan->alamat_pemesan;
        $this->nama_penyedia = $suratPesanan->nama_penyedia;
        $this->nama_wakil_penyedia = $suratPesanan->nama_wakil_penyedia;
        $this->alamat_penyedia = $suratPesanan->alamat_penyedia;
        $this->tanggal_penyedia = $suratPesanan->tanggal_penyedia;
    }

    public function buatSuratPesananBaru()
    {
        $this->resetForm();
        $this->showModal = true;
        
        // Debug: Pastikan modal terbuka
        logger('Modal showModal set to: ' . $this->showModal);
    }

    public function hapusSuratPesanan($id)
    {
        try {
            SuratPesanan::find($id)->delete();
            session()->flash('message', 'Surat Pesanan berhasil dihapus!');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function batalSuratPesanan()
    {
        $this->resetForm();
        $this->showModal = false;
    }

    public function resetForm()
    {
        $this->editMode = false;
        $this->suratPesananId = null;
        $this->showModal = false;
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
        $suratPesanans = SuratPesanan::orderBy('created_at', 'desc')->paginate(10);
        
        return view('livewire.dokumen.buatdokumen', [
            'suratPesanans' => $suratPesanans
        ]);
    }
}