
<form
    action="{{ isset($item) ? route('items.update', $item) : route('items.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    @isset($item)
        @method('PUT')
    @endisset

    <style>
        .form-section {
            margin-bottom: 28px;
        }

        .form-section h3 {
            font-size: 17px;
            margin-bottom: 7px;
            color: #1f2937;
        }

        .section-description {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
            color: #374151;
        }

        .required {
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: white;
            color: #1f2937;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-hint {
            display: block;
            color: #9ca3af;
            font-size: 12px;
            margin-top: 7px;
        }

        .photo-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 12px 0 20px;
        }

        .photo-list img {
            width: 110px;
            height: 95px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid #e5e7eb;
        }

        .upload-box {
            padding: 18px;
            border: 2px dashed #d1d5db;
            border-radius: 10px;
            background: #f9fafb;
        }

        .error-box {
            background: #fef2f2;
            color: #991b1b;
            padding: 15px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            font-size: 14px;
        }

        .error-box ul {
            padding-left: 20px;
            margin: 0;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .cancel-link {
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
        }

        .cancel-link:hover {
            color: #111827;
        }
    </style>

    <div class="form-section">
        <h3>📝 Informasi Dasar</h3>
        <p class="section-description">
            Berikan informasi dasar mengenai barang yang ingin kamu sewakan.
        </p>

        <div class="form-group">
            <label>Nama Barang <span class="required">*</span></label>
            <input
                type="text"
                name="name"
                placeholder="Contoh: Kamera Canon EOS 200D"
                value="{{ old('name', $item->name ?? '') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Kategori <span class="required">*</span></label>
            <select name="category_id" required>
                <option value="">Pilih kategori barang</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id', $item->category_id ?? '') == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi Barang <span class="required">*</span></label>
            <textarea
                name="description"
                rows="5"
                placeholder="Jelaskan spesifikasi, fungsi, dan informasi penting lainnya..."
                required
            >{{ old('description', $item->description ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>Kondisi Barang <span class="required">*</span></label>
            <select name="condition" required>
                <option value="new" @selected(old('condition', $item->condition ?? '') == 'new')>Baru</option>
                <option value="good" @selected(old('condition', $item->condition ?? '') == 'good')>Baik</option>
                <option value="fair" @selected(old('condition', $item->condition ?? '') == 'fair')>Cukup Baik</option>
            </select>
        </div>
    </div>

    <div class="form-section">
        <h3>💰 Informasi Harga</h3>
        <p class="section-description">
            Tentukan harga sewa dan deposit untuk barangmu.
        </p>

        <div class="form-group">
            <label>Harga Sewa per Hari (Rp) <span class="required">*</span></label>
            <input
                type="number"
                name="price_per_day"
                min="1"
                placeholder="Contoh: 50000"
                value="{{ old('price_per_day', $item->price_per_day ?? '') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Deposit (Rp)</label>
            <input
                type="number"
                name="deposit_amount"
                min="0"
                placeholder="Contoh: 100000"
                value="{{ old('deposit_amount', $item->deposit_amount ?? 0) }}"
            >
            <small class="form-hint">
                Isi 0 jika tidak memerlukan deposit.
            </small>
        </div>
    </div>

    <div class="form-section">
        <h3>📍 Lokasi Pengambilan</h3>
        <p class="section-description">
            Tentukan lokasi penyewa dapat mengambil barang.
        </p>

        <div class="form-group">
            <label>Lokasi Pengambilan <span class="required">*</span></label>
            <input
                type="text"
                name="pickup_location"
                placeholder="Contoh: Kecamatan Tampan, Pekanbaru"
                value="{{ old('pickup_location', $item->pickup_location ?? '') }}"
                required
            >
        </div>
    </div>

    <div class="form-section">
        <h3>📸 Foto Barang</h3>
        <p class="section-description">
            Tambahkan foto agar calon penyewa dapat melihat kondisi barang.
        </p>

        @isset($item)
            @if($item->images->count())
                <p style="font-size: 14px; font-weight: 600;">
                    Foto yang sudah diunggah:
                </p>

                <div class="photo-list">
                    @foreach($item->images as $image)
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="Foto {{ $item->name }}"
                        >
                    @endforeach
                </div>
            @endif
        @endisset

        <div class="upload-box">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Upload Foto (maksimal 5 foto, 2 MB per foto)</label>

                <input
                    type="file"
                    name="images[]"
                    accept="image/*"
                    multiple
                    @if(!isset($item)) required @endif
                >

                <small class="form-hint">
                    Format gambar mengikuti validasi aplikasi.
                    @isset($item)
                        Foto baru akan ditambahkan ke foto yang sudah ada.
                    @endisset
                </small>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-actions">
        <button type="submit" class="btn">
            {{ isset($item) ? 'Simpan Perubahan' : 'Tambahkan Barang' }}
        </button>

        <a href="{{ route('items.index') }}" class="cancel-link">
            Batal
        </a>
    </div>
</form>
