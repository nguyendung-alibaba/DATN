@extends('admin.layouts.admin')

@section('title', 'Chỉnh sửa sản phẩm')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Chỉnh sửa sản phẩm: {{ $sanpham->ten_san_pham }}</h1>
        <a href="{{ route('sanpham.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    {{-- HIỂN THỊ MỘT KHỐI TỔNG HỢP LỖI (NẾU CÓ) --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Rất tiếc, đã có lỗi xảy ra:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('sanpham.update', $sanpham->product_id) }}" method="POST" enctype="multipart/form-data" id="product-form">
        @csrf
        @method('PUT')
        <div class="row">
            {{-- ======================================================= --}}
            {{-- ======================= CỘT TRÁI - THÔNG TIN CHÍNH ======================= --}}
            {{-- ======================================================= --}}
            <div class="col-lg-8">
                {{-- THÔNG TIN CƠ BẢN --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Thông tin cơ bản</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="ten_san_pham" class="form-label fw-bold">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" name="ten_san_pham" class="form-control @error('ten_san_pham') is-invalid @enderror" id="ten_san_pham" value="{{ old('ten_san_pham', $sanpham->ten_san_pham) }}">
                            @error('ten_san_pham')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="mo_ta_ngan" class="form-label fw-bold">Mô tả ngắn</label>
                            <textarea name="mo_ta_ngan" class="form-control @error('mo_ta_ngan') is-invalid @enderror" id="mo_ta_ngan" rows="3">{{ old('mo_ta_ngan', $sanpham->mo_ta_ngan) }}</textarea>
                            @error('mo_ta_ngan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="mo_ta_chi_tiet" class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea name="mo_ta_chi_tiet" class="form-control @error('mo_ta_chi_tiet') is-invalid @enderror" id="mo_ta_chi_tiet" rows="7">{{ old('mo_ta_chi_tiet', $sanpham->mo_ta_chi_tiet) }}</textarea>
                            @error('mo_ta_chi_tiet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- GIÁ BÁN & TỒN KHO CHÍNH --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Giá & Tồn kho chính</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="gia_goc" class="form-label">Giá gốc</label>
                                    <input type="number" name="gia_goc" min="0" class="form-control @error('gia_goc') is-invalid @enderror" id="gia_goc" value="{{ old('gia_goc', $sanpham->gia_goc ?? 0) }}">
                                    @error('gia_goc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="gia_ban" class="form-label fw-bold">Giá bán <span class="text-danger">*</span></label>
                                    <input type="number" name="gia_ban" min="0" class="form-control @error('gia_ban') is-invalid @enderror" id="gia_ban" value="{{ old('gia_ban', $sanpham->gia_ban) }}">
                                    @error('gia_ban')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="so_luong_ton" class="form-label">Tồn kho chính</label>
                                    <input type="number" name="so_luong_ton" min="0" class="form-control @error('so_luong_ton') is-invalid @enderror" id="so_luong_ton" value="{{ old('so_luong_ton', $sanpham->so_luong_ton ?? 0) }}">
                                    @error('so_luong_ton')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <small class="form-text text-muted">Giá & Tồn kho chính sẽ được áp dụng nếu sản phẩm không có biến thể nào.</small>
                    </div>
                </div>

                {{-- CẤU HÌNH SẢN PHẨM (Thông số kỹ thuật) --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Cấu hình sản phẩm (Thông số kỹ thuật)</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="man_hinh" class="form-label">Màn hình</label>
                                <select name="man_hinh" id="man_hinh" class="form-select @error('man_hinh') is-invalid @enderror">
                                    <option value="">-- Chọn màn hình --</option>
                                    <option value="6.1 inch OLED" @selected(old('man_hinh', $sanpham->cauHinh->man_hinh ?? '') == '6.1 inch OLED')>6.1 inch OLED</option>
                                    <option value="6.7 inch OLED" @selected(old('man_hinh', $sanpham->cauHinh->man_hinh ?? '') == '6.7 inch OLED')>6.7 inch OLED</option>
                                    <option value="6.5 inch AMOLED" @selected(old('man_hinh', $sanpham->cauHinh->man_hinh ?? '') == '6.5 inch AMOLED')>6.5 inch AMOLED</option>
                                    <option value="6.8 inch Dynamic AMOLED 2X" @selected(old('man_hinh', $sanpham->cauHinh->man_hinh ?? '') == '6.8 inch Dynamic AMOLED 2X')>6.8 inch Dynamic AMOLED 2X</option>
                                    <option value="6.67 inch AMOLED" @selected(old('man_hinh', $sanpham->cauHinh->man_hinh ?? '') == '6.67 inch AMOLED')>6.67 inch AMOLED</option>
                                    <option value="6.73 inch LTPO AMOLED" @selected(old('man_hinh', $sanpham->cauHinh->man_hinh ?? '') == '6.73 inch LTPO AMOLED')>6.73 inch LTPO AMOLED</option>
                                    <option value="Khác" @selected(old('man_hinh', $sanpham->cauHinh->man_hinh ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('man_hinh')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="chip" class="form-label">Chip</label>
                                <select name="chip" id="chip" class="form-select @error('chip') is-invalid @enderror">
                                    <option value="">-- Chọn chip --</option>
                                    <option value="Apple A17 Bionic" @selected(old('chip', $sanpham->cauHinh->chip ?? '') == 'Apple A17 Bionic')>Apple A17 Bionic</option>
                                    <option value="Apple M1" @selected(old('chip', $sanpham->cauHinh->chip ?? '') == 'Apple M1')>Apple M1</option>
                                    <option value="Snapdragon 8 Gen 3" @selected(old('chip', $sanpham->cauHinh->chip ?? '') == 'Snapdragon 8 Gen 3')>Snapdragon 8 Gen 3</option>
                                    <option value="Exynos 2400" @selected(old('chip', $sanpham->cauHinh->chip ?? '') == 'Exynos 2400')>Exynos 2400</option>
                                    <option value="MediaTek Dimensity 9300" @selected(old('chip', $sanpham->cauHinh->chip ?? '') == 'MediaTek Dimensity 9300')>MediaTek Dimensity 9300</option>
                                    <option value="Khác" @selected(old('chip', $sanpham->cauHinh->chip ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('chip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="ram" class="form-label">RAM</label>
                                <select name="ram" id="ram" class="form-select @error('ram') is-invalid @enderror">
                                    <option value="">-- Chọn RAM --</option>
                                    <option value="4GB" @selected(old('ram', $sanpham->cauHinh->ram ?? '') == '4GB')>4GB</option>
                                    <option value="6GB" @selected(old('ram', $sanpham->cauHinh->ram ?? '') == '6GB')>6GB</option>
                                    <option value="8GB" @selected(old('ram', $sanpham->cauHinh->ram ?? '') == '8GB')>8GB</option>
                                    <option value="12GB" @selected(old('ram', $sanpham->cauHinh->ram ?? '') == '12GB')>12GB</option>
                                    <option value="16GB" @selected(old('ram', $sanpham->cauHinh->ram ?? '') == '16GB')>16GB</option>
                                    <option value="Khác" @selected(old('ram', $sanpham->cauHinh->ram ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('ram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="rom" class="form-label">ROM</label>
                                <select name="rom" id="rom" class="form-select @error('rom') is-invalid @enderror">
                                    <option value="">-- Chọn ROM --</option>
                                    <option value="64GB" @selected(old('rom', $sanpham->cauHinh->rom ?? '') == '64GB')>64GB</option>
                                    <option value="128GB" @selected(old('rom', $sanpham->cauHinh->rom ?? '') == '128GB')>128GB</option>
                                    <option value="256GB" @selected(old('rom', $sanpham->cauHinh->rom ?? '') == '256GB')>256GB</option>
                                    <option value="512GB" @selected(old('rom', $sanpham->cauHinh->rom ?? '') == '512GB')>512GB</option>
                                    <option value="1TB" @selected(old('rom', $sanpham->cauHinh->rom ?? '') == '1TB')>1TB</option>
                                    <option value="Khác" @selected(old('rom', $sanpham->cauHinh->rom ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('rom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="camera_sau" class="form-label">Camera Sau</label>
                                <select name="camera_sau" id="camera_sau" class="form-select @error('camera_sau') is-invalid @enderror">
                                    <option value="">-- Chọn Camera Sau --</option>
                                    <option value="Dual 12MP" @selected(old('camera_sau', $sanpham->cauHinh->camera_sau ?? '') == 'Dual 12MP')>Dual 12MP</option>
                                    <option value="Triple 48MP" @selected(old('camera_sau', $sanpham->cauHinh->camera_sau ?? '') == 'Triple 48MP')>Triple 48MP</option>
                                    <option value="108MP + Ultra-wide + Telephoto" @selected(old('camera_sau', $sanpham->cauHinh->camera_sau ?? '') == '108MP + Ultra-wide + Telephoto')>108MP + Ultra-wide + Telephoto</option>
                                    <option value="200MP + Ultra-wide + Telephoto" @selected(old('camera_sau', $sanpham->cauHinh->camera_sau ?? '') == '200MP + Ultra-wide + Telephoto')>200MP + Ultra-wide + Telephoto</option>
                                    <option value="Khác" @selected(old('camera_sau', $sanpham->cauHinh->camera_sau ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('camera_sau')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="camera_truoc" class="form-label">Camera Trước</label>
                                <select name="camera_truoc" id="camera_truoc" class="form-select @error('camera_truoc') is-invalid @enderror">
                                    <option value="">-- Chọn Camera Trước --</option>
                                    <option value="12MP" @selected(old('camera_truoc', $sanpham->cauHinh->camera_truoc ?? '') == '12MP')>12MP</option>
                                    <option value="32MP" @selected(old('camera_truoc', $sanpham->cauHinh->camera_truoc ?? '') == '32MP')>32MP</option>
                                    <option value="50MP" @selected(old('camera_truoc', $sanpham->cauHinh->camera_truoc ?? '') == '50MP')>50MP</option>
                                    <option value="Khác" @selected(old('camera_truoc', $sanpham->cauHinh->camera_truoc ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('camera_truoc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dung_luong_pin" class="form-label">Dung lượng pin</label>
                                <select name="dung_luong_pin" id="dung_luong_pin" class="form-select @error('dung_luong_pin') is-invalid @enderror">
                                    <option value="">-- Chọn dung lượng pin --</option>
                                    <option value="3279 mAh" @selected(old('dung_luong_pin', $sanpham->cauHinh->dung_luong_pin ?? '') == '3279 mAh')>3279 mAh (iPhone 15)</option>
                                    <option value="4441 mAh" @selected(old('dung_luong_pin', $sanpham->cauHinh->dung_luong_pin ?? '') == '4441 mAh')>4441 mAh (iPhone 15 Pro Max)</option>
                                    <option value="5000 mAh" @selected(old('dung_luong_pin', $sanpham->cauHinh->dung_luong_pin ?? '') == '5000 mAh')>5000 mAh</option>
                                    <option value="4800 mAh" @selected(old('dung_luong_pin', $sanpham->cauHinh->dung_luong_pin ?? '') == '4800 mAh')>4800 mAh</option>
                                    <option value="Khác" @selected(old('dung_luong_pin', $sanpham->cauHinh->dung_luong_pin ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('dung_luong_pin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="he_dieu_hanh" class="form-label">Hệ điều hành</label>
                                <select name="he_dieu_hanh" id="he_dieu_hanh" class="form-select @error('he_dieu_hanh') is-invalid @enderror">
                                    <option value="">-- Chọn hệ điều hành --</option>
                                    <option value="iOS" @selected(old('he_dieu_hanh', $sanpham->cauHinh->he_dieu_hanh ?? '') == 'iOS')>iOS</option>
                                    <option value="Android" @selected(old('he_dieu_hanh', $sanpham->cauHinh->he_dieu_hanh ?? '') == 'Android')>Android</option>
                                    <option value="HyperOS" @selected(old('he_dieu_hanh', $sanpham->cauHinh->he_dieu_hanh ?? '') == 'HyperOS')>HyperOS</option>
                                    <option value="Khác" @selected(old('he_dieu_hanh', $sanpham->cauHinh->he_dieu_hanh ?? '') == 'Khác')>Khác (nhập thủ công)</option>
                                </select>
                                @error('he_dieu_hanh')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BIẾN THỂ SẢN PHẨM --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold">Biến thể sản phẩm</h6>
                        <button type="button" class="btn btn-sm btn-light" id="add-variant-btn">
                            <i class="fas fa-plus"></i> Thêm biến thể
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="variants-container">
                            @foreach($sanpham->variants as $index => $variant)
                                <div class="variant-item mb-3 border p-3 bg-light position-relative">
                                    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                    <div class="row g-3">
                                        {{-- MÀU SẮC --}}
                                        <div class="col-md-6 col-lg-3">
                                            <label class="form-label">Màu sắc</label>
                                            <select class="form-select @error('variants.'.$index.'.color_id') is-invalid @enderror" name="variants[{{ $index }}][color_id]">
                                                <option value="">-- Chọn màu --</option>
                                                @foreach($colors as $color)
                                                    <option value="{{ $color->id }}" @selected(old('variants.'.$index.'.color_id', $variant->color_id) == $color->id)>
                                                        {{ $color->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('variants.'.$index.'.color_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        {{-- KÍCH THƯỚC --}}
                                        <div class="col-md-6 col-lg-3">
                                            <label class="form-label">Kích thước</label>
                                            <select class="form-select @error('variants.'.$index.'.size_id') is-invalid @enderror" name="variants[{{ $index }}][size_id]">
                                                <option value="">-- Chọn size --</option>
                                                @foreach($sizes as $size)
                                                    <option value="{{ $size->id }}" @selected(old('variants.'.$index.'.size_id', $variant->size_id) == $size->id)>
                                                        {{ $size->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('variants.'.$index.'.size_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        {{-- GIÁ --}}
                                        <div class="col-md-6 col-lg-3">
                                            <label class="form-label">Giá</label>
                                            <input type="number" min="0" class="form-control @error('variants.'.$index.'.price') is-invalid @enderror" name="variants[{{ $index }}][price]" value="{{ old('variants.'.$index.'.price', $variant->price) }}">
                                            @error('variants.'.$index.'.price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        {{-- SỐ LƯỢNG --}}
                                        <div class="col-md-6 col-lg-3">
                                            <label class="form-label">Số lượng</label>
                                            <input type="number" min="0" class="form-control @error('variants.'.$index.'.quantity') is-invalid @enderror" name="variants[{{ $index }}][quantity]" value="{{ old('variants.'.$index.'.quantity', $variant->quantity) }}">
                                            @error('variants.'.$index.'.quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        {{-- HÌNH ẢNH --}}
                                        <div class="col-12">
                                            <label class="form-label">Hình ảnh biến thể</label>
                                            <input type="file" class="form-control @error('variants.'.$index.'.thumbnail') is-invalid @enderror" name="variants[{{ $index }}][thumbnail]" accept="image/*">
                                            <input type="hidden" name="variants[{{ $index }}][current_thumbnail]" value="{{ $variant->thumbnail }}">
                                            @error('variants.'.$index.'.thumbnail')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror

                                            @if($variant->thumbnail)
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/' . $variant->thumbnail) }}" alt="Ảnh hiện tại" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                                                    <small class="d-block text-muted">Chọn file mới để thay thế ảnh này.</small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-danger position-absolute remove-variant" style="top: 10px; right: 10px;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            @endforeach
                            @if($sanpham->variants->isEmpty() && !is_array(old('variants')))
                                <div class="text-muted text-center py-3" id="no-variants-message">Chưa có biến thể nào được thêm. Nhấn "Thêm biến thể" để bắt đầu.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ======================================================== --}}
            {{-- ======================= CỘT PHẢI - THÔNG TIN BỔ SUNG & HÌNH ẢNH ======================= --}}
            {{-- ======================================================== --}}
            <div class="col-lg-4">
                {{-- DANH MỤC & THƯƠNG HIỆU --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Phân loại</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="category_id" class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($danhmucs as $dm)
                                    <option value="{{ $dm->category_id }}" @selected(old('category_id', $sanpham->category_id) == $dm->category_id)>
                                        {{ $dm->ten_danh_muc }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="brand_id" class="form-label fw-bold">Thương hiệu</label>
                            <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
                                <option value="">-- Chọn thương hiệu --</option>
                                @foreach($thuonghieus as $th)
                                    <option value="{{ $th->brand_id }}" @selected(old('brand_id', $sanpham->brand_id) == $th->brand_id)>
                                        {{ $th->ten_thuong_hieu }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- ẢNH SẢN PHẨM CHÍNH --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Ảnh sản phẩm chính <span class="text-danger">*</span></h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="image" class="form-label">Chọn ảnh chính</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mt-3 text-center border p-2 rounded">
                            @if($sanpham->image)
                                <img id="image-preview" src="{{ asset('storage/' . $sanpham->image) }}" alt="Ảnh xem trước" style="max-width: 100%; max-height: 200px; border-radius: 5px;">
                            @else
                                <img id="image-preview" src="#" alt="Ảnh xem trước" style="display:none; max-width: 100%; max-height: 200px; border-radius: 5px;">
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ẢNH SẢN PHẨM PHỤ --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Ảnh sản phẩm phụ</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="extra_images" class="form-label">Chọn ảnh phụ (có thể chọn nhiều)</label>
                            <input type="file" name="extra_images[]" id="extra_images" multiple class="form-control @error('extra_images.*') is-invalid @enderror" accept="image/*">
                            @error('extra_images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mt-3 image-gallery row row-cols-3 g-2">
                            @if($sanpham->images->count() > 0)
                                @foreach($sanpham->images as $extra_image)
                                    <div class="col position-relative">
                                        <img src="{{ asset('storage/' . $extra_image->path) }}" class="img-thumbnail" alt="Ảnh phụ">
                                        <button type="button" class="btn btn-danger btn-sm delete-extra-image" data-image-id="{{ $extra_image->id }}" style="position: absolute; top: 5px; right: 10px;">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12 text-muted text-center">Chưa có ảnh phụ nào.</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- TRẠNG THÁI & LƯU --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Tùy chọn & Trạng thái</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $sanpham->is_featured))>
                            <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_bestseller" value="1" id="is_bestseller" @checked(old('is_bestseller', $sanpham->is_bestseller))>
                            <label class="form-check-label" for="is_bestseller">Sản phẩm bán chạy</label>
                        </div>
                        <hr>
                        <p class="mb-2 fw-bold">Trạng thái hiển thị:</p>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="trang_thai" id="status_active" value="1" @checked(old('trang_thai', $sanpham->trang_thai) == 1)>
                            <label class="form-check-label" for="status_active">Hiển thị</label>
                        </div>
                        <div class="form-check form-check-inline mb-3">
                            <input class="form-check-input" type="radio" name="trang_thai" id="status_inactive" value="0" @checked(old('trang_thai', $sanpham->trang_thai) == 0)>
                            <label class="form-check-label" for="status_inactive">Ẩn</label>
                        </div>
                        @error('trang_thai')
                           <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <hr>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Cập nhật sản phẩm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('styles')
<style>
    .variant-item:last-child {
        margin-bottom: 0 !important;
    }

    .invalid-feedback {
        display: block !important;
    }

    .image-gallery img {
        width: 100%;
        height: 100px; /* Chiều cao cố định cho ảnh phụ */
        object-fit: cover; /* Đảm bảo ảnh không bị méo */
    }
</style>
@endsection

@section('scripts')
{{-- Thêm các thư viện cần thiết --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>
<script>
    // Hàm xem trước ảnh chính
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('image-preview');
            preview.src = reader.result;
            preview.style.display = 'block';
        }
        if (event.target.files.length > 0) {
            reader.readAsDataURL(event.target.files[0]);
        } else {
            // If no file is selected, hide preview or show existing if any
            const existingImage = "{{ asset('storage/' . ($sanpham->image ?? '')) }}";
            const preview = document.getElementById('image-preview');
            if (existingImage && existingImage.endsWith('{{ $sanpham->image ?? '' }}')) { // Check if it's the actual existing image
                preview.src = existingImage;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }
    }

    // Hàm khởi tạo sự kiện cho một item biến thể
    function initVariantEvents(variantElement) {
        variantElement.querySelector('.remove-variant').addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa biến thể này?')) {
                const variantId = variantElement.querySelector('input[name*="[id]"]');
                if (variantId && variantId.value) {
                    // Nếu là biến thể đã tồn tại, cần gửi request xóa lên server
                    // Trong ví dụ này, chúng ta chỉ ẩn nó đi và có thể xử lý xóa thực tế ở backend
                    // khi form được submit hoặc thông qua một AJAX call riêng.
                    // Để đơn giản, ở đây ta chỉ xóa khỏi DOM. Backend sẽ cần logic để kiểm tra biến thể nào đã bị xóa.
                    // Ví dụ: thêm một trường hidden để đánh dấu biến thể cần xóa
                    const hiddenDeleteInput = document.createElement('input');
                    hiddenDeleteInput.type = 'hidden';
                    hiddenDeleteInput.name = 'variants_to_delete[]';
                    hiddenDeleteInput.value = variantId.value;
                    document.getElementById('product-form').appendChild(hiddenDeleteInput);
                }
                variantElement.remove();
                checkAndShowNoVariantsMessage();
            }
        });
    }

    // Kiểm tra và hiển thị/ẩn thông báo "Chưa có biến thể"
    function checkAndShowNoVariantsMessage() {
        const container = document.getElementById('variants-container');
        let noVariantsMessage = document.getElementById('no-variants-message');

        if (container.children.length === 0) {
            if (!noVariantsMessage) {
                noVariantsMessage = document.createElement('div');
                noVariantsMessage.id = 'no-variants-message';
                noVariantsMessage.className = 'text-muted text-center py-3';
                noVariantsMessage.textContent = 'Chưa có biến thể nào được thêm. Nhấn "Thêm biến thể" để bắt đầu.';
                container.appendChild(noVariantsMessage);
            }
        } else {
            if (noVariantsMessage) {
                noVariantsMessage.remove();
            }
        }
    }

    // Thêm biến thể mới
    document.getElementById('add-variant-btn').addEventListener('click', function() {
        const container = document.getElementById('variants-container');
        const index = 'new_' + Date.now(); // Sử dụng timestamp để tạo index duy nhất cho biến thể mới

        const variantTemplate = `
            <div class="variant-item mb-3 border p-3 position-relative">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label">Màu sắc</label>
                        <select class="form-select" name="variants[${index}][color_id]">
                            <option value="">-- Chọn màu --</option>
                            @foreach($colors as $color)
                                <option value="{{ $color->id }}">{{ $color->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label">Kích thước</label>
                        <select class="form-select" name="variants[${index}][size_id]">
                            <option value="">-- Chọn size --</option>
                            @foreach($sizes as $size)
                                <option value="{{ $size->id }}">{{ $size->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label">Giá</label>
                        <input type="number" min="0" class="form-control" name="variants[${index}][price]" placeholder="Giá biến thể">
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label">Số lượng</label>
                        <input type="number" min="0" class="form-control" name="variants[${index}][quantity]" placeholder="Số lượng biến thể">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Hình ảnh biến thể</label>
                        <input type="file" class="form-control" name="variants[${index}][thumbnail]" accept="image/*">
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-danger position-absolute remove-variant" style="top: 10px; right: 10px;">
                    <i class="fas fa-trash"></i>
                </button>
            </div>`;

        container.insertAdjacentHTML('beforeend', variantTemplate);
        initVariantEvents(container.lastElementChild);
        checkAndShowNoVariantsMessage();
    });

    // Gắn sự kiện xóa cho các ảnh phụ hiện có
    document.querySelectorAll('.delete-extra-image').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa ảnh phụ này?')) {
                const imageId = this.dataset.imageId;
                // Thêm input hidden để backend biết ảnh nào cần xóa
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'images_to_delete[]';
                hiddenInput.value = imageId;
                document.getElementById('product-form').appendChild(hiddenInput);
                this.closest('.col').remove(); // Xóa khỏi DOM
            }
        });
    });


    // Gắn sự kiện cho các biến thể đã có khi tải trang
    document.querySelectorAll('.variant-item').forEach(initVariantEvents);

    // Kiểm tra thông báo khi tải trang
    document.addEventListener('DOMContentLoaded', checkAndShowNoVariantsMessage);
</script>
@endsection