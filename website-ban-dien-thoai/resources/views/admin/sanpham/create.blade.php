@extends('admin.layouts.admin')

@section('title', 'Thêm sản phẩm mới')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Thêm sản phẩm mới</h1>
        <a href="{{ route('sanpham.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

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

    <form action="{{ route('sanpham.store') }}" method="POST" enctype="multipart/form-data" id="product-form">
        @csrf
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
                            <input type="text" name="ten_san_pham" class="form-control @error('ten_san_pham') is-invalid @enderror" id="ten_san_pham" value="{{ old('ten_san_pham') }}">
                            @error('ten_san_pham')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="mo_ta_ngan" class="form-label fw-bold">Mô tả ngắn</label>
                            <textarea name="mo_ta_ngan" class="form-control @error('mo_ta_ngan') is-invalid @enderror" id="mo_ta_ngan" rows="3">{{ old('mo_ta_ngan') }}</textarea>
                            @error('mo_ta_ngan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="mo_ta_chi_tiet" class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea name="mo_ta_chi_tiet" class="form-control @error('mo_ta_chi_tiet') is-invalid @enderror" id="mo_ta_chi_tiet" rows="7">{{ old('mo_ta_chi_tiet') }}</textarea>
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
                                    <input type="number" name="gia_goc" min="0" class="form-control @error('gia_goc') is-invalid @enderror" id="gia_goc" value="{{ old('gia_goc', 0) }}">
                                    @error('gia_goc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="gia_ban" class="form-label fw-bold">Giá bán <span class="text-danger">*</span></label>
                                    <input type="number" name="gia_ban" min="0" class="form-control @error('gia_ban') is-invalid @enderror" id="gia_ban" value="{{ old('gia_ban') }}">
                                    @error('gia_ban')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="so_luong_ton" class="form-label">Tồn kho chính</label>
                                    <input type="number" name="so_luong_ton" min="0" class="form-control @error('so_luong_ton') is-invalid @enderror" id="so_luong_ton" value="{{ old('so_luong_ton', 0) }}">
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
                                <option value="{{ $dm->category_id }}" @selected(old('category_id')==$dm->category_id)>{{ $dm->ten_danh_muc }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="brand_id" class="form-label fw-bold">Thương hiệu</label>
                            <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
                                <option value="">-- Chọn thương hiệu --</option>
                                @foreach($thuonghieus as $th)
                                <option value="{{ $th->brand_id }}" @selected(old('brand_id')==$th->brand_id)>{{ $th->ten_thuong_hieu }}</option>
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
                            <img id="image-preview" src="#" alt="Ảnh xem trước" style="display:none; max-width: 100%; max-height: 200px; border-radius: 5px;">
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
                    </div>
                </div>

                {{-- TRẠNG THÁI & LƯU --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold">Tùy chọn & Trạng thái</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" @checked(old('is_featured'))>
                            <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_bestseller" value="1" id="is_bestseller" @checked(old('is_bestseller'))>
                            <label class="form-check-label" for="is_bestseller">Sản phẩm bán chạy</label>
                        </div>
                        <hr>
                        <p class="mb-2 fw-bold">Trạng thái hiển thị:</p>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="trang_thai" id="status_active" value="1" @checked(old('trang_thai', 1)==1)>
                            <label class="form-check-label" for="status_active">Hiển thị</label>
                        </div>
                        <div class="form-check form-check-inline mb-3">
                            <input class="form-check-input" type="radio" name="trang_thai" id="status_inactive" value="0" @checked(old('trang_thai', 1)==0)>
                            <label class="form-check-label" for="status_inactive">Ẩn</label>
                        </div>
                        <hr>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Lưu sản phẩm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BIẾN THỂ SẢN PHẨM --}}
        <div class="card shadow mb-4 mt-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">Biến thể sản phẩm</h6>
                <button type="button" class="btn btn-sm btn-light" id="add-variant-btn">
                    <i class="fas fa-plus"></i> Thêm biến thể
                </button>
            </div>
            <div class="card-body">
                <div id="variants-container">
                    @if(is_array(old('variants')) && count(old('variants')) > 0)
                    @foreach(old('variants') as $index => $oldVariant)
                    <div class="variant-item mb-3 p-3 border rounded position-relative">
                        <div class="row g-3">
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label">Màu sắc</label>
                                <select class="form-select @error('variants.'.$index.'.color_id') is-invalid @enderror" name="variants[{{ $index }}][color_id]">
                                    <option value="">-- Chọn màu --</option>
                                    @foreach($colors as $color)
                                    <option value="{{ $color->id }}" @selected(isset($oldVariant['color_id']) && $oldVariant['color_id']==$color->id)>{{ $color->name }}</option>
                                    @endforeach
                                </select>
                                @error('variants.'.$index.'.color_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label">Kích thước</label>
                                <select class="form-select @error('variants.'.$index.'.size_id') is-invalid @enderror" name="variants[{{ $index }}][size_id]">
                                    <option value="">-- Chọn size --</option>
                                    @foreach($sizes as $size)
                                    <option value="{{ $size->id }}" @selected(isset($oldVariant['size_id']) && $oldVariant['size_id']==$size->id)>{{ $size->name }}</option>
                                    @endforeach
                                </select>
                                @error('variants.'.$index.'.size_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label">Giá</label>
                                <input type="number" min="0" class="form-control @error('variants.'.$index.'.price') is-invalid @enderror" name="variants[{{ $index }}][price]" value="{{ $oldVariant['price'] ?? '' }}" placeholder="Giá biến thể">
                                @error('variants.'.$index.'.price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label">Số lượng</label>
                                <input type="number" min="0" class="form-control @error('variants.'.$index.'.quantity') is-invalid @enderror" name="variants[{{ $index }}][quantity]" value="{{ $oldVariant['quantity'] ?? '' }}" placeholder="Số lượng">
                                @error('variants.'.$index.'.quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ảnh biến thể</label>
                                <input type="file" class="form-control @error('variants.'.$index.'.thumbnail') is-invalid @enderror" name="variants[{{ $index }}][thumbnail]" accept="image/*">
                                @error('variants.'.$index.'.thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if(isset($oldVariant['thumbnail_url']))
                                    <div class="mt-2">
                                        <img src="{{ $oldVariant['thumbnail_url'] }}" alt="Ảnh biến thể" style="max-width: 100px; height: auto;">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm position-absolute remove-variant" style="top: 10px; right: 10px;" onclick="this.closest('.variant-item').remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endforeach
                    @else
                    <div class="text-muted text-center py-3" id="no-variants-message">Chưa có biến thể nào được thêm. Nhấn "Thêm biến thể" để bắt đầu.</div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .variant-item:last-child {
        margin-bottom: 0 !important;
    }

    .invalid-feedback {
        display: block !important;
    }
</style>
@endpush

@section('scripts')
<script>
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
            document.getElementById('image-preview').style.display = 'none';
        }
    }

    let variantCounter = {{ is_array(old('variants')) ? count(old('variants')) : 0 }};

    function addVariant() {
        const container = document.getElementById('variants-container');
        const noVariantsMessage = document.getElementById('no-variants-message');

        if (noVariantsMessage) {
            noVariantsMessage.remove();
        }

        const index = `new_${variantCounter++}`;

        const variantTemplate = `
            <div class="variant-item mb-3 p-3 border rounded position-relative">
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
                        <input type="number" min="0" class="form-control" name="variants[${index}][quantity]" placeholder="Số lượng">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ảnh biến thể</label>
                        <input type="file" class="form-control" name="variants[${index}][thumbnail]" accept="image/*">
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm position-absolute remove-variant" style="top: 10px; right: 10px;" onclick="this.closest('.variant-item').remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>`;

        container.insertAdjacentHTML('beforeend', variantTemplate);
    }

    document.getElementById('add-variant-btn').addEventListener('click', addVariant);

    document.addEventListener('DOMContentLoaded', function() {
        const variantsContainer = document.getElementById('variants-container');
        if (variantsContainer.children.length === 0) {
            variantsContainer.innerHTML = '<div class="text-muted text-center py-3" id="no-variants-message">Chưa có biến thể nào được thêm. Nhấn "Thêm biến thể" để bắt đầu.</div>';
        }
    });
</script>
@endsection