<div>
    <div class="p-4">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
            {{ __('Buat Dokumen') }}
        </h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Halaman untuk membuat dokumen baru.') }}
        </p>
    </div>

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

    <flux:modal name="tambah-suratpesanan" class="w-full max-w-4xl">
        <div class="space-y-6">

            <flux:heading size="xl">Pemesan</flux:heading>

            <div class="grid grid-cols-2 gap-4">
                <flux:input label="Nama Pemesan" />
                <flux:input label="Jabatan" />

                <flux:input label="Paket Pekerjaan" />
                <flux:input type="date" label="Tanggal" />

                <flux:input label="Alamat" class="col-span-2" />
            </div>

            <flux:heading size="xl">Penyedia</flux:heading>

            <div class="grid grid-cols-2 gap-4">
                <flux:input label="Nama Penyedia" />
                <flux:input label="Nama Wakil Penyedia" />

                <flux:input label="Alamat Penyedia" class="col-span-2" />
                <flux:input type="date" label="Tanggal" />
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t">
                <flux:button variant="danger">Batal</flux:button>
                <flux:button variant="primary">Simpan</flux:button>
            </div>

        </div>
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
