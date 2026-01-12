<div>
    <div class="p-4">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
            {{ __('Buat Dokumen') }}
        </h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Halaman untuk membuat dokumen baru.') }}
        </p>
    </div>

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="mx-4 mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- Error Message -->
    @if (session()->has('error'))
        <div class="mx-4 mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- TOMBOL BERDAMPINGAN -->
    <div class="flex gap-4 p-4">
        <!-- Trigger Surat Pesanan -->
        <flux:modal.trigger name="tambah-suratpesanan">
            <flux:button variant="primary" color="orange">
                Buat Surat Pesanan
            </flux:button>
        </flux:modal.trigger>

        <!-- Trigger Surat Kontrak -->
        <flux:modal.trigger name="tambah-suratkontrak">
            <flux:button variant="primary" color="blue">
                Buat Surat Kontrak
            </flux:button>
        </flux:modal.trigger>
    </div>

    <!-- MODAL SURAT PESANAN -->
    <flux:modal name="tambah-suratpesanan" class="w-full max-w-4xl">
        <form wire:submit.prevent="simpanSuratPesanan">
            <div class="space-y-6">

                <flux:heading size="xl">Pemesan</flux:heading>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            wire:model.live="nama_pemesan" 
                            label="Nama Pemesan" 
                            placeholder="Masukkan nama pemesan"
                        />
                        @error('nama_pemesan') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            wire:model.live="jabatan_pemesan" 
                            label="Jabatan" 
                            placeholder="Masukkan jabatan"
                        />
                        @error('jabatan_pemesan') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            wire:model.live="paket_pekerjaan" 
                            label="Paket Pekerjaan" 
                            placeholder="Masukkan paket pekerjaan"
                        />
                        @error('paket_pekerjaan') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            wire:model.live="tanggal_pemesan" 
                            type="date" 
                            label="Tanggal" 
                        />
                        @error('tanggal_pemesan') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div class="col-span-2">
                        <flux:input 
                            wire:model.live="alamat_pemesan" 
                            label="Alamat" 
                            placeholder="Masukkan alamat pemesan"
                        />
                        @error('alamat_pemesan') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>
                </div>

                <flux:heading size="xl">Penyedia</flux:heading>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            wire:model.live="nama_penyedia" 
                            label="Nama Penyedia" 
                            placeholder="Masukkan nama penyedia"
                        />
                        @error('nama_penyedia') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            wire:model.live="nama_wakil_penyedia" 
                            label="Nama Wakil Penyedia" 
                            placeholder="Masukkan nama wakil"
                        />
                        @error('nama_wakil_penyedia') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div class="col-span-2">
                        <flux:input 
                            wire:model.live="alamat_penyedia" 
                            label="Alamat Penyedia" 
                            placeholder="Masukkan alamat penyedia"
                        />
                        @error('alamat_penyedia') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            wire:model.live="tanggal_penyedia" 
                            type="date" 
                            label="Tanggal" 
                        />
                        @error('tanggal_penyedia') 
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t">
                    <flux:button 
                        type="button" 
                        wire:click="batalSuratPesanan" 
                        variant="danger">
                        Batal
                    </flux:button>
                    <flux:button 
                        type="submit" 
                        variant="primary">
                        Simpan
                    </flux:button>
                </div>

            </div>
        </form>
    </flux:modal>



    <!-- MODAL SURAT KONTRAK -->
    <flux:modal name="tambah-suratkontrak" class="md:w-96">
        <div class="space-y-6">
            <flux:heading size="lg">Tambah Surat Kontrak</flux:heading>

            <flux:input label="Nama Pemesan" />
            <flux:input type="date" label="Tanggal" />

            <div class="flex justify-end gap-2">
                <flux:button variant="primary">Batal</flux:button>
                <flux:button variant="primary">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>