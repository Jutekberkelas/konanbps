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
        <flux:button 
            wire:click="buatSuratPesananBaru"
            variant="primary" 
            color="orange">
            Buat Surat Pesanan
        </flux:button>

        <!-- Trigger Surat Kontrak -->
        <flux:modal.trigger name="tambah-suratkontrak">
            <flux:button variant="primary" color="blue">
                Buat Surat Kontrak
            </flux:button>
        </flux:modal.trigger>
    </div>

    <!-- MODAL SURAT PESANAN - Manual Control -->
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:key="modal-surat-pesanan">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" 
                 wire:click="batalSuratPesanan"
                 aria-hidden="true"></div>

            <!-- Modal panel -->
            <div class="inline-block w-full max-w-4xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-gray-800 shadow-xl rounded-lg">
                <form wire:submit.prevent="simpanSuratPesanan">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ $editMode ? 'Edit Surat Pesanan' : 'Buat Surat Pesanan Baru' }}
                            </h2>
                            <button 
                                type="button"
                                wire:click="batalSuratPesanan"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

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

                        <div class="flex justify-end gap-2 pt-4 border-t dark:border-gray-700">
                            <flux:button 
                                type="button" 
                                wire:click="batalSuratPesanan" 
                                variant="danger">
                                Batal
                            </flux:button>
                            <flux:button 
                                type="submit" 
                                variant="primary">
                                {{ $editMode ? 'Update' : 'Simpan' }}
                            </flux:button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif



    <!-- TABEL SURAT PESANAN YANG SUDAH DIBUAT -->
    <div class="p-4">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Daftar Surat Pesanan
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                No
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Nama Pemesan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Jabatan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Paket Pekerjaan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Tanggal
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($suratPesanans as $index => $surat)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    {{ $suratPesanans->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $surat->nama_pemesan }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $surat->jabatan_pemesan }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ Str::limit($surat->paket_pekerjaan, 30) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($surat->tanggal_pemesan)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <button 
                                        wire:click="editSuratPesanan({{ $surat->id }})"
                                        class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 underline">
                                        Edit
                                    </button>
                                    
                                    <button 
                                        onclick="if(confirm('Apakah Anda yakin ingin menghapus surat pesanan ini?')) { @this.call('hapusSuratPesanan', {{ $surat->id }}) }"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 underline">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada surat pesanan yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $suratPesanans->links() }}
            </div>
        </div>
    </div>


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