@extends('layouts.admin')
@section('page-title', $project ? 'Edit Project' : 'Add Project')

@section('content')

    <div class="section-header">
        <h4><i class="fa-solid fa-building me-2"
                style="color:#8A1538;"></i>{{ $project ? 'Edit Project' : 'Add New Project' }}</h4>
        <a href="{{ route('admin.projects.index') }}" class="btn-maroon-outline">
            <i class="fa-solid fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="admin-form-card">
        <form action="{{ $project ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if ($project)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label-admin">Title (English) <span style="color:#e62760;">*</span></label>
                    <input type="text" name="title_en" class="form-control-admin"
                        placeholder="e.g. Renovation & Maintenance Works"
                        value="{{ old('title_en', $project->title_en ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-admin">Title (Arabic) <span style="color:#e62760;">*</span></label>
                    <input type="text" name="title_ar" class="form-control-admin" dir="rtl"
                        placeholder="مثال: أعمال التجديد والصيانة" value="{{ old('title_ar', $project->title_ar ?? '') }}"
                        required>
                </div>

                <div class="col-12">
                    <label class="form-label-admin">Description (English) <span style="color:#e62760;">*</span></label>
                    <textarea name="description_en" class="form-control-admin" rows="3" placeholder="Project description..." required>{{ old('description_en', $project->description_en ?? '') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label-admin">Description (Arabic) <span style="color:#e62760;">*</span></label>
                    <textarea name="description_ar" class="form-control-admin" rows="3" dir="rtl" placeholder="وصف المشروع..."
                        required>{{ old('description_ar', $project->description_ar ?? '') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label-admin">Location (English) <span style="color:#e62760;">*</span></label>
                    <input type="text" name="location_en" class="form-control-admin" placeholder="e.g. Doha, Qatar"
                        value="{{ old('location_en', $project->location_en ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-admin">Location (Arabic) <span style="color:#e62760;">*</span></label>
                    <input type="text" name="location_ar" class="form-control-admin" dir="rtl"
                        placeholder="مثال: الدوحة، قطر" value="{{ old('location_ar', $project->location_ar ?? '') }}"
                        required>
                </div>

                <div class="col-md-4">
                    <label class="form-label-admin">Category <span style="color:#e62760;">*</span></label>
                    <select name="category" class="form-control-admin" required>
                        <option value="">-- Select --</option>
                        <option value="commercial"
                            {{ old('category', $project->category ?? '') == 'commercial' ? 'selected' : '' }}>Commercial &
                            Admin</option>
                        <option value="industrial"
                            {{ old('category', $project->category ?? '') == 'industrial' ? 'selected' : '' }}>Industrial
                            Solutions</option>
                        <option value="infrastructure"
                            {{ old('category', $project->category ?? '') == 'infrastructure' ? 'selected' : '' }}>
                            Infrastructure & Civil</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label-admin">Status (English)</label>
                    <input type="text" name="status_en" class="form-control-admin" placeholder="e.g. Ongoing, Completed"
                        value="{{ old('status_en', $project->status_en ?? 'Ongoing') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label-admin">Status (Arabic)</label>
                    <input type="text" name="status_ar" class="form-control-admin" dir="rtl"
                        placeholder="مثال: جارٍ، مكتمل" value="{{ old('status_ar', $project->status_ar ?? 'جارٍ') }}">
                </div>

                <div class="col-12">
                    <label class="form-label-admin">Upload Image <span style="color:#e62760;">*</span></label>
                    <input type="file" name="image" id="projImgInput" class="form-control-admin" accept="image/*"
                        {{ $project ? '' : 'required' }}>
                    <p style="font-size:12px;color:#888;margin-top:6px;">Upload JPG, PNG, or WEBP image. Existing image is
                        kept if you do not choose a new one.</p>
                </div>

                <div class="col-12" id="projImgWrap" style="{{ $project->image_url ?? '' ? '' : 'display:none;' }}">
                    <label class="form-label-admin">Preview</label>
                    <img id="projImgPreview" src="{{ $project->image_url ?? '' }}"
                        data-default-src="{{ $project->image_url ?? '' }}" alt="Preview"
                        style="height:140px;border-radius:10px;object-fit:cover;">
                </div>

                <div class="col-md-4">
                    <label class="form-label-admin">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control-admin"
                        value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0">
                </div>

                <div class="col-md-4 d-flex align-items-end pb-1">
                    <div>
                        <label class="form-label-admin">Active</label>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_active"
                                {{ old('is_active', $project->is_active ?? true) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn-maroon">
                        <i class="fa-solid fa-floppy-disk"></i> {{ $project ? 'Update Project' : 'Save Project' }}
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        const imageInput = document.getElementById('projImgInput');
        const previewWrap = document.getElementById('projImgWrap');
        const previewImg = document.getElementById('projImgPreview');
        const defaultSrc = previewImg.dataset.defaultSrc || '';

        imageInput.addEventListener('change', function() {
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
