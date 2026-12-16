@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.obat-masuk.store') }}" method="post">
            @csrf
            <input type="hidden" name="no_transaksi" value="{{ old('no_transaksi', $noTransaksi) }}">
            <div class="card-body">
                <h4 class="card-title">{{ $judul }}</h4>
                <p class="text-muted">Nomor batch yang belum ada akan dibuat dengan stok awal nol. Trigger penerimaan akan menambah stok dari detail.</p>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="id_pemasok">Pemasok</label>
                    <select id="id_pemasok" name="id_pemasok"
                        class="form-control @error('id_pemasok') is-invalid @enderror" required>
                        <option value="">Pilih pemasok</option>
                        @foreach ($pemasok as $supplier)
                            <option value="{{ $supplier->id_pemasok }}"
                                @selected(old('id_pemasok') == $supplier->id_pemasok)>
                                {{ $supplier->nama_pemasok }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pemasok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div id="incoming-items"></div>
                <template id="incoming-item-template">
                    <div class="border rounded p-3 mb-3 transaction-item">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Item penerimaan</strong>
                            <button type="button" class="btn btn-outline-danger btn-sm remove-item">Hapus baris</button>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Obat</label>
                                <select name="items[__INDEX__][id_obat]" class="form-control" required>
                                    <option value="">Pilih obat</option>
                                    @foreach ($obat as $medicine)
                                        <option value="{{ $medicine->id_obat }}">{{ $medicine->kode_obat }} - {{ $medicine->nama_obat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Nomor Batch</label>
                                <input name="items[__INDEX__][nomor_batch]" class="form-control" maxlength="50" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Tanggal Kedaluwarsa</label>
                                <input name="items[__INDEX__][tanggal_kedaluwarsa]" type="date"
                                    min="{{ now()->toDateString() }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Lokasi</label>
                                <select name="items[__INDEX__][id_lokasi]" class="form-control" required>
                                    <option value="">Pilih lokasi</option>
                                    @foreach ($lokasi as $location)
                                        <option value="{{ $location->id_lokasi }}">{{ $location->kode_lokasi }} - {{ $location->nama_lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Jumlah Diterima</label>
                                <input name="items[__INDEX__][jumlah]" type="number" min="1" step="1"
                                    class="form-control" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Harga Beli per Unit</label>
                                <input name="items[__INDEX__][harga_beli]" type="number" min="0" step="0.01"
                                    class="form-control" required>
                            </div>
                        </div>
                    </div>
                </template>
                <button type="button" id="add-incoming-item" class="btn btn-outline-primary">Tambah Item</button>
            </div>
            <div class="card-body border-top">
                <button type="submit" class="btn btn-primary">Simpan Penerimaan</button>
                <a href="{{ route('backend.obat-masuk.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
    <script>
        (() => {
            const container = document.getElementById('incoming-items');
            const template = document.getElementById('incoming-item-template');
            const oldItems = @json(old('items', [[]]));
            let nextIndex = 0;

            function addItem(values = {}) {
                const index = nextIndex++;
                const wrapper = document.createElement('div');
                wrapper.innerHTML = template.innerHTML.replace(/__INDEX__/g, index);
                const item = wrapper.firstElementChild;
                Object.keys(values).forEach((key) => {
                    const input = item.querySelector(`[name="items[${index}][${key}]"]`);
                    if (input) input.value = values[key];
                });
                item.querySelector('.remove-item').addEventListener('click', () => {
                    if (container.children.length > 1) item.remove();
                });
                container.appendChild(item);
            }

            oldItems.forEach((item) => addItem(item));
            document.getElementById('add-incoming-item').addEventListener('click', () => addItem());
        })();
    </script>
@endsection
