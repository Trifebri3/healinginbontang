@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Buat Promo Baru</h2>
        <p class="subtitle">Buat promo spesial dan tiket diskon untuk wisatawan.</p>
    </div>

    <form action="{{ route('admin.promos.store') }}" method="POST" id="promoForm">
        @csrf

        <div class="row">
            <div class="col-lg-6">
                <!-- Promo Utama -->
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple">Informasi Promo</div>
                    <div class="card-body-content">
                        <!-- Language Tabs -->
                        <ul class="form-tabs">
                            <li class="tab-item active" data-tab="promo-id">Bahasa Indonesia</li>
                            <li class="tab-item" data-tab="promo-en">English (EN)</li>
                        </ul>

                        <div id="promo-id" class="tab-content active">
                            <div class="form-group mb-4">
                                <label class="custom-label">Label Promo (ID) <span class="required">*</span></label>
                                <input type="text" name="label" class="custom-input"
                                       value="{{ old('label', 'Limited Offer') }}"
                                       placeholder="Contoh: Limited Offer, Flash Sale" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Judul Promo (ID) <span class="required">*</span></label>
                                <input type="text" name="title" class="custom-input"
                                       value="{{ old('title') }}"
                                       placeholder="Contoh: Healing di Bontang" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Deskripsi (ID) <span class="required">*</span></label>
                                <textarea name="description" class="custom-input" rows="4"
                                          placeholder="Jelaskan promo ini..." required>{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div id="promo-en" class="tab-content">
                            <div class="form-group mb-4">
                                <label class="custom-label">Label Promo (EN)</label>
                                <input type="text" name="label_en" class="custom-input"
                                       value="{{ old('label_en') }}"
                                       placeholder="e.g. Limited Offer, Flash Sale">
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Judul Promo (EN)</label>
                                <input type="text" name="title_en" class="custom-input"
                                       value="{{ old('title_en') }}"
                                       placeholder="e.g. Healing in Bontang">
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Deskripsi (EN)</label>
                                <textarea name="description_en" class="custom-input" rows="4"
                                          placeholder="Explain this promo in English...">{{ old('description_en') }}</textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Tanggal Berakhir <span class="required">*</span></label>
                                <input type="datetime-local" name="end_date" class="custom-input"
                                       value="{{ old('end_date') }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Link WhatsApp <span class="required">*</span></label>
                                <input type="url" name="wa_link" class="custom-input"
                                       value="{{ old('wa_link', 'https://wa.me/') }}"
                                       placeholder="https://wa.me/628123456789" required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Status</label>
                            <select name="is_active" class="custom-input">
                                <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <!-- Tiket Promo Items -->
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple d-flex justify-content-between align-items-center">
                        <span>Item Tiket Promo</span>
                        <button type="button" class="btn-add-item" id="addItemBtn">
                            + Tambah Tiket
                        </button>
                    </div>
                    <div class="card-body-content">
                        <div id="itemsContainer">
                            @if(old('items'))
                                @foreach(old('items') as $index => $item)
                                    @include('admin.promos.partials.item-form', ['index' => $index, 'item' => $item])
                                @endforeach
                            @else
                                <div class="empty-items" id="emptyItemsMessage">
                                    <p>Belum ada tiket. Klik "Tambah Tiket" untuk menambahkan.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="action-card">
            <button type="submit" class="btn-save-primary">Terbitkan Promo</button>
            <a href="{{ route('admin.promos.index') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

<style>
.custom-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
.card-header-simple { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 16px 24px; font-weight: 700; display: flex; justify-content: space-between; align-items: center; }
.btn-add-item { background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 6px 14px; border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.3s; }
.btn-add-item:hover { background: white; color: #3b82f6; }
.card-body-content { padding: 24px; }
.custom-label { display: block; font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: 13px; }
.required { color: #ef4444; margin-left: 4px; }
.custom-input { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; transition: all 0.3s; outline: none; }
.custom-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.item-card { background: #f8fafc; border-radius: 12px; padding: 20px; margin-bottom: 20px; border: 1px solid #e2e8f0; position: relative; }
.item-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0; }
.item-title { font-weight: 700; color: #1e293b; }
.btn-remove-item { background: #fef2f2; color: #dc2626; border: none; padding: 4px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.3s; }
.btn-remove-item:hover { background: #dc2626; color: white; }
.empty-items { text-align: center; padding: 40px; color: #94a3b8; }
.action-card { background: white; border-radius: 12px; padding: 24px; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin-top: 24px; }
.btn-save-primary { width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.3s; }
.btn-save-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,0.3); }
.btn-cancel { display: block; text-align: center; padding: 10px; color: #64748b; text-decoration: none; font-weight: 600; margin-top: 12px; border-radius: 8px; transition: all 0.3s; }
.btn-cancel:hover { color: #ef4444; background: #fef2f2; }
.row { display: flex; flex-wrap: wrap; margin: -12px; }
[class*="col-"] { padding: 12px; }
.col-lg-6 { flex: 0 0 50%; max-width: 50%; }
.col-md-6 { flex: 0 0 50%; max-width: 50%; }
@media (max-width: 768px) { .col-lg-6, .col-md-6 { flex: 0 0 100%; max-width: 100%; } .admin-about-wrapper { padding: 16px; } }
</style>

<script>
let itemIndex = {{ count(old('items', [])) }};

document.getElementById('addItemBtn').addEventListener('click', function() {
    const container = document.getElementById('itemsContainer');
    const emptyMessage = document.getElementById('emptyItemsMessage');
    if (emptyMessage) emptyMessage.remove();

    const itemHtml = `
        <div class="item-card" data-index="${itemIndex}">
            <div class="item-header">
                <span class="item-title">Tiket #${itemIndex + 1}</span>
                <button type="button" class="btn-remove-item" onclick="removeItem(this)">Hapus</button>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Kategori (ID) <span class="required">*</span></label>
                    <input type="text" name="items[${itemIndex}][category]" class="custom-input" placeholder="Snorkeling Island Tour" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Kategori (EN)</label>
                    <input type="text" name="items[${itemIndex}][category_en]" class="custom-input" placeholder="e.g. Snorkeling Island Tour">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="custom-label">Tipe <span class="required">*</span></label>
                    <select name="items[${itemIndex}][type]" class="custom-input" required>
                        <option value="main">Main (Utama)</option>
                        <option value="child">Child (Anak)</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="custom-label">Harga Lama</label>
                    <input type="number" name="items[${itemIndex}][old_price]" class="custom-input" placeholder="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="custom-label">Harga Baru <span class="required">*</span></label>
                    <input type="number" name="items[${itemIndex}][new_price]" class="custom-input" placeholder="0" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Badge Text (ID)</label>
                    <input type="text" name="items[${itemIndex}][badge_text]" class="custom-input" placeholder="Spesial Anak">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Badge Text (EN)</label>
                    <input type="text" name="items[${itemIndex}][badge_text_en]" class="custom-input" placeholder="e.g. Kids Special">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Diskon Label (ID)</label>
                    <input type="text" name="items[${itemIndex}][discount_label]" class="custom-input" placeholder="Hemat 50%">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Diskon Label (EN)</label>
                    <input type="text" name="items[${itemIndex}][discount_label_en]" class="custom-input" placeholder="e.g. Save 50%">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Deskripsi Singkat (ID)</label>
                    <textarea name="items[${itemIndex}][short_desc]" class="custom-input" rows="2" placeholder="Deskripsi kecil di bawah badge"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Deskripsi Singkat (EN)</label>
                    <textarea name="items[${itemIndex}][short_desc_en]" class="custom-input" rows="2" placeholder="e.g. Short description under badge"></textarea>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', itemHtml);
    itemIndex++;
});

function removeItem(button) {
    button.closest('.item-card').remove();
    if (document.querySelectorAll('.item-card').length === 0) {
        const container = document.getElementById('itemsContainer');
        container.innerHTML = '<div class="empty-items" id="emptyItemsMessage"><p>Belum ada tiket. Klik "Tambah Tiket" untuk menambahkan.</p></div>';
    }
}
</script>
@endsection
