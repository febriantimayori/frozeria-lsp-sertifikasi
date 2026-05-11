@extends('layouts.app')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('products.index') }}"
       class="btn btn-sm btn-reset btn-icon"
       title="Kembali"
       aria-label="Kembali">
        <i data-lucide="arrow-left"></i>
    </a>

    <div>
        <h3 class="fw-bold mb-1 text-dark">Edit Produk</h3>
        <small class="text-muted">Perbarui detail barang</small>
    </div>
</div>

<div class="form-card form-card--compact">
        <form action="{{ route('products.update', $product->id) }}"
            method="POST"
            enctype="multipart/form-data"
            data-has-errors="{{ $errors->any() ? '1' : '0' }}"
            data-storage-key="product-image-edit-{{ $product->id }}">

    @csrf
    @method('PUT')

    <div class="row g-2">

        <div class="col-12">
            <label class="form-label">Foto Barang</label>

            <label for="product-image"
                   id="product-image-label"
                   class="upload-area">
                <div class="upload-area__icon">
                    <i data-lucide="image"></i>
                </div>
                <div class="upload-area__text">
                    Klik untuk memilih foto, atau seret file ke sini
                </div>
                <div class="upload-area__hint">
                    Format: JPG, PNG - Maks. 2 MB
                </div>
                <span class="btn btn-reset btn-sm upload-area__button">
                    Pilih Foto
                </span>
                <div class="upload-area__file-name"
                     id="product-image-name"
                     data-default-name="{{ $product->image ? 'Foto saat ini' : 'Belum ada file' }}">
                    {{ $product->image ? 'Foto saat ini' : 'Belum ada file' }}
                </div>

                <div class="upload-area__preview mt-3">
                    <img id="preview-image"
                         src="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                         data-default-src="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                         class="product-image product-image--preview {{ $product->image ? '' : 'd-none' }}"
                         alt="Preview foto">
                </div>
            </label>

            <input id="product-image"
                   type="file"
                   name="image"
                   class="upload-area__input"
                   accept="image/png,image/jpeg">

            <small class="text-muted">
                Biarkan kosong jika tidak diganti.
            </small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Nama Barang <span class="text-danger">*</span></label>

            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $product->name) }}"
                   required>

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Kategori <span class="text-danger">*</span></label>

            <input type="hidden" name="category_id" id="category-hidden"
                value="{{ old('category_id', $product->category_id) }}">

            <div class="dropdown w-100">
                <button class="btn dropdown-toggle custom-dropdown-toggle w-100 text-start @error('category_id') is-invalid @enderror"
                    type="button" id="categoryDropdown" data-bs-toggle="dropdown" data-placeholder="Pilih kategori"
                    aria-required="true" aria-invalid="{{ $errors->has('category_id') ? 'true' : 'false' }}">
                    Pilih kategori
                </button>

                <ul class="dropdown-menu w-100 custom-dropdown-menu">
                    <li>
                        <button type="button" class="dropdown-item custom-dropdown-item" data-category-item data-value="">
                            Pilih kategori
                        </button>
                    </li>

                    @foreach($categories as $category)

                        <li>
                            <button type="button" class="dropdown-item custom-dropdown-item" data-category-item
                                data-value="{{ $category->id }}">
                                {{ $category->name }}
                            </button>
                        </li>

                    @endforeach

                </ul>
            </div>

            @error('category_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">Satuan <span class="text-danger">*</span></label>

            <input type="text"
                   name="unit"
                   class="form-control @error('unit') is-invalid @enderror"
                   value="{{ old('unit', $product->unit) }}"
                   required>

            @error('unit')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">Jumlah Stok <span class="text-danger">*</span></label>

            <input type="number"
                   name="stock"
                   class="form-control @error('stock') is-invalid @enderror"
                   value="{{ old('stock', $product->stock) }}"
                   min="0"
                   required>

            @error('stock')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">Stok Minimum</label>

            <input type="number"
                   name="minimum_stock"
                   class="form-control"
                   value="{{ old('minimum_stock', $product->minimum_stock) }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Berat / Ukuran</label>

            <input type="text"
                   name="weight_size"
                   class="form-control"
                   value="{{ old('weight_size', $product->weight_size) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Jual</label>

            <div class="input-group input-group-prefix">
                <span class="input-group-text">Rp</span>
                <input type="number"
                       name="selling_price"
                       class="form-control"
                       min="0"
                       step="1"
                       value="{{ old('selling_price', $product->selling_price) }}">
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Beli</label>

            <div class="input-group input-group-prefix">
                <span class="input-group-text">Rp</span>
                <input type="number"
                       name="purchase_price"
                       class="form-control"
                       min="0"
                       step="1"
                       value="{{ old('purchase_price', $product->purchase_price) }}">
            </div>
        </div>

        <div class="col-12">
            <label class="form-label">Lokasi Simpan</label>

            <input type="text"
                   name="storage_location"
                   class="form-control @error('storage_location') is-invalid @enderror"
                   value="{{ old('storage_location', $product->storage_location) }}">

            @error('storage_location')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>

            <textarea name="description"
                      rows="3"
                      class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-reset">
                Batal
            </a>

            <button type="submit"
                    class="btn btn-accent btn-no-hover">
                Simpan Perubahan
            </button>
        </div>

    </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('product-image');
        const label = document.getElementById('product-image-label');
        const fileName = document.getElementById('product-image-name');
        const preview = document.getElementById('preview-image');

        if (!input || !label || !fileName || !preview) {
            return;
        }

        const form = document.querySelector('form[data-storage-key]');
        const hasErrors = form?.dataset.hasErrors === '1';
        const storageKey = form?.dataset.storageKey || 'product-image-temp';
        const defaultName = fileName.dataset.defaultName || 'Belum ada file';
        const defaultSrc = preview.dataset.defaultSrc || '';

        const clearStoredImage = () => {
            if (window.sessionStorage) {
                sessionStorage.removeItem(storageKey);
            }
        };

        const storeImage = (file, dataUrl) => {
            if (!window.sessionStorage) {
                return;
            }

            const payload = {
                name: file.name,
                type: file.type,
                dataUrl,
            };

            sessionStorage.setItem(storageKey, JSON.stringify(payload));
        };

        const restoreStoredImage = async () => {
            if (!window.sessionStorage) {
                return;
            }

            const raw = sessionStorage.getItem(storageKey);

            if (!raw) {
                return;
            }

            let stored;

            try {
                stored = JSON.parse(raw);
            } catch (error) {
                return;
            }

            if (!stored?.dataUrl) {
                return;
            }

            fileName.textContent = stored.name || defaultName;
            preview.src = stored.dataUrl;
            preview.classList.remove('d-none');

            try {
                const blob = await (await fetch(stored.dataUrl)).blob();
                const file = new File([blob], stored.name || 'upload', {
                    type: stored.type || blob.type,
                });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;
            } catch (error) {
                clearStoredImage();
            }
        };

        const updateFileName = ({ clearStorage = true } = {}) => {
            if (input.files && input.files[0]) {
                fileName.textContent = input.files[0].name;

                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    storeImage(input.files[0], e.target.result);
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                fileName.textContent = defaultName;

                if (defaultSrc) {
                    preview.src = defaultSrc;
                    preview.classList.remove('d-none');
                } else {
                    preview.src = '';
                    preview.classList.add('d-none');
                }

                if (clearStorage) {
                    clearStoredImage();
                }
            }
        };

        const initPreview = async () => {
            if (hasErrors) {
                await restoreStoredImage();
                updateFileName({ clearStorage: false });
            } else {
                updateFileName();
                clearStoredImage();
            }
        };

        initPreview();

        input.addEventListener('change', updateFileName);

        ['dragenter', 'dragover'].forEach((eventName) => {
            label.addEventListener(eventName, (event) => {
                event.preventDefault();
                label.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((eventName) => {
            label.addEventListener(eventName, (event) => {
                event.preventDefault();
                label.classList.remove('is-dragover');
            });
        });

        label.addEventListener('drop', (event) => {
            if (!event.dataTransfer || !event.dataTransfer.files.length) {
                return;
            }

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(event.dataTransfer.files[0]);
            input.files = dataTransfer.files;
            updateFileName();
        });

        const initDropdown = (buttonId, inputId, itemSelector) => {
            const button = document.getElementById(buttonId);
            const hiddenInput = document.getElementById(inputId);
            const items = document.querySelectorAll(itemSelector);

            if (!button || !hiddenInput || !items.length) {
                return;
            }

            const placeholder = button.dataset.placeholder || 'Pilih';

            const setSelected = (value) => {
                items.forEach((item) => {
                    item.classList.toggle('is-selected', item.dataset.value === value);
                });
            };

            const syncSelection = (value) => {
                const normalizedValue = value ?? '';
                const selectedItem = Array.from(items).find((item) => item.dataset.value === normalizedValue);

                if (selectedItem && normalizedValue !== '') {
                    button.textContent = selectedItem.textContent.trim();
                } else {
                    button.textContent = placeholder;
                }

                setSelected(normalizedValue);
            };

            syncSelection(hiddenInput.value ?? '');

            items.forEach((item) => {
                item.addEventListener('click', () => {
                    hiddenInput.value = item.dataset.value;
                    syncSelection(item.dataset.value);
                });
            });
        };

        initDropdown('categoryDropdown', 'category-hidden', '[data-category-item]');
    });
</script>

@endsection
