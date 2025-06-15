@extends('layouts.app')

@section('content')
<<<<<<< HEAD
    <div class="container">
        <h1>Thêm sản phẩm mới</h1>
        <form action="{{ route('sanpham.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="ten_san_pham">Tên sản phẩm</label>
                <input type="text" id="ten_san_pham" name="ten_san_pham" class="form-control"
                       value="{{ old('ten_san_pham') }}" required>
            </div>

            <div class="mb-3">
                <label for="category_id">Danh mục</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($danhmucs as $dm)
                        <option value="{{ $dm->category_id }}">{{ $dm->ten_danh_muc }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="brand_id">Thương hiệu</label>
                <select name="brand_id" id="brand_id" class="form-control">
                    <option value="">-- Chọn thương hiệu --</option>
                    @foreach($thuonghieus as $th)
                        <option value="{{ $th->brand_id }}">{{ $th->ten_thuong_hieu }}</option>
                    @endforeach
                </select>
            </div>
            <!-- <div class="mb-3">
                <label for="image" class="form-label">Hình ảnh sản phẩm</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                <img id="preview" src="#" alt="Ảnh xem trước" style="display:none; max-width: 200px; margin-top: 10px;">
            </div> -->
            <div class="mb-3">
                <label for="image" class="form-label">Hình ảnh sản phẩm</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*"
                       onchange="previewImage(event)">
                <img id="preview" src="#" alt="Ảnh xem trước" style="display:none; max-width: 200px; margin-top: 10px;">
                @if(isset($sanpham) && $sanpham->image)
                    <div class="mt-2">
                        <span>Ảnh hiện tại:</span><br>
                        <img src="{{ asset('storage/' . $sanpham->image) }}" style="max-width: 200px;">
                    </div>
                @endif
            </div>

            <!-- <div class="mb-3">
            <label for="gia_goc">Giá gốc</label>
            <input type="number" step="0.01" name="gia_goc" id="gia_goc" class="form-control" value="{{ old('gia_goc', 0) }}">
        </div> -->

            <div class="mb-3">
                <label for="gia_ban">Giá bán</label>
                <input type="number" step="0.01" name="gia_ban" id="gia_ban" class="form-control"
                       value="{{ old('gia_ban') }}" required>
            </div>

            <div class="mb-3">
                <label for="so_luong_ton">Tồn kho</label>
                <input type="number" name="so_luong_ton" id="so_luong_ton" class="form-control"
                       value="{{ old('so_luong_ton', 0) }}">
            </div>

            <div class="mb-3">
                <label for="mo_ta_ngan">Mô tả ngắn</label>
                <textarea name="mo_ta_ngan" id="mo_ta_ngan" class="form-control">{{ old('mo_ta_ngan') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="mo_ta_chi_tiet">Mô tả chi tiết</label>
                <textarea name="mo_ta_chi_tiet" id="mo_ta_chi_tiet"
                          class="form-control">{{ old('mo_ta_chi_tiet') }}</textarea>
            </div>


            <h4>Biến thể</h4>
            <div id="variants-wrapper">
       
            </div>
            <button type="button" onclick="addVariant()" class="btn btn-secondary mb-3">+ Thêm biến thể</button>

            


            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                       id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                <label class="form-check-label" for="is_featured">Nổi bật</label>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_bestseller" value="1"
                       id="is_bestseller" {{ old('is_bestseller') ? 'checked' : '' }}>
                <label class="form-check-label" for="is_bestseller">Bán chạy</label>
            </div>

            <input type="hidden" name="trang_thai" value="1">
            <input type="hidden" name="slug" value="{{ old('slug', Str::slug(old('ten_san_pham', ''))) }}">

            <button type="submit" class="btn btn-success mt-3">Lưu</button>
        </form>
    </div>
=======
<div class="container">
    <h1>Thêm sản phẩm mới</h1>
    <form action="{{ route('sanpham.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="ten_san_pham">Tên sản phẩm</label>
            <input type="text" id="ten_san_pham" name="ten_san_pham" class="form-control" value="{{ old('ten_san_pham') }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id">Danh mục</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                @foreach($danhmucs as $dm)
                <option value="{{ $dm->category_id }}">{{ $dm->ten_danh_muc }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="brand_id">Thương hiệu</label>
            <select name="brand_id" id="brand_id" class="form-control">
                <option value="">-- Chọn thương hiệu --</option>
                @foreach($thuonghieus as $th)
                <option value="{{ $th->brand_id }}">{{ $th->ten_thuong_hieu }}</option>
                @endforeach
            </select>
        </div>
        <!-- <div class="mb-3">
            <label for="image" class="form-label">Hình ảnh sản phẩm</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
            <img id="preview" src="#" alt="Ảnh xem trước" style="display:none; max-width: 200px; margin-top: 10px;">
        </div> -->
        <div class="mb-3">
            <label for="image" class="form-label">Hình ảnh sản phẩm</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
            <img id="preview" src="#" alt="Ảnh xem trước" style="display:none; max-width: 200px; margin-top: 10px;">
            @if(isset($sanpham) && $sanpham->image)
            <div class="mt-2">
                <span>Ảnh hiện tại:</span><br>
                <img src="{{ asset('storage/' . $sanpham->image) }}" style="max-width: 200px;">
            </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="gia_goc">Giá gốc</label>
            <input type="number" step="0.01" name="gia_goc" id="gia_goc" class="form-control" value="{{ old('gia_goc', 0) }}">
        </div>

        <div class="mb-3">
            <label for="gia_ban">Giá bán</label>
            <input type="number" step="0.01" name="gia_ban" id="gia_ban" class="form-control" value="{{ old('gia_ban') }}" required>
        </div>

        <div class="mb-3">
            <label for="so_luong_ton">Tồn kho</label>
            <input type="number" name="so_luong_ton" id="so_luong_ton" class="form-control" value="{{ old('so_luong_ton', 0) }}">
        </div>

        <div class="mb-3">
            <label for="mo_ta_ngan">Mô tả ngắn</label>
            <textarea name="mo_ta_ngan" id="mo_ta_ngan" class="form-control">{{ old('mo_ta_ngan') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="mo_ta_chi_tiet">Mô tả chi tiết</label>
            <textarea name="mo_ta_chi_tiet" id="mo_ta_chi_tiet" class="form-control">{{ old('mo_ta_chi_tiet') }}</textarea>
        </div>
        <h4>Biến thể</h4>
        <div id="variants-wrapper">
            <div class="variant-row">
                <select name="variants[0][color_id]">
                    <option value="">Chọn màu</option>
                    @foreach($colors as $color)
                    <option value="{{ $color->id }}">{{ $color->name }}</option>
                    @endforeach
                </select>
                <select name="variants[0][size_id]">
                    <option value="">Chọn size</option>
                    @foreach($sizes as $size)
                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                    @endforeach
                </select>
                <input type="number" name="variants[0][price]" placeholder="Giá" min="0">
                <input type="number" name="variants[0][quantity]" placeholder="Số lượng" min="0">
                <button type="button" onclick="this.parentElement.remove()">Xóa</button>
            </div>
        </div>
        <button type="button" onclick="addVariant()">+ Thêm biến thể</button>



        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_featured">Nổi bật</label>
        </div>

        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="is_bestseller" value="1" id="is_bestseller" {{ old('is_bestseller') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_bestseller">Bán chạy</label>
        </div>

        <input type="hidden" name="trang_thai" value="1">
        <input type="hidden" name="slug" value="{{ old('slug', Str::slug(old('ten_san_pham', ''))) }}">

        <button type="submit" class="btn btn-success mt-3">Lưu</button>
    </form>
</div>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
@endsection

<script>
    function previewImage(event) {
        var reader = new FileReader();
<<<<<<< HEAD
        reader.onload = function () {
=======
        reader.onload = function() {
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
            var output = document.getElementById('preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
<script>
    let variantIndex = 1;

    function addVariant() {
        const wrapper = document.getElementById('variants-wrapper');
        let row = document.createElement('div');
        row.className = 'variant-row';
        row.innerHTML = `
        <select name="variants[${variantIndex}][color_id]" class="form-control d-inline w-auto me-2">
            <option value="">Chọn màu</option>
            @foreach($colors as $color)
<<<<<<< HEAD
        <option value="{{ $color->id }}">{{ $color->name }}</option>
=======
                <option value="{{ $color->id }}">{{ $color->name }}</option>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
            @endforeach
        </select>
        <select name="variants[${variantIndex}][size_id]" class="form-control d-inline w-auto me-2">
            <option value="">Chọn size</option>
            @foreach($sizes as $size)
<<<<<<< HEAD
        <option value="{{ $size->id }}">{{ $size->name }}</option>
=======
                <option value="{{ $size->id }}">{{ $size->name }}</option>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
            @endforeach
        </select>
        <input type="number" name="variants[${variantIndex}][price]" placeholder="Giá" min="0" class="form-control d-inline w-auto me-2">
        <input type="number" name="variants[${variantIndex}][quantity]" placeholder="Số lượng" min="0" class="form-control d-inline w-auto me-2">
<<<<<<< HEAD
        <input type="file" name="variants[${variantIndex}][thumbnail]" class="form-control d-inline w-auto me-2">
=======
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
        <button type="button" onclick="this.parentElement.remove()" class="btn btn-danger btn-sm">Xóa</button>
    `;
        wrapper.appendChild(row);
        variantIndex++;
    }
<<<<<<< HEAD
</script>
=======
</script>
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
