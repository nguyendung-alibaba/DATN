@extends('layouts.app')

@section('content')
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
                {{--    <div class="variant-row row g-2 mb-2">--}}
                {{--        <div class="col">--}}
                {{--            <select name="variants[0][dung_luong]" class="form-control" required>--}}
                {{--                <option value="">Dung lượng</option>--}}
                {{--                <option value="64">64GB</option>--}}
                {{--                <option value="128">128GB</option>--}}
                {{--                <option value="256">256GB</option>--}}
                {{--                <option value="512">512GB</option>--}}
                {{--                <option value="1024">1TB</option>--}}
                {{--            </select>--}}
                {{--        </div>--}}
                {{--        <div class="col">--}}
                {{--            <select name="variants[0][mau_sac]" class="form-control" required>--}}
                {{--                <option value="">Chọn màu sắc</option>--}}
                {{--                <option value="Đen">Đen</option>--}}
                {{--                <option value="Trắng">Trắng</option>--}}
                {{--                <option value="Bạc">Bạc</option>--}}
                {{--                <option value="Xanh">Xanh</option>--}}
                {{--                <option value="Vàng hồng">Vàng hồng</option>--}}
                {{--            </select>--}}
                {{--        </div>--}}
                {{--        <div class="col">--}}
                {{--            <select name="variants[0][phien_ban_thi_truong]" class="form-control" required>--}}
                {{--                 <option value="" disabled selected>Thị trường</option>--}}
                {{--                <option value="VN/A">VN/A</option>--}}
                {{--                <option value="LL/A">LL/A</option>--}}
                {{--                <option value="ZA/A">ZA/A</option>--}}
                {{--                <option value="Global">Global</option>--}}
                {{--            </select>--}}
                {{--        </div>--}}
                {{--        <div class="col">--}}
                {{--            <select name="variants[0][tinh_trang]" class="form-control" required>--}}
                {{--                <option value="">Tình trạng</option>--}}
                {{--                <option value="Mới 100%">Mới 100%</option>--}}
                {{--                <option value="Like New">Like New</option>--}}
                {{--                <option value="Đã qua sử dụng">Đã qua sử dụng</option>--}}
                {{--            </select>--}}
                {{--        </div>--}}
                {{--        <!-- <div class="col">--}}
                {{--            <input type="text" name="variants[0][ma_sku]" class="form-control" placeholder="Mã SKU" required>--}}
                {{--        </div> -->--}}
                {{--        <div class="col">--}}
                {{--            <input type="number" name="variants[0][gia_ban]" class="form-control" placeholder="Giá bán" min="0" required>--}}
                {{--        </div>--}}
                {{--        <div class="col">--}}
                {{--            <input type="number" name="variants[0][so_luong_ton]" class="form-control" placeholder="Tồn kho" min="0" required>--}}
                {{--        </div>--}}
                {{--        <div class="col">--}}
                {{--            <input type="file" name="variants[0][hinh_anh]" class="form-control">--}}
                {{--        </div>--}}
                {{--        <div class="col-auto">--}}
                {{--            <button type="button" onclick="this.parentElement.parentElement.remove()" class="btn btn-danger btn-sm">Xóa</button>--}}
                {{--        </div>--}}
                {{--    </div>--}}
            </div>
            <button type="button" onclick="addVariant()" class="btn btn-secondary mb-3">+ Thêm biến thể</button>

            {{--<script>--}}
            {{--let variantIndex = 1;--}}
            {{--function addVariant() {--}}
            {{--    const wrapper = document.getElementById('variants-wrapper');--}}
            {{--    let row = document.createElement('div');--}}
            {{--    row.className = 'variant-row row g-2 mb-2';--}}
            {{--    row.innerHTML = `--}}
            {{--        <div class="col">--}}
            {{--            <select name="variants[\${variantIndex}][dung_luong]" class="form-control" required>--}}
            {{--                <option value="">Dung lượng</option>--}}
            {{--                <option value="64">64GB</option>--}}
            {{--                <option value="128">128GB</option>--}}
            {{--                <option value="256">256GB</option>--}}
            {{--                <option value="512">512GB</option>--}}
            {{--                <option value="1024">1TB</option>--}}
            {{--            </select>--}}
            {{--        </div>--}}
            {{--        <div class="col">--}}
            {{--            <input type="text" name="variants[\${variantIndex}][mau_sac]" class="form-control" placeholder="Màu sắc" required>--}}
            {{--        </div>--}}
            {{--        <div class="col">--}}
            {{--            <select name="variants[\${variantIndex}][phien_ban_thi_truong]" class="form-control" required>--}}
            {{--                <option value="">Thị trường</option>--}}
            {{--                <option value="VN/A">VN/A</option>--}}
            {{--                <option value="LL/A">LL/A</option>--}}
            {{--                <option value="ZA/A">ZA/A</option>--}}
            {{--                <option value="Global">Global</option>--}}
            {{--            </select>--}}
            {{--        </div>--}}
            {{--        <div class="col">--}}
            {{--            <select name="variants[\${variantIndex}][tinh_trang]" class="form-control" required>--}}
            {{--                <option value="">Tình trạng</option>--}}
            {{--                <option value="Mới 100%">Mới 100%</option>--}}
            {{--                <option value="Like New">Like New</option>--}}
            {{--                <option value="Đã qua sử dụng">Đã qua sử dụng</option>--}}
            {{--            </select>--}}
            {{--        </div>--}}
            {{--        <div class="col">--}}
            {{--            <input type="text" name="variants[\${variantIndex}][ma_sku]" class="form-control" placeholder="Mã SKU" required>--}}
            {{--        </div>--}}
            {{--        <div class="col">--}}
            {{--            <input type="number" name="variants[\${variantIndex}][gia_ban]" class="form-control" placeholder="Giá bán" min="0" required>--}}
            {{--        </div>--}}
            {{--        <div class="col">--}}
            {{--            <input type="number" name="variants[\${variantIndex}][so_luong_ton]" class="form-control" placeholder="Tồn kho" min="0" required>--}}
            {{--        </div>--}}
            {{--        <div class="col">--}}
            {{--            <input type="file" name="variants[\${variantIndex}][hinh_anh]" class="form-control">--}}
            {{--        </div>--}}
            {{--        <div class="col-auto">--}}
            {{--            <button type="button" onclick="this.parentElement.parentElement.remove()" class="btn btn-danger btn-sm">Xóa</button>--}}
            {{--        </div>--}}
            {{--    `;--}}
            {{--    wrapper.appendChild(row);--}}
            {{--    variantIndex++;--}}
            {{--}--}}

            {{--</script>--}}
            {{--        <button type="button" onclick="addVariant()">+ Thêm biến thể</button>--}}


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
@endsection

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
        <option value="{{ $color->id }}">{{ $color->name }}</option>
            @endforeach
        </select>
        <select name="variants[${variantIndex}][size_id]" class="form-control d-inline w-auto me-2">
            <option value="">Chọn size</option>
            @foreach($sizes as $size)
        <option value="{{ $size->id }}">{{ $size->name }}</option>
            @endforeach
        </select>
        <input type="number" name="variants[${variantIndex}][price]" placeholder="Giá" min="0" class="form-control d-inline w-auto me-2">
        <input type="number" name="variants[${variantIndex}][quantity]" placeholder="Số lượng" min="0" class="form-control d-inline w-auto me-2">
        <input type="file" name="variants[${variantIndex}][thumbnail]" class="form-control d-inline w-auto me-2">
        <button type="button" onclick="this.parentElement.remove()" class="btn btn-danger btn-sm">Xóa</button>
    `;
        wrapper.appendChild(row);
        variantIndex++;
    }
</script>
