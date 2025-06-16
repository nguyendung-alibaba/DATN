@extends('admin.layouts.admin')

@section('content')
    <div class="container">
        <h1>Thêm sản phẩm mới</h1>
        {{-- Đảm bảo có enctype="multipart/form-data" để upload file --}}
        <form action="{{ route('sanpham.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Hiển thị lỗi validation chung --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
                <label for="ten_san_pham" class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                <input type="text" id="ten_san_pham" name="ten_san_pham" class="form-control @error('ten_san_pham') is-invalid @enderror"
                       value="{{ old('ten_san_pham') }}" required>
                @error('ten_san_pham')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="slug" class="form-label">Slug (Tùy chọn)</label>
                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                       value="{{ old('slug') }}">
                <small class="form-text text-muted">Để trống để tự động tạo từ Tên sản phẩm.</small>
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
                <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($danhmucs as $dm)
                        <option value="{{ $dm->category_id }}" {{ old('category_id') == $dm->category_id ? 'selected' : '' }}>
                            {{ $dm->ten_danh_muc }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="brand_id" class="form-label">Thương hiệu</label>
                <select name="brand_id" id="brand_id" class="form-control @error('brand_id') is-invalid @enderror">
                    <option value="">-- Chọn thương hiệu --</option>
                    @foreach($thuonghieus as $th)
                        <option value="{{ $th->brand_id }}" {{ old('brand_id') == $th->brand_id ? 'selected' : '' }}>
                            {{ $th->ten_thuong_hieu }}
                        </option>
                    @endforeach
                </select>
                @error('brand_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Hình ảnh sản phẩm chính</label>
                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
                <img id="preview" src="#" alt="Ảnh xem trước" style="display:none; max-width: 200px; margin-top: 10px;">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gia_ban" class="form-label">Giá bán <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="gia_ban" id="gia_ban" class="form-control @error('gia_ban') is-invalid @enderror"
                       value="{{ old('gia_ban') }}" required min="0">
                @error('gia_ban')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gia_goc" class="form-label">Giá gốc (Tùy chọn)</label>
                <input type="number" step="0.01" name="gia_goc" id="gia_goc" class="form-control @error('gia_goc') is-invalid @enderror"
                       value="{{ old('gia_goc', 0) }}" min="0">
                @error('gia_goc')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="so_luong_ton" class="form-label">Số lượng tồn kho chính (Tùy chọn)</label>
                <input type="number" name="so_luong_ton" id="so_luong_ton" class="form-control @error('so_luong_ton') is-invalid @enderror"
                       value="{{ old('so_luong_ton', 0) }}" min="0">
                <small class="form-text text-muted">Chỉ cần thiết nếu sản phẩm không có biến thể.</small>
                @error('so_luong_ton')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="mo_ta_ngan" class="form-label">Mô tả ngắn</label>
                <textarea name="mo_ta_ngan" id="mo_ta_ngan" class="form-control @error('mo_ta_ngan') is-invalid @enderror" rows="3">{{ old('mo_ta_ngan') }}</textarea>
                @error('mo_ta_ngan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="mo_ta_chi_tiet" class="form-label">Mô tả chi tiết</label>
                <textarea name="mo_ta_chi_tiet" id="mo_ta_chi_tiet" class="form-control @error('mo_ta_chi_tiet') is-invalid @enderror" rows="5">{{ old('mo_ta_chi_tiet') }}</textarea>
                @error('mo_ta_chi_tiet')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr>
            <h4>Biến thể sản phẩm</h4>
            <small class="form-text text-muted mb-3 d-block">Thêm các biến thể (màu sắc, kích thước) và ảnh riêng cho từng biến thể.</small>

            <div id="variants-wrapper">
                {{-- Các biến thể sẽ được thêm vào đây bằng JavaScript --}}
                @if(old('variants'))
                    @foreach(old('variants') as $index => $oldVariant)
                        @include('admin.sanpham._variant_row', [
                            'index' => $index,
                            'colors' => $colors,
                            'sizes' => $sizes,
                            'oldVariant' => $oldVariant
                        ])
                    @endforeach
                @endif
            </div>
            <button type="button" onclick="addVariant()" class="btn btn-secondary mb-3">+ Thêm biến thể</button>
            <hr>

            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                       id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_bestseller" value="1"
                       id="is_bestseller" {{ old('is_bestseller') ? 'checked' : '' }}>
                <label class="form-check-label" for="is_bestseller">Sản phẩm bán chạy</label>
            </div>

            <input type="hidden" name="trang_thai" value="1">
            {{-- Slug sẽ được tạo hoặc cập nhật trong controller, không cần hidden input này nữa trừ khi bạn muốn gửi slug thủ công --}}
            {{-- <input type="hidden" name="slug" value="{{ old('slug', Str::slug(old('ten_san_pham', ''))) }}"> --}}

            <button type="submit" class="btn btn-success mt-3">Lưu sản phẩm</button>
        </form>
    </div>

    {{-- Kịch bản xem trước ảnh chính --}}
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var output = document.getElementById('preview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            } else {
                // Nếu không có file được chọn, ẩn ảnh preview
                document.getElementById('preview').style.display = 'none';
                document.getElementById('preview').src = '#';
            }
        }
    </script>

    {{-- Kịch bản thêm biến thể --}}
    <script>
        let variantIndex = {{ old('variants') ? count(old('variants')) : 0 }}; // Bắt đầu index từ số lượng biến thể cũ nếu có

        function addVariant() {
            const wrapper = document.getElementById('variants-wrapper');
            let row = document.createElement('div');
            row.className = 'variant-row row g-3 mb-3 p-3 border rounded align-items-end'; // Thêm border và padding cho dễ nhìn

            row.innerHTML = `
                <div class="col-md-3">
                    <label class="form-label">Màu sắc <span class="text-danger">*</span></label>
                    <select name="variants[${variantIndex}][color_id]" class="form-control">
                        <option value="">Chọn màu</option>
                        @foreach($colors as $color)
                            <option value="{{ $color->id }}">{{ $color->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kích thước <span class="text-danger">*</span></label>
                    <select name="variants[${variantIndex}][size_id]" class="form-control">
                        <option value="">Chọn size</option>
                        @foreach($sizes as $size)
                            <option value="{{ $size->id }}">{{ $size->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Giá</label>
                    <input type="number" name="variants[${variantIndex}][price]" placeholder="Giá" min="0" step="0.01" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Số lượng</label>
                    <input type="number" name="variants[${variantIndex}][quantity]" placeholder="Số lượng" min="0" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Ảnh biến thể</label>
                    <input type="file" name="variants[${variantIndex}][thumbnail]" class="form-control">
                </div>
                <div class="col-md-1 d-flex align-items-center">
                    <button type="button" onclick="this.closest('.variant-row').remove()" class="btn btn-danger btn-sm mt-auto">Xóa</button>
                </div>
            `;
            wrapper.appendChild(row);
            variantIndex++;
        }

        // Tự động thêm một biến thể ban đầu khi trang tải (tùy chọn)
        document.addEventListener('DOMContentLoaded', function() {
            // Chỉ thêm biến thể ban đầu nếu không có dữ liệu old('variants')
            if (variantIndex === 0) {
                addVariant();
            }
        });
    </script>
@endsection