@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.obat-keluar.store') }}" method="post">
            @csrf
            <input type="hidden" name="no_transaksi" value="{{ old('no_transaksi', $noTransaksi) }}">
            <div class="card-body">
                <h4 class="card-title">{{ $judul }}</h4>
                <p class="text-muted">Pilih batch yang belum kedaluwarsa. Harga jual dan stok akan diverifikasi kembali di server saat transaksi disimpan.</p>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($obat->isEmpty())
                    <div class="alert alert-info">Belum ada batch aktif dengan stok tersedia.</div>
                @endif

                <div id="outgoing-items"></div>
                <template id="outgoing-item-template">
                    <div class="border rounded p-3 mb-3 transaction-item">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Item penjualan</strong>
                            <button type="button" class="btn btn-outline-danger btn-sm remove-item">Hapus baris</button>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-5">
                                <label>Obat</label>
                                <select name="items[__INDEX__][id_obat]" class="form-control sale-product" required>
                                    <option value="">Pilih obat</option>
                                    @foreach ($obat as $medicine)
                                        <option value="{{ $medicine->id_obat }}" data-price="{{ $medicine->harga_jual }}">
                                            {{ $medicine->kode_obat }} - {{ $medicine->nama_obat }} (Rp {{ number_format((float) $medicine->harga_jual, 2, ',', '.') }}/{{ $medicine->satuan }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted unit-price"></small>
                            </div>
                            <div class="form-group col-md-5">
                                <label>Batch tersedia</label>
                                <select name="items[__INDEX__][id_batch]" class="form-control sale-batch" required>
                                    <option value="">Pilih batch</option>
                                    @foreach ($obat as $medicine)
                                        @foreach ($medicine->batchObat as $batch)
                                            <option value="{{ $batch->id_batch }}" data-obat-id="{{ $medicine->id_obat }}"
                                                data-stock="{{ $batch->jumlah_stok }}">
                                                {{ $batch->nomor_batch }} — {{ $batch->tanggal_kedaluwarsa->format('d-m-Y') }} — stok {{ $batch->jumlah_stok }}
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label>Jumlah</label>
                                <input name="items[__INDEX__][jumlah]" type="number" min="1" step="1"
                                    class="form-control sale-quantity" required>
                            </div>
                        </div>
                        <div class="text-right">Subtotal: <strong class="line-subtotal">Rp 0,00</strong></div>
                    </div>
                </template>
                <button type="button" id="add-outgoing-item" class="btn btn-outline-primary">Tambah Item</button>
                <div class="text-right mt-3 h5">Total: <strong id="sale-total">Rp 0,00</strong></div>
            </div>
            <div class="card-body border-top">
                <button type="submit" class="btn btn-primary" @disabled($obat->isEmpty())>Simpan Penjualan</button>
                <a href="{{ route('backend.obat-keluar.index') }}" class="btn btn-secondary">Transaksi</a>
            </div>
        </form>
    </div>
    <script>
        (() => {
            const container = document.getElementById('outgoing-items');
            const template = document.getElementById('outgoing-item-template');
            const oldItems = @json(old('items', [[]]));
            let nextIndex = 0;
            const formatCurrency = (value) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 2
            }).format(value);

            function updateItem(item) {
                const product = item.querySelector('.sale-product');
                const batch = item.querySelector('.sale-batch');
                const quantity = item.querySelector('.sale-quantity');
                const productId = product.value;

                Array.from(batch.options).forEach((option, index) => {
                    if (index === 0) return;
                    option.disabled = option.dataset.obatId !== productId;
                    option.hidden = option.disabled;
                });
                if (batch.selectedOptions.length && batch.selectedOptions[0].disabled) batch.value = '';

                const price = Number(product.selectedOptions[0]?.dataset.price || 0);
                item.querySelector('.unit-price').textContent = price ? `Harga jual: ${formatCurrency(price)}` : '';
                const stock = Number(batch.selectedOptions[0]?.dataset.stock || 0);
                quantity.max = stock || '';
                const subtotal = price * Math.max(0, Number(quantity.value || 0));
                item.querySelector('.line-subtotal').textContent = formatCurrency(subtotal);

                const total = Array.from(container.querySelectorAll('.transaction-item'))
                    .reduce((sum, row) => {
                        const selected = row.querySelector('.sale-product').selectedOptions[0];
                        const rowPrice = Number(selected?.dataset.price || 0);
                        return sum + rowPrice * Math.max(0, Number(row.querySelector('.sale-quantity').value || 0));
                    }, 0);
                document.getElementById('sale-total').textContent = formatCurrency(total);
            }

            function addItem(values = {}) {
                const index = nextIndex++;
                const wrapper = document.createElement('div');
                wrapper.innerHTML = template.innerHTML.replace(/__INDEX__/g, index);
                const item = wrapper.firstElementChild;
                Object.keys(values).forEach((key) => {
                    const input = item.querySelector(`[name="items[${index}][${key}]"]`);
                    if (input) input.value = values[key];
                });
                item.querySelector('.sale-product').addEventListener('change', () => updateItem(item));
                item.querySelector('.sale-batch').addEventListener('change', () => updateItem(item));
                item.querySelector('.sale-quantity').addEventListener('input', () => updateItem(item));
                item.querySelector('.remove-item').addEventListener('click', () => {
                    if (container.children.length > 1) {
                        item.remove();
                        if (container.firstElementChild) updateItem(container.firstElementChild);
                    }
                });
                container.appendChild(item);
                updateItem(item);
            }

            oldItems.forEach((item) => addItem(item));
            document.getElementById('add-outgoing-item').addEventListener('click', () => addItem());
        })();
    </script>
@endsection
