@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Thêm sản phẩm mới</h4>
                    <a href="{{ route('sanpham.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <!-- Hiển thị lỗi validation -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle"></i> Có lỗi xảy ra:</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Hiển thị thông báo thành công/lỗi -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('sanpham.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf

                        <div class="row">
                            <!-- Cột trái - Thông tin cơ bản -->
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Thông tin cơ bản</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label for="ten_san_pham" class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                                                    <input type="text" 
                                                           id="ten_san_pham" 
                                                           name="ten_san_pham" 
                                                           class="form-control @error('ten_san_pham') is-invalid @enderror" 
                                                           value="{{ old('ten_san_pham') }}" 
                                                           required
                                                           placeholder="Nhập tên sản phẩm">
                                                    @error('ten_san_pham')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="category_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
                                                    <select name="category_id" 
                                                            id="category_id" 
                                                            class="form-select @error('category_id') is-invalid @enderror" 
                                                            required>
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
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="brand_id" class="form-label">Thương hiệu</label>
                                                    <select name="brand_id" 
                                                            id="brand_id" 
                                                            class="form-select @error('brand_id') is-invalid @enderror">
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
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="gia_goc" class="form-label">Giá gốc</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">₫</span>
                                                        <input type="number" 
                                                               step="1000" 
                                                               name="gia_goc" 
                                                               id="gia_goc" 
                                                               class="form-control @error('gia_goc') is-invalid @enderror" 
                                                               value="{{ old('gia_goc', 0) }}"
                                                               min="0"
                                                               placeholder="0">
                                                    </div>
                                                    @error('gia_goc')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="gia_ban" class="form-label">Giá bán <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">₫</span>
                                                        <input type="number" 
                                                               step="1000" 
                                                               name="gia_ban" 
                                                               id="gia_ban" 
                                                               class="form-control @error('gia_ban') is-invalid @enderror" 
                                                               value="{{ old('gia_ban') }}" 
                                                               required
                                                               min="0"
                                                               placeholder="0">
                                                    </div>
                                                    @error('gia_ban')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="so_luong_ton" class="form-label">Tồn kho</label>
                                                    <input type="number" 
                                                           name="so_luong_ton" 
                                                           id="so_luong_ton" 
                                                           class="form-control @error('so_luong_ton') is-invalid @enderror" 
                                                           value="{{ old('so_luong_ton', 0) }}"
                                                           min="0"
                                                           placeholder="0">
                                                    @error('so_luong_ton')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="mo_ta_ngan" class="form-label">Mô tả ngắn</label>
                                            <textarea name="mo_ta_ngan" 
                                                      id="mo_ta_ngan" 
                                                      class="form-control @error('mo_ta_ngan') is-invalid @enderror" 
                                                      rows="3"
                                                      maxlength="500"
                                                      placeholder="Nhập mô tả ngắn về sản phẩm (tối đa 500 ký tự)">{{ old('mo_ta_ngan') }}</textarea>
                                            <div class="form-text">
                                                <span id="mo_ta_ngan_count">0</span>/500 ký tự
                                            </div>
                                            @error('mo_ta_ngan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="mo_ta_chi_tiet" class="form-label">Mô tả chi tiết</label>
                                            <textarea name="mo_ta_chi_tiet" 
                                                      id="mo_ta_chi_tiet" 
                                                      class="form-control @error('mo_ta_chi_tiet') is-invalid @enderror" 
                                                      rows="5"
                                                      placeholder="Nhập mô tả chi tiết về sản phẩm">{{ old('mo_ta_chi_tiet') }}</textarea>
                                            @error('mo_ta_chi_tiet')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Biến thể sản phẩm -->
                                <div class="card mt-3">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Biến thể sản phẩm</h5>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="addVariant()">
                                            <i class="fas fa-plus"></i> Thêm biến thể
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div id="variants-wrapper">
                                            <div class="variant-row mb-3 p-3 border rounded" data-index="0">
                                                <div class="row align-items-end">
                                                    <div class="col-md-3">
                                                        <label class="form-label">Màu sắc</label>
                                                        <select name="variants[0][color_id]" class="form-select">
                                                            <option value="">Chọn màu</option>
                                                            @foreach($colors as $color)
                                                                <option value="{{ $color->id }}">{{ $color->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Kích thước</label>
                                                        <select name="variants[0][size_id]" class="form-select">
                                                            <option value="">Chọn size</option>
                                                            @foreach($sizes as $size)
                                                                <option value="{{ $size->id }}">{{ $size->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Giá</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">₫</span>
                                                            <input type="number" 
                                                                   name="variants[0][price]" 
                                                                   class="form-control" 
                                                                   placeholder="0" 
                                                                   min="0"
                                                                   step="1000">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Số lượng</label>
                                                        <input type="number" 
                                                               name="variants[0][quantity]" 
                                                               class="form-control" 
                                                               placeholder="0" 
                                                               min="0">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" 
                                                                class="btn btn-danger btn-sm w-100" 
                                                                onclick="removeVariant(this)">
                                                            <i class="fas fa-trash"></i> Xóa
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div id="no-variants" class="text-center text-muted" style="display: none;">
                                            <p>Chưa có biến thể nào. Nhấn "Thêm biến thể" để thêm mới.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cột phải - Hình ảnh và cài đặt -->
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Hình ảnh sản phẩm</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="image" class="form-label">Hình ảnh sản phẩm</label>
                                            <input type="file" 
                                                   name="image" 
                                                   id="image" 
                                                   class="form-control @error('image') is-invalid @enderror" 
                                                   accept="image/*" 
                                                   onchange="previewImage(event)">
                                            <div class="form-text">
                                                Chấp nhận: JPG, PNG, GIF, WEBP. Tối đa 2MB.
                                            </div>
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="text-center">
                                            <img id="preview" 
                                                 src="#" 
                                                 alt="Ảnh xem trước" 
                                                 class="img-fluid rounded border"
                                                 style="display:none; max-height: 300px;">
                                        </div>
                                    </div>
                                </div>

                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="mb-0">Cài đặt</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="is_featured" 
                                                   value="1" 
                                                   id="is_featured" 
                                                   {{ old('is_featured') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_featured">
                                                <strong>Sản phẩm nổi bật</strong>
                                                <small class="d-block text-muted">Hiển thị trong danh sách sản phẩm nổi bật</small>
                                            </label>
                                        </div>

                                        <div class="form-check mb-3">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="is_bestseller" 
                                                   value="1" 
                                                   id="is_bestseller" 
                                                   {{ old('is_bestseller') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_bestseller">
                                                <strong>Sản phẩm bán chạy</strong>
                                                <small class="d-block text-muted">Hiển thị trong danh sách sản phẩm bán chạy</small>
                                            </label>
                                        </div>

                                        <div class="mb-3">
                                            <label for="trang_thai" class="form-label">Trạng thái</label>
                                            <select name="trang_thai" id="trang_thai" class="form-select">
                                                <option value="1" {{ old('trang_thai', 1) == 1 ? 'selected' : '' }}>Hoạt động</option>
                                                <option value="0" {{ old('trang_thai') == 0 ? 'selected' : '' }}>Không hoạt động</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nút submit -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('sanpham.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Hủy
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Lưu sản phẩm
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let variantIndex = 1;

    // Preview image function
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        } else {
            document.getElementById('preview').style.display = 'none';
        }
    }

    // Add variant function
    function addVariant() {
        const wrapper = document.getElementById('variants-wrapper');
        const noVariants = document.getElementById('no-variants');
        
        const row = document.createElement('div');
        row.className = 'variant-row mb-3 p-3 border rounded';
        row.setAttribute('data-index', variantIndex);
        
        row.innerHTML = `
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Màu sắc</label>
                    <select name="variants[${variantIndex}][color_id]" class="form-select">
                        <option value="">Chọn màu</option>
                        @foreach($colors as $color)
                            <option value="{{ $color->id }}">{{ $color->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Kích thước</label>
                    <select name="variants[${variantIndex}][size_id]" class="form-select">
                        <option value="">Chọn size</option>
                        @foreach($sizes as $size)
                            <option value="{{ $size->id }}">{{ $size->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Giá</label>
                    <div class="input-group">
                        <span class="input-group-text">₫</span>
                        <input type="number" name="variants[${variantIndex}][price]" class="form-control" placeholder="0" min="0" step="1000">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Số lượng</label>
                    <input type="number" name="variants[${variantIndex}][quantity]" class="form-control" placeholder="0" min="0">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeVariant(this)">
                        <i class="fas fa-trash"></i> Xóa
                    </button>
                </div>
            </div>
        `;
        
        wrapper.appendChild(row);
        variantIndex++;
        
        if (noVariants) {
            noVariants.style.display = 'none';
        }
    }

    // Remove variant function
    function removeVariant(button) {
        const variantRow = button.closest('.variant-row');
        variantRow.remove();
        
        // Check if no variants left
        const wrapper = document.getElementById('variants-wrapper');
        const noVariants = document.getElementById('no-variants');
        
        if (wrapper.children.length === 0 && noVariants) {
            noVariants.style.display = 'block';
        }
    }

    // Character count for description
    document.addEventListener('DOMContentLoaded', function() {
        const moTaNgan = document.getElementById('mo_ta_ngan');
        const counter = document.getElementById('mo_ta_ngan_count');
        
        if (moTaNgan && counter) {
            // Update counter on page load
            counter.textContent = moTaNgan.value.length;
            
            // Update counter on input
            moTaNgan.addEventListener('input', function() {
                counter.textContent = this.value.length;
            });
        }
    });

    // Form validation
    document.getElementById('productForm').addEventListener('submit', function(e) {
        const tenSanPham = document.getElementById('ten_san_pham').value.trim();
        const categoryId = document.getElementById('category_id').value;
        const giaBan = document.getElementById('gia_ban').value;
        
        if (!tenSanPham) {
            e.preventDefault();
            alert('Vui lòng nhập tên sản phẩm!');
            document.getElementById('ten_san_pham').focus();
            return;
        }
        
        if (!categoryId) {
            e.preventDefault();
            alert('Vui lòng chọn danh mục!');
            document.getElementById('category_id').focus();
            return;
        }
        
        if (!giaBan || giaBan <= 0) {
            e.preventDefault();
            alert('Vui lòng nhập giá bán hợp lệ!');
            document.getElementById('gia_ban').focus();
            return;
        }
    });
</script>

<style>
    .variant-row {
        background-color: #f8f9fa;
        transition: all 0.3s ease;
    }
    
    .variant-row:hover {
        background-color: #e9ecef;
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
    }
    
    .text-danger {
        color: #dc3545!important;
    }
    
    .input-group-text {
        background-color: #e9ecef;
        border-color: #ced4da;
    }
    
    #preview {
        border: 2px dashed #dee2e6;
        padding: 10px;
    }
</style>
@endsection