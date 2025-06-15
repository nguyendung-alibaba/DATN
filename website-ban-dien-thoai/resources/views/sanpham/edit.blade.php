@extends('layouts.app')

@section('content')
<<<<<<< HEAD
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Chỉnh sửa sản phẩm</h1>
            <a href="{{ route('sanpham.index') }}" class="btn btn-outline-secondary">Quay lại danh sách</a>
        </div>

        <form action="{{ route('sanpham.update', $sanpham->product_id) }}" method="POST" enctype="multipart/form-data"
              id="product-form">
            @csrf
            @method('PUT')
            <div class="row">
                {{-- Cột trái --}}
                <div class="col-lg-8">
                    {{-- Thông tin cơ bản --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Thông tin cơ bản</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label for="ten_san_pham">Tên sản phẩm *</label>
                                <input type="text" name="ten_san_pham"
                                       class="form-control @error('ten_san_pham') is-invalid @enderror"
                                       id="ten_san_pham"
                                       value="{{ old('ten_san_pham', $sanpham->ten_san_pham) }}" required
                                       placeholder="Nhập tên sản phẩm (tối đa 255 ký tự)">
                                @error('ten_san_pham')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="mo_ta_ngan">Mô tả ngắn</label>
                                <textarea name="mo_ta_ngan"
                                          class="form-control @error('mo_ta_ngan') is-invalid @enderror" id="mo_ta_ngan"
                                          placeholder="Mô tả ngắn gọn về sản phẩm (hiển thị ở danh sách sản phẩm)">{{ old('mo_ta_ngan', $sanpham->mo_ta_ngan) }}</textarea>
                                @error('mo_ta_ngan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="mo_ta_chi_tiet">Mô tả chi tiết</label>
                                <textarea name="mo_ta_chi_tiet"
                                          class="form-control @error('mo_ta_chi_tiet') is-invalid @enderror"
                                          id="mo_ta_chi_tiet"
                                          rows="5"
                                          placeholder="Mô tả đầy đủ về sản phẩm (hiển thị ở trang chi tiết)">{{ old('mo_ta_chi_tiet', $sanpham->mo_ta_chi_tiet) }}</textarea>
                                @error('mo_ta_chi_tiet')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Giá bán --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Giá bán</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="gia_goc">Giá gốc</label>
                                        <input type="number" name="gia_goc" min="0"
                                               class="form-control @error('gia_goc') is-invalid @enderror"
                                               id="gia_goc" value="{{ old('gia_goc', $sanpham->gia_goc) }}"
                                               placeholder="Giá niêm yết ban đầu">
                                        @error('gia_goc')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="gia_ban">Giá bán *</label>
                                        <input type="number" name="gia_ban" min="0" required
                                               class="form-control @error('gia_ban') is-invalid @enderror"
                                               id="gia_ban" value="{{ old('gia_ban', $sanpham->gia_ban) }}"
                                               placeholder="Giá bán thực tế">
                                        @error('gia_ban')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="on_sale" name="on_sale"
                                    {{ old('on_sale', $sanpham->on_sale) ? 'checked' : '' }}>
                                <label class="form-check-label" for="on_sale">
                                    Đang giảm giá
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Biến thể sản phẩm --}}

                        <div class="card-body">
                            <div id="variants-container">
                                @foreach($sanpham->variants as $index => $variant)
                                    @include('sanpham._variant_item', [
                                        'index' => $index,
                                        'variant' => $variant,
                                        'colors' => $colors,
                                        'sizes' => $sizes
                                    ])
                                @endforeach
                            </div>
                            <div class="alert alert-info mt-3">
                                <small><i class="fas fa-info-circle"></i> Nếu không thêm biến thể, hệ thống sẽ sử dụng
                                    thông tin giá và tồn kho từ sản phẩm chính.</small>
=======
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Chỉnh sửa sản phẩm</h1>
        <a href="{{ route('sanpham.index') }}" class="btn btn-outline-secondary">Quay lại danh sách</a>
    </div>

    <form action="{{ route('sanpham.update', $sanpham->product_id) }}" method="POST" enctype="multipart/form-data" id="product-form">
        @csrf
        @method('PUT')
        <div class="row">
            {{-- Cột trái --}}
            <div class="col-lg-8">
                {{-- Thông tin cơ bản --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Thông tin cơ bản</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="ten_san_pham">Tên sản phẩm *</label>
                            <input type="text" name="ten_san_pham" class="form-control @error('ten_san_pham') is-invalid @enderror" id="ten_san_pham"
                                   value="{{ old('ten_san_pham', $sanpham->ten_san_pham) }}" required
                                   placeholder="Nhập tên sản phẩm (tối đa 255 ký tự)">
                            @error('ten_san_pham')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="mo_ta_ngan">Mô tả ngắn</label>
                            <textarea name="mo_ta_ngan" class="form-control @error('mo_ta_ngan') is-invalid @enderror" id="mo_ta_ngan"
                                      placeholder="Mô tả ngắn gọn về sản phẩm (hiển thị ở danh sách sản phẩm)">{{ old('mo_ta_ngan', $sanpham->mo_ta_ngan) }}</textarea>
                            @error('mo_ta_ngan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="mo_ta_chi_tiet">Mô tả chi tiết</label>
                            <textarea name="mo_ta_chi_tiet" class="form-control @error('mo_ta_chi_tiet') is-invalid @enderror" id="mo_ta_chi_tiet"
                                      rows="5"
                                      placeholder="Mô tả đầy đủ về sản phẩm (hiển thị ở trang chi tiết)">{{ old('mo_ta_chi_tiet', $sanpham->mo_ta_chi_tiet) }}</textarea>
                            @error('mo_ta_chi_tiet')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Giá bán --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Giá bán</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="gia_goc">Giá gốc</label>
                                    <input type="number" name="gia_goc" min="0" step="1000"
                                           class="form-control @error('gia_goc') is-invalid @enderror"
                                           id="gia_goc" value="{{ old('gia_goc', $sanpham->gia_goc) }}"
                                           placeholder="Giá niêm yết ban đầu">
                                    @error('gia_goc')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="gia_ban">Giá bán *</label>
                                    <input type="number" name="gia_ban" min="0" step="1000" required
                                           class="form-control @error('gia_ban') is-invalid @enderror"
                                           id="gia_ban" value="{{ old('gia_ban', $sanpham->gia_ban) }}"
                                           placeholder="Giá bán thực tế">
                                    @error('gia_ban')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="on_sale" name="on_sale"
                                   {{ old('on_sale', $sanpham->on_sale) ? 'checked' : '' }}>
                            <label class="form-check-label" for="on_sale">
                                Đang giảm giá
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Biến thể sản phẩm --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Biến thể sản phẩm</h5>
                        <button type="button" class="btn btn-sm btn-light" id="add-variant-btn">
                            <i class="fas fa-plus"></i> Thêm biến thể
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="variants-container">
                            @foreach($sanpham->variants as $index => $variant)
                                @include('sanpham._variant_item', [
                                    'index' => $index,
                                    'variant' => $variant,
                                    'colors' => $colors,
                                    'sizes' => $sizes
                                ])
                            @endforeach
                        </div>
                        <div class="alert alert-info mt-3">
                            <small><i class="fas fa-info-circle"></i> Nếu không thêm biến thể, hệ thống sẽ sử dụng thông tin giá và tồn kho từ sản phẩm chính.</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cột phải --}}
            <div class="col-lg-4">
                {{-- Danh mục & Thương hiệu --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Danh mục & Thương hiệu</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="category_id">Danh mục *</label>
                            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($danhmucs as $dm)
                                    <option value="{{ $dm->category_id }}" {{ old('category_id', $sanpham->category_id) == $dm->category_id ? 'selected' : '' }}>
                                        {{ $dm->ten_danh_muc }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="brand_id">Thương hiệu</label>
                            <select name="brand_id" id="brand_id" class="form-control @error('brand_id') is-invalid @enderror">
                                <option value="">-- Chọn thương hiệu --</option>
                                @foreach($thuonghieus as $th)
                                    <option value="{{ $th->brand_id }}" {{ old('brand_id', $sanpham->brand_id) == $th->brand_id ? 'selected' : '' }}>
                                        {{ $th->ten_thuong_hieu }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Trạng thái</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="trang_thai" id="status_active"
                                       value="1" {{ old('trang_thai', $sanpham->trang_thai) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_active">Hiển thị</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="trang_thai" id="status_inactive"
                                       value="0" {{ old('trang_thai', $sanpham->trang_thai) == 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_inactive">Ẩn</label>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
                            </div>
                        </div>
                    </div>
                </div>

<<<<<<< HEAD

                <div class="col-lg-4">

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Danh mục & Thương hiệu</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label for="category_id">Danh mục *</label>
                                <select name="category_id" id="category_id"
                                        class="form-control @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($danhmucs as $dm)
                                        <option
                                            value="{{ $dm->category_id }}" {{ old('category_id', $sanpham->category_id) == $dm->category_id ? 'selected' : '' }}>
                                            {{ $dm->ten_danh_muc }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="brand_id">Thương hiệu</label>
                                <select name="brand_id" id="brand_id"
                                        class="form-control @error('brand_id') is-invalid @enderror">
                                    <option value="">-- Chọn thương hiệu --</option>
                                    @foreach($thuonghieus as $th)
                                        <option
                                            value="{{ $th->brand_id }}" {{ old('brand_id', $sanpham->brand_id) == $th->brand_id ? 'selected' : '' }}>
                                            {{ $th->ten_thuong_hieu }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mt-3">
                                <label>Trạng thái</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="trang_thai" id="status_active"
                                           value="1" {{ old('trang_thai', $sanpham->trang_thai) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_active">Hiển thị</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="trang_thai" id="status_inactive"
                                           value="0" {{ old('trang_thai', $sanpham->trang_thai) == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_inactive">Ẩn</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Ảnh sản phẩm --}}

                                <div class="mt-3 text-center">
                                    <img id="preview" src="#" alt="Ảnh xem trước"
                                         style="display:none; max-width: 100%; max-height: 200px; border-radius: 5px;">

                                    @if($sanpham->image)
                                        <div class="mt-2" id="currentImage">
                                            <p class="mb-1">Ảnh hiện tại:</p>
                                            <img src="{{ asset('storage/' . $sanpham->image) }}"
                                                 style="max-width: 100%; max-height: 200px; border-radius: 5px;">
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="document.getElementById('remove_image').value = '1';
                                                            document.getElementById('currentImage').style.display = 'none';
                                                            document.getElementById('preview').style.display = 'none';">
                                                    <i class="fas fa-trash"></i> Xóa ảnh
                                                </button>
                                                <input type="hidden" name="remove_image" id="remove_image" value="0">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label>Ảnh phụ (tối đa 5 ảnh)</label>
                                <input type="file" class="form-control-file" name="additional_images[]"
                                       multiple accept="image/*">
                                @if(!empty($sanpham->images) && $sanpham->images->count() > 0)
                                    <div class="mt-2">
                                        <p>Ảnh phụ hiện tại:</p>
                                        <div class="d-flex flex-wrap">
                                            @foreach($sanpham->images as $image)
                                                <div class="position-relative m-1" style="width: 80px;">
                                                    <img src="{{ asset('storage/' . $image->path) }}"
                                                         class="img-thumbnail"
                                                         style="width: 100%; height: 80px; object-fit: cover;">
                                                    <button type="button"
                                                            class="btn btn-sm btn-danger position-absolute"
                                                            style="top: -10px; right: -10px; width: 20px; height: 20px; padding: 0; border-radius: 50%;"
                                                            onclick="this.parentNode.remove(); document.getElementById('deleted_images_{{ $image->id }}').value = '1';">
                                                        ×
                                                    </button>
                                                    <input type="hidden" name="deleted_images[{{ $image->id }}]"
                                                           id="deleted_images_{{ $image->id }}" value="0">
                                                </div>
                                            @endforeach
=======
                {{-- Ảnh sản phẩm --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Hình ảnh sản phẩm</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="image">Hình ảnh chính</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="image" name="image"
                                       accept="image/*" onchange="previewImage(event)">
                                <label class="custom-file-label" for="image">Chọn hình ảnh</label>
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mt-3 text-center">
                                <img id="preview" src="#" alt="Ảnh xem trước"
                                     style="display:none; max-width: 100%; max-height: 200px; border-radius: 5px;">

                                @if($sanpham->image)
                                    <div class="mt-2" id="currentImage">
                                        <p class="mb-1">Ảnh hiện tại:</p>
                                        <img src="{{ asset('storage/' . $sanpham->image) }}"
                                             style="max-width: 100%; max-height: 200px; border-radius: 5px;">
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="document.getElementById('remove_image').value = '1';
                                                            document.getElementById('currentImage').style.display = 'none';
                                                            document.getElementById('preview').style.display = 'none';">
                                                <i class="fas fa-trash"></i> Xóa ảnh
                                            </button>
                                            <input type="hidden" name="remove_image" id="remove_image" value="0">
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
<<<<<<< HEAD
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <button type="reset" class="btn btn-secondary">Nhập lại</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Cập nhật sản phẩm
                                </button>
                            </div>
=======

                        <div class="form-group mt-3">
                            <label>Ảnh phụ (tối đa 5 ảnh)</label>
                            <input type="file" class="form-control-file" name="additional_images[]"
                                   multiple accept="image/*">
                            @if(!empty($sanpham->images) && $sanpham->images->count() > 0)
                                <div class="mt-2">
                                    <p>Ảnh phụ hiện tại:</p>
                                    <div class="d-flex flex-wrap">
                                        @foreach($sanpham->images as $image)
                                            <div class="position-relative m-1" style="width: 80px;">
                                                <img src="{{ asset('storage/' . $image->path) }}"
                                                     class="img-thumbnail" style="width: 100%; height: 80px; object-fit: cover;">
                                                <button type="button" class="btn btn-sm btn-danger position-absolute"
                                                        style="top: -10px; right: -10px; width: 20px; height: 20px; padding: 0; border-radius: 50%;"
                                                        onclick="this.parentNode.remove(); document.getElementById('deleted_images_{{ $image->id }}').value = '1';">
                                                    ×
                                                </button>
                                                <input type="hidden" name="deleted_images[{{ $image->id }}]"
                                                       id="deleted_images_{{ $image->id }}" value="0">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Nút submit --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="reset" class="btn btn-secondary">Nhập lại</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cập nhật sản phẩm
                            </button>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
                        </div>
                    </div>
                </div>
            </div>
<<<<<<< HEAD
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .variant-item {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }

        .variant-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .remove-variant {
            color: #dc3545;
            cursor: pointer;
        }

        .custom-file-label::after {
            content: "Duyệt";
        }
    </style>
@endpush

@section('js')
    <script>

        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');
            const currentImage = document.getElementById('currentImage');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (currentImage) currentImage.style.display = 'none';

        
                    const fileName = input.files[0].name;
                    const label = input.nextElementSibling;
                    label.textContent = fileName;
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

  
        document.getElementById('add-variant-btn').addEventListener('click', function () {
            const container = document.getElementById('variants-container');
            const index = container.children.length;

    

            let html = `<div class="variant-item mb-3 border p-3">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Màu sắc</label>
                    <select class="form-control" name="variants[${index}][color_id]">
                        @foreach($colors as $color)
                <option value="{{ $color->id }}">
                                {{ $color->name }}
                </option>
                      @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Kích thước</label>
                <select class="form-control" name="variants[${index}][size_id]">
                        @foreach($sizes as $size)
                <option value="{{ $size->id }}">
                                {{ $size->name }}
                </option>
                        @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Giá</label>
                <input type="number" class="form-control" name="variants[${index}][price]">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Số lượng</label>
                <input type="number" class="form-control" name="variants[${index}][quantity]">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label> Hình ảnh</label>
                <input type="file" class="form-control" name="variants[${index}][thumbnail]">
            </div>
        </div>
    </div>
    <div class="variant-header mt-2">
        <span class="remove-variant" style="color: #dc3545; cursor: pointer;"><i class="fas fa-trash"></i> Xóa</span>
    </div>
</div>
`;
            container.insertAdjacentHTML('beforeend', html);
            initVariantEvents(container.lastElementChild);

        });

        // Khởi tạo sự kiện cho biến thể mới
        function initVariantEvents(variantElement) {
            // Xóa biến thể
            variantElement.querySelector('.remove-variant').addEventListener('click', function () {
                if (confirm('Bạn có chắc chắn muốn xóa biến thể này?')) {
                    variantElement.remove();
                }
            });

            // Các sự kiện khác nếu cần
        }

        // Validate form trước khi submit
        document.getElementById('product-form').addEventListener('submit', function (e) {
            let isValid = true;
            const productName = document.querySelector('input[name="ten_san_pham"]').value.trim();
            const productPrice = document.querySelector('input[name="gia_ban"]').value;

            if (!productName) {
                alert('Vui lòng nhập tên sản phẩm');
                isValid = false;
            } else if (!productPrice || isNaN(productPrice) || parseFloat(productPrice) <= 0) {
                alert('Vui lòng nhập giá bán hợp lệ');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Khởi tạo sự kiện cho các biến thể hiện có
        document.querySelectorAll('.variant-item').forEach(variant => {
            initVariantEvents(variant);
        });
    </script>
@endsection
=======
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .variant-item {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 15px;
        background-color: #f9f9f9;
    }
    .variant-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .remove-variant {
        color: #dc3545;
        cursor: pointer;
    }
    .custom-file-label::after {
        content: "Duyệt";
    }
</style>
@endpush

@push('scripts')
<script>
    // Preview ảnh sản phẩm
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview');
        const currentImage = document.getElementById('currentImage');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if(currentImage) currentImage.style.display = 'none';

                // Update custom file label
                const fileName = input.files[0].name;
                const label = input.nextElementSibling;
                label.textContent = fileName;
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    // Thêm biến thể sản phẩm
    document.getElementById('add-variant-btn').addEventListener('click', function() {
        const container = document.getElementById('variants-container');
        const index = container.children.length;

        fetch("{{ route('sanpham.variantTemplate') }}?index=" + index)
            .then(response => response.text())
            .then(html => {
                container.insertAdjacentHTML('beforeend', html);
                initVariantEvents(container.lastElementChild);
            });
    });

    // Khởi tạo sự kiện cho biến thể mới
    function initVariantEvents(variantElement) {
        // Xóa biến thể
        variantElement.querySelector('.remove-variant').addEventListener('click', function() {
            if(confirm('Bạn có chắc chắn muốn xóa biến thể này?')) {
                variantElement.remove();
            }
        });

        // Các sự kiện khác nếu cần
    }

    // Validate form trước khi submit
    document.getElementById('product-form').addEventListener('submit', function(e) {
        let isValid = true;
        const productName = document.querySelector('input[name="ten_san_pham"]').value.trim();
        const productPrice = document.querySelector('input[name="gia_ban"]').value;

        if(!productName) {
            alert('Vui lòng nhập tên sản phẩm');
            isValid = false;
        } else if(!productPrice || isNaN(productPrice) || parseFloat(productPrice) <= 0) {
            alert('Vui lòng nhập giá bán hợp lệ');
            isValid = false;
        }

        if(!isValid) {
            e.preventDefault();
        }
    });

    // Khởi tạo sự kiện cho các biến thể hiện có
    document.querySelectorAll('.variant-item').forEach(variant => {
        initVariantEvents(variant);
    });
</script>
@endpush
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
