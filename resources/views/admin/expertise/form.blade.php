@extends('layouts.admin')
@section('page-title', $item ? 'Edit Expertise' : 'Add Expertise')

@section('content')

    <div class="section-header">
        <h4><i class="fa-solid fa-layer-group me-2"
                style="color:#8A1538;"></i>{{ $item ? 'Edit Expertise' : 'Add New Expertise' }}</h4>
        <a href="{{ route('admin.expertise.index') }}" class="btn-maroon-outline">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="admin-form-card">
        <form action="{{ $item ? route('admin.expertise.update', $item->id) : route('admin.expertise.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label-admin">Title (English) <span style="color:#e62760;">*</span></label>
                    <input type="text" name="title_en" class="form-control-admin"
                        placeholder="e.g. Building Construction" value="{{ old('title_en', $item->title_en ?? '') }}"
                        required>
                    @error('title_en')
                        <p style="color:#e62760;font-size:12px;margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label-admin">Title (Arabic) <span style="color:#e62760;">*</span></label>
                    <input type="text" name="title_ar" class="form-control-admin" dir="rtl"
                        placeholder="مثال: إنشاء المباني" value="{{ old('title_ar', $item->title_ar ?? '') }}" required>
                    @error('title_ar')
                        <p style="color:#e62760;font-size:12px;margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label-admin">Upload Image <span style="color:#e62760;">*</span></label>
                    <input type="file" name="image" id="imageUploadInput" class="form-control-admin" accept="image/*"
                        {{ $item ? '' : 'required' }}>
                    @error('image')
                        <p style="color:#e62760;font-size:12px;margin-top:4px;">{{ $message }}</p>
                    @enderror
                    <p style="font-size:12px;color:#888;margin-top:6px;">Upload JPG, PNG, or WEBP image. Existing image is
                        kept if you do not choose a new one.</p>
                </div>

                <!-- Image Preview -->
                <div class="col-12" id="imagePreviewWrap" style="{{ $item->image_url ?? '' ? '' : 'display:none;' }}">
                    <label class="form-label-admin">Preview</label>
                    <img id="imagePreview" src="{{ $item->image_url ?? '' }}"
                        data-default-src="{{ $item->image_url ?? '' }}" alt="Preview"
                        style="height:140px;border-radius:10px;object-fit:cover;">
                </div>

                <div class="col-md-4">
                    <label class="form-label-admin">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control-admin"
                        value="{{ old('sort_order', $item->sort_order ?? 0) }}" min="0">
                </div>

                <div class="col-md-4 d-flex align-items-end pb-1">
                    <div>
                        <label class="form-label-admin">Active</label>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_active"
                                {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn-maroon">
                        <i class="fa-solid fa-floppy-disk"></i> {{ $item ? 'Update Expertise' : 'Save Expertise' }}
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        const imageUploadInput = document.getElementById('imageUploadInput');
        const previewWrap = document.getElementById('imagePreviewWrap');
        const previewImg = document.getElementById('imagePreview');
        const defaultSrc = previewImg.dataset.defaultSrc || '';

        imageUploadInput.addEventListener('change', function() {
            const file = this.files && this.files[0];

            if (file) {
                previewWrap.style.display = 'block';
                previewImg.src = URL.createObjectURL(file);
                return;
            }

            if (defaultSrc) {
                previewWrap.style.display = 'block';
                previewImg.src = defaultSrc;
                return;
            }

            previewWrap.style.display = 'none';
        });
    </script>
@endpush
