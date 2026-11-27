@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Edit Promo</h2>
        <p class="subtitle">Perbarui informasi promo <strong>{{ $promo->title }}</strong>.</p>
    </div>

    <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST" id="promoForm">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-6">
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
                                       value="{{ old('label', $promo->label) }}"
                                       placeholder="Contoh: Limited Offer, Flash Sale" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Judul Promo (ID) <span class="required">*</span></label>
                                <input type="text" name="title" class="custom-input"
                                       value="{{ old('title', $promo->title) }}"
                                       placeholder="Contoh: Healing di Bontang" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Deskripsi (ID) <span class="required">*</span></label>
                                <textarea name="description" class="custom-input" rows="4"
                                          placeholder="Jelaskan promo ini..." required>{{ old('description', $promo->description) }}</textarea>
                            </div>
                        </div>

                        <div id="promo-en" class="tab-content">
                            <div class="form-group mb-4">
                                <label class="custom-label">Label Promo (EN)</label>
                                <input type="text" name="label_en" class="custom-input"
                                       value="{{ old('label_en', $promo->label_en) }}"
                                       placeholder="e.g. Limited Offer, Flash Sale">
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Judul Promo (EN)</label>
                                <input type="text" name="title_en" class="custom-input"
                                       value="{{ old('title_en', $promo->title_en) }}"
                                       placeholder="e.g. Healing in Bontang">
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Deskripsi (EN)</label>
                                <textarea name="description_en" class="custom-input" rows="4"
                                          placeholder="Explain this promo in English...">{{ old('description_en', $promo->description_en) }}</textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Tanggal Berakhir <span class="required">*</span></label>
                                <input type="datetime-local" name="end_date" class="custom-input"
                                       value="{{ old('end_date', $promo->end_date->format('Y-m-d\TH:i')) }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Link WhatsApp <span class="required">*</span></label>
                                <input type="url" name="wa_link" class="custom-input"
                                       value="{{ old('wa_link', $promo->wa_link) }}" required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Status</label>
                            <select name="is_active" class="custom-input">
                                <option value="1" {{ old('is_active', $promo->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active', $promo->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple d-flex justify-content-between align-items-center">
                        <span>Item Tiket Promo</span>
                        <button type="button" class="btn-add-item" id="addItemBtn">+ Tambah Tiket</button>
                    </div>
                    <div class="card-body-content">
                        <div id="itemsContainer">
                            @foreach($promo->items as $index => $item)
                                @include('admin.promos.partials.item-form', ['index' => $index, 'item' => $item])
                            @endforeach
                        </div>
                        @if($promo->items->count() == 0)
                            <div class="empty-items" id="emptyItemsMessage">
                                <p>Belum ada tiket. Klik "Tambah Tiket" untuk menambahkan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="action-card">
            <button type="submit" class="btn-save-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.promos.index') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

<style>
    /* ============================================
       ADMIN EDIT PROMO PAGE STYLES
    ============================================ */
    
    .admin-about-wrapper {
        padding: 30px;
        background: #f8fafc;
        min-height: 100vh;
    }
    
    /* Header Section */
    .header-section {
        margin-bottom: 30px;
    }
    
    .header-section .title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: inline-block;
        position: relative;
    }
    
    .header-section .title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 60px;
        height: 3px;
        background: linear-gradient(135deg, #1a4f8b, #3b82f6);
        border-radius: 3px;
    }
    
    .header-section .subtitle {
        color: #64748b;
        font-size: 0.95rem;
        margin-top: 12px;
    }
    
    .header-section .subtitle strong {
        color: #1a4f8b;
    }
    
    /* Custom Card */
    .custom-card {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .custom-card:hover {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08) !important;
    }
    
    .card-header-simple {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        padding: 18px 24px;
        font-weight: 700;
        font-size: 1.1rem;
        color: #0f172a;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .card-body-content {
        padding: 24px;
    }
    
    /* Form Elements */
    .form-group {
        margin-bottom: 20px;
    }
    
    .custom-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .custom-label::before {
        content: '▸';
        color: #3b82f6;
        margin-right: 6px;
        font-size: 0.8rem;
    }
    
    .custom-input {
        width: 100%;
        padding: 12px 16px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: #ffffff;
        font-family: inherit;
    }
    
    .custom-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    
    .custom-input:hover:not(:focus) {
        border-color: #cbd5e1;
    }
    
    textarea.custom-input {
        resize: vertical;
        min-height: 100px;
    }
    
    select.custom-input {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
    }
    
    /* Row and Column */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -12px;
    }
    
    .col-lg-6 {
        flex: 0 0 50%;
        max-width: 50%;
        padding: 0 12px;
    }
    
    .col-md-6 {
        flex: 0 0 50%;
        max-width: 50%;
        padding: 0 8px;
    }
    
    /* Item Card (Tiket Promo) */
    .item-card {
        background: #fefce8;
        border: 1px solid #fef08a;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .item-card:hover {
        box-shadow: 0 4px 15px rgba(234, 179, 8, 0.1);
        border-color: #eab308;
    }
    
    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 1px dashed #fef08a;
    }
    
    .item-title {
        font-weight: 800;
        font-size: 1rem;
        color: #854d0e;
        background: #fef9c3;
        padding: 4px 12px;
        border-radius: 20px;
    }
    
    .btn-remove-item {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-remove-item:hover {
        transform: scale(1.02);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
    }
    
    /* Add Item Button */
    .btn-add-item {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-add-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    
    /* Empty Items Message */
    .empty-items {
        text-align: center;
        padding: 50px 20px;
        background: #f8fafc;
        border-radius: 16px;
        border: 2px dashed #cbd5e1;
    }
    
    .empty-items p {
        color: #64748b;
        font-size: 0.95rem;
        margin: 0;
    }
    
    .empty-items p::before {
        content: '🎫';
        display: block;
        font-size: 2rem;
        margin-bottom: 10px;
    }
    
    /* Action Buttons */
    .action-card {
        margin-top: 30px;
        padding: 20px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        position: sticky;
        bottom: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    
    .btn-save-primary {
        background: linear-gradient(135deg, #1a4f8b 0%, #3b82f6 100%);
        color: white;
        border: none;
        padding: 12px 32px;
        border-radius: 40px;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-save-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 12px 28px;
        border-radius: 40px;
        font-size: 0.95rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .btn-cancel:hover {
        background: #e2e8f0;
        color: #475569;
        text-decoration: none;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .col-lg-6 {
            flex: 0 0 100%;
            max-width: 100%;
            margin-bottom: 20px;
        }
        
        .admin-about-wrapper {
            padding: 20px;
        }
        
        .action-card {
            flex-direction: column;
            position: static;
        }
        
        .btn-save-primary,
        .btn-cancel {
            text-align: center;
        }
    }
    
    @media (max-width: 768px) {
        .col-md-6 {
            flex: 0 0 100%;
            max-width: 100%;
            margin-bottom: 15px;
        }
        
        .card-header-simple {
            padding: 15px 20px;
        }
        
        .card-body-content {
            padding: 20px;
        }
        
        .item-card {
            padding: 15px;
        }
        
        .item-header {
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }
        
        .btn-remove-item {
            align-self: flex-start;
        }
    }
    
    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .item-card {
        animation: fadeInUp 0.3s ease-out;
    }
    
    /* Validation Error Styling (Optional) */
    .is-invalid {
        border-color: #ef4444 !important;
    }
    
    .invalid-feedback {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 5px;
    }
    
    /* Loading State */
    .btn-save-primary.loading {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    .btn-save-primary.loading::after {
        content: '';
        display: inline-block;
        width: 16px;
        height: 16px;
        margin-left: 10px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Tooltip / Helper Text */
    .form-helper {
        display: block;
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 5px;
    }
    
    /* Separator */
    .form-separator {
        margin: 20px 0;
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
    }
    
    /* Icon inside input (optional) */
    .input-icon {
        position: relative;
    }
    
    .input-icon .custom-input {
        padding-left: 40px;
    }
    
    .input-icon::before {
        content: '💰';
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1rem;
        z-index: 1;
    }
</style>

<script>
let itemIndex = {{ $promo->items->count() }};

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
