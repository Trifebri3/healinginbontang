<div class="item-card" data-index="{{ $index }}">
    <div class="item-header">
        <span class="item-title">Tiket #{{ $index + 1 }}</span>
        <button type="button" class="btn-remove-item" onclick="removeItem(this)">Hapus</button>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="custom-label">Kategori (ID) <span class="required">*</span></label>
            <input type="text" name="items[{{ $index }}][category]" class="custom-input"
                   value="{{ $item['category'] ?? '' }}" placeholder="Snorkeling Island Tour" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="custom-label">Kategori (EN)</label>
            <input type="text" name="items[{{ $index }}][category_en]" class="custom-input"
                   value="{{ $item['category_en'] ?? '' }}" placeholder="e.g. Snorkeling Island Tour">
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="custom-label">Tipe <span class="required">*</span></label>
            <select name="items[{{ $index }}][type]" class="custom-input" required>
                <option value="main" {{ ($item['type'] ?? '') == 'main' ? 'selected' : '' }}>Main (Utama)</option>
                <option value="child" {{ ($item['type'] ?? '') == 'child' ? 'selected' : '' }}>Child (Anak)</option>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="custom-label">Harga Lama</label>
            <input type="number" name="items[{{ $index }}][old_price]" class="custom-input"
                   value="{{ $item['old_price'] ?? '' }}" placeholder="0">
        </div>
        <div class="col-md-4 mb-3">
            <label class="custom-label">Harga Baru <span class="required">*</span></label>
            <input type="number" name="items[{{ $index }}][new_price]" class="custom-input"
                   value="{{ $item['new_price'] ?? '' }}" placeholder="0" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="custom-label">Badge Text (ID)</label>
            <input type="text" name="items[{{ $index }}][badge_text]" class="custom-input"
                   value="{{ $item['badge_text'] ?? '' }}" placeholder="Spesial Anak">
        </div>
        <div class="col-md-6 mb-3">
            <label class="custom-label">Badge Text (EN)</label>
            <input type="text" name="items[{{ $index }}][badge_text_en]" class="custom-input"
                   value="{{ $item['badge_text_en'] ?? '' }}" placeholder="e.g. Kids Special">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="custom-label">Diskon Label (ID)</label>
            <input type="text" name="items[{{ $index }}][discount_label]" class="custom-input"
                   value="{{ $item['discount_label'] ?? '' }}" placeholder="Hemat 50%">
        </div>
        <div class="col-md-6 mb-3">
            <label class="custom-label">Diskon Label (EN)</label>
            <input type="text" name="items[{{ $index }}][discount_label_en]" class="custom-input"
                   value="{{ $item['discount_label_en'] ?? '' }}" placeholder="e.g. Save 50%">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="custom-label">Deskripsi Singkat (ID)</label>
            <textarea name="items[{{ $index }}][short_desc]" class="custom-input" rows="2"
                      placeholder="Deskripsi kecil di bawah badge">{{ $item['short_desc'] ?? '' }}</textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label class="custom-label">Deskripsi Singkat (EN)</label>
            <textarea name="items[{{ $index }}][short_desc_en]" class="custom-input" rows="2"
                      placeholder="e.g. Short description under badge">{{ $item['short_desc_en'] ?? '' }}</textarea>
        </div>
    </div>
</div>
