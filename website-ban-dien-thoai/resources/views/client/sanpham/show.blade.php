@extends('client.layouts.app')

@section('title', $product['name'] . ' - SmartPhone Pro')

@section('content')

<div class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                {{-- Hiển thị ảnh sản phẩm chính, hoặc ảnh biến thể nếu có biến thể đầu tiên --}}
                <img id="product-main-image" src="{{ asset('storage/' . $product['image']) }}" class="img-fluid rounded-start" alt="{{ $product['name'] }}" style="object-fit: cover; max-height: 500px;">
            </div>
            {{-- Thêm các ảnh nhỏ cho biến thể nếu cần (ví dụ dưới ảnh chính) --}}
            @if(!empty($product['variants']))
                <div class="d-flex mt-3">
                    @foreach($product['variants'] as $variant)
                        <img src="{{ asset('storage/' . $variant['thumbnail']) }}" 
                             alt="{{ $variant['color']['name'] }} - {{ $variant['size']['name'] }}" 
                             class="img-thumbnail me-2 variant-thumbnail" 
                             data-main-image="{{ asset('storage/' . $variant['thumbnail']) }}"
                             style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <h1 class="fw-bolder text-dark mb-3">{{ $product['name'] }}</h1>

            <div class="rating-stars mb-3 fs-5 text-warning">
                @for($i = 0; $i < 5; $i++)
                    <i class="bi bi-star{{ $i < $product['rating'] ? '-fill' : '' }}"></i>
                @endfor
                <span class="ms-2 text-muted small">({{ $product['rating'] ?? 'N/A' }} / 5 stars)</span>
            </div>

            {{-- HIỂN THỊ GIÁ DỰA TRÊN BIẾN THỂ ĐƯỢC CHỌN --}}
            <p class="fs-3 text-danger fw-bold mb-3" id="display-price">
                {{ number_format($product['price_after_discount'], 0, ',', '.') }}đ
            </p>
            <p class="fs-5 text-muted text-decoration-line-through mb-3" id="display-original-price">
                @if($product['discount'])
                    {{ number_format($product['original_price'], 0, ',', '.') }}đ
                @endif
            </p>
            <p class="badge bg-danger ms-2" id="display-discount">
                @if($product['discount'])
                    {{ $product['discount'] }}% OFF
                @endif
            </p>

            <p class="mt-4 text-secondary leading-relaxed">{{ $product['description'] }}</p>

            <hr class="my-4">

            <form action="{{ route('cart.store') }}" method="POST" id="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product['product_id'] }}">
                
                {{-- THÊM INPUT ẨN CHO VARIANT_ID --}}
                <input type="hidden" name="variant_id" id="selected-variant-id-input" value=""> 

                @if(!empty($product['variants']) && count($product['variants']) > 0)
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark d-block mb-2">Chọn phiên bản:</label>
                        <div class="d-flex flex-wrap gap-2" id="variant-options">
                            @foreach($product['variants'] as $variant)
                                <div class="form-check form-check-inline border p-2 rounded">
                                    <input class="form-check-input variant-radio" 
                                           type="radio" 
                                           name="variant_selection" 
                                           id="variant-{{ $variant['id'] }}" 
                                           value="{{ $variant['id'] }}"
                                           data-price="{{ $variant['price'] }}"
                                           data-original-price="{{ $variant['original_price'] ?? $product['original_price'] }}"
                                           data-discount="{{ $variant['discount'] ?? $product['discount'] }}"
                                           data-thumbnail="{{ asset('storage/' . $variant['thumbnail']) }}">
                                    <label class="form-check-label" for="variant-{{ $variant['id'] }}">
                                        Màu: {{ $variant['color']['name'] ?? 'N/A' }} <br>
                                        Size: {{ $variant['size']['name'] ?? 'N/A' }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- Trường hợp không có biến thể, bạn có thể để variant_id là null hoặc không gửi --}}
                    {{-- Chúng ta vẫn sẽ gửi variant_id = null trong trường hợp này --}}
                    <p class="text-muted">Không có biến thể nào cho sản phẩm này.</p>
                @endif

                <div class="mb-3">
                    <label for="quantity" class="form-label fw-bold text-dark">Số lượng</label>
                    <input type="number" name="quantity" value="1" min="1" class="form-control w-25" style="min-width: 80px;">
                </div>

                <button type="submit" class="btn btn-success btn-lg mt-3 w-75">
                    <i class="bi bi-cart-plus me-2"></i> Thêm vào giỏ hàng
                </button>
            </form>

            <a href="{{ route('products.index') }}" class="btn btn-link text-decoration-none mt-4 text-primary">
                <i class="bi bi-arrow-left-circle me-2"></i> Quay lại trang chủ
            </a>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const variantRadios = document.querySelectorAll('.variant-radio');
        const selectedVariantInput = document.getElementById('selected-variant-id-input');
        const displayPrice = document.getElementById('display-price');
        const displayOriginalPrice = document.getElementById('display-original-price');
        const displayDiscount = document.getElementById('display-discount');
        const productMainImage = document.getElementById('product-main-image');
        const variantThumbnails = document.querySelectorAll('.variant-thumbnail');

        // Hàm cập nhật thông tin sản phẩm dựa trên biến thể được chọn
        function updateProductInfo(selectedVariant) {
            if (selectedVariant) {
                // Cập nhật giá
                const price = parseFloat(selectedVariant.dataset.price);
                const originalPrice = parseFloat(selectedVariant.dataset.originalPrice);
                const discount = selectedVariant.dataset.discount;

                displayPrice.innerHTML = `${price.toLocaleString('vi-VN')}đ`;
                if (discount && originalPrice > price) {
                    displayOriginalPrice.innerHTML = `${originalPrice.toLocaleString('vi-VN')}đ`;
                    displayOriginalPrice.style.display = 'inline'; // Hiển thị giá gốc
                    displayDiscount.innerHTML = `${discount}% OFF`;
                    displayDiscount.style.display = 'inline'; // Hiển thị giảm giá
                } else {
                    displayOriginalPrice.style.display = 'none'; // Ẩn giá gốc
                    displayDiscount.style.display = 'none'; // Ẩn giảm giá
                }

                // Cập nhật ảnh chính
                const thumbnail = selectedVariant.dataset.thumbnail;
                if (thumbnail) {
                    productMainImage.src = thumbnail;
                }
            } else {
                // Trường hợp không có biến thể được chọn hoặc không có biến thể nào
                // Reset về giá sản phẩm gốc
                displayPrice.innerHTML = `{{ number_format($product['price_after_discount'], 0, ',', '.') }}đ`;
                @if($product['discount'])
                    displayOriginalPrice.innerHTML = `{{ number_format($product['original_price'], 0, ',', '.') }}đ`;
                    displayOriginalPrice.style.display = 'inline';
                    displayDiscount.innerHTML = `{{ $product['discount'] }}% OFF`;
                    displayDiscount.style.display = 'inline';
                @else
                    displayOriginalPrice.style.display = 'none';
                    displayDiscount.style.display = 'none';
                @endif
                productMainImage.src = `{{ asset('storage/' . $product['image']) }}`;
            }
        }

        // Lắng nghe sự kiện thay đổi của radio button biến thể
        variantRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    selectedVariantInput.value = this.value; // Gán ID biến thể vào input ẩn
                    updateProductInfo(this); // Cập nhật thông tin khi chọn biến thể
                }
            });
        });

        // Lắng nghe sự kiện click vào ảnh thumbnail nhỏ (nếu có)
        variantThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const mainImageSrc = this.dataset.mainImage;
                productMainImage.src = mainImageSrc;
                
                // Tùy chọn: Nếu click vào thumbnail, chọn radio button tương ứng
                const variantId = this.closest('.form-check-inline')?.querySelector('.variant-radio')?.value;
                if (variantId) {
                    const radioToSelect = document.getElementById(`variant-${variantId}`);
                    if (radioToSelect) {
                        radioToSelect.checked = true;
                        selectedVariantInput.value = variantId;
                        updateProductInfo(radioToSelect);
                    }
                }
            });
        });

        // Chọn biến thể đầu tiên mặc định khi tải trang (nếu có biến thể)
        if (variantRadios.length > 0) {
            variantRadios[0].checked = true;
            selectedVariantInput.value = variantRadios[0].value;
            updateProductInfo(variantRadios[0]);
        }
    });
</script>
@endsection