@extends('client.layouts.app')

@section('title', $product['name'] . ' - SmartPhone Pro')

@section('content')

<div class="container py-5">
    <div class="row g-5 align-items-start">
        <div class="col-md-6">
            <div class="card bg-light border-0 rounded-4 shadow-lg mb-4">
                <div class="card-body p-3">
                    <div class="position-relative mb-3">
                        <img id="product-main-image"
                            src="{{ asset('storage/' . $product['image']) }}"
                            class="img-fluid w-100 rounded-3"
                            alt="{{ $product['name'] }}"
                            style="object-fit: contain; max-height: 500px; transition: all 0.3s ease;">
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        @if(!empty($product['images']))
                        <div id="product-images-gallery" class="d-flex flex-wrap gap-2">
                            @foreach($product['images'] as $index => $image)
                            <div class="thumbnail-wrapper">
                                <img src="{{ asset('storage/' . $image) }}"
                                    alt="{{ $product['name'] }}"
                                    class="img-thumbnail product-image-thumbnail {{ $index === 0 ? 'active' : '' }}"
                                    data-main-image="{{ asset('storage/' . $image) }}"
                                    style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            @endforeach
                        </div>
                        @endif

                        @if(!empty($product['variants']))
                        <div id="variant-images-gallery" class="d-flex flex-wrap gap-2" style="display: none;">
                            @foreach($product['variants'] as $variant)
                            @if(!empty($variant['thumbnail']))
                            <div class="thumbnail-wrapper">
                                <img src="{{ asset('storage/' . $variant['thumbnail']) }}"
                                    alt="{{ $variant['color']['name'] ?? 'N/A' }}"
                                    class="img-thumbnail variant-thumbnail"
                                    data-main-image="{{ asset('storage/' . $variant['thumbnail']) }}"
                                    data-variant-id="{{ $variant['id'] }}"
                                    style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            @endif
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-4">
                <h1 class="display-5 fw-bold text-dark mb-2">{{ $product['name'] }}</h1>
                <div class="d-flex align-items-center gap-3">
                    <div class="rating-stars fs-5 text-warning">
                        @for($i = 0; $i < 5; $i++)
                            <i class="bi bi-star{{ $i < $product['rating'] ? '-fill' : '' }}"></i>
                            @endfor
                    </div>
                    <span class="text-muted fw-semibold">
                        {{ number_format($product['rating'], 1) ?? 'N/A' }}/5 ⭐
                    </span>
                    <a href="#reviews" class="text-decoration-none text-primary fw-semibold">
                        (Xem {{ count($product['reviews']) }} đánh giá)
                    </a>
                </div>
            </div>

            <div class="bg-light rounded-4 p-4 mb-4 shadow-sm">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="display-6 fw-bold text-danger" id="display-price">
                        {{ number_format($product['price_after_discount'], 0, ',', '.') }}đ
                    </span>
                    @if($product['discount'])
                    <span class="badge bg-danger fs-6 rounded-pill px-3 py-2" id="display-discount">
                        -{{ $product['discount'] }}%
                    </span>
                    @endif
                </div>
                @if($product['discount'])
                <p class="fs-5 text-muted text-decoration-line-through mb-0" id="display-original-price">
                    {{ number_format($product['original_price'], 0, ',', '.') }}đ
                </p>
                @endif
            </div>

            <div class="mb-4">
                <h5 class="fw-semibold text-dark mb-3">
                    <i class="bi bi-info-circle me-2 text-primary"></i>Mô tả sản phẩm
                </h5>
                <p class="text-secondary lh-lg">{{ $product['description'] }}</p>
            </div>

            <hr class="my-4">

            @if (session('error'))
            <div class="alert alert-danger border-0 rounded-3 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
            </div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-3 shadow-sm">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Có lỗi xảy ra:</strong>
                </div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('cart.store') }}" method="POST" id="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product['product_id'] }}">
                <input type="hidden" name="variant_id" id="selected-variant-id-input" value="">

                @if(!empty($product['variants']) && count($product['variants']) > 0)
                <div class="mb-4">
                    <h5 class="fw-semibold text-dark mb-3">
                        <i class="bi bi-palette me-2 text-primary"></i>Chọn phiên bản:
                    </h5>
                    <div class="row g-3" id="variant-options">
                        @foreach($product['variants'] as $variant)
                        <div class="col-md-6">
                            <label class="variant-option card rounded-3 p-3 h-100 shadow-sm"
                                for="variant-{{ $variant['id'] }}"
                                style="cursor: pointer; transition: all 0.3s ease;">
                                <input class="form-check-input variant-radio d-none"
                                    type="radio"
                                    name="variant_selection"
                                    id="variant-{{ $variant['id'] }}"
                                    value="{{ $variant['id'] }}"
                                    data-price="{{ $variant['price'] }}"
                                    data-original-price="{{ $variant['original_price'] ?? $product['original_price'] }}"
                                    data-discount="{{ $variant['discount'] ?? $product['discount'] }}"
                                    data-thumbnail="{{ asset('storage/' . ($variant['thumbnail'] ?? $product['image'])) }}">
                                <div class="d-flex align-items-center gap-3">
                                    @if(!empty($variant['thumbnail']))
                                    <img src="{{ asset('storage/' . $variant['thumbnail']) }}"
                                        class="rounded-2"
                                        style="width: 60px; height: 60px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark mb-1">
                                            {{ $variant['color']['name'] ?? 'N/A' }}
                                        </div>
                                        <div class="text-muted small">
                                            Dung lượng: {{ $variant['size']['name'] ?? 'N/A' }}
                                        </div>
                                        <div class="text-primary fw-bold fs-6 mt-1">
                                            {{ number_format($variant['price'], 0, ',', '.') }}đ
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="alert alert-info border-0 rounded-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Sản phẩm này không có biến thể.
                </div>
                @endif

                <div class="mb-4">
                    <h5 class="fw-semibold text-dark mb-3">
                        <i class="bi bi-plus-minus me-2 text-primary"></i>Số lượng
                    </h5>
                    <div class="input-group" style="width: 150px;">
                        <button class="btn btn-outline-secondary rounded-start-pill" type="button" onclick="decreaseQuantity()">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1"
                            class="form-control text-center border-secondary" readonly>
                        <button class="btn btn-outline-secondary rounded-end-pill" type="button" onclick="increaseQuantity()">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="d-grid gap-3 d-sm-flex justify-content-start">
                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5 shadow-sm">
                        <i class="bi bi-cart-plus me-2"></i> Thêm vào giỏ hàng
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg rounded-pill px-5">
                        <i class="bi bi-arrow-left-circle me-2"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div id="reviews" class="mt-5 pt-5 border-top">
        <h3 class="fw-bold mb-4">
            <i class="bi bi-chat-dots me-2 text-primary"></i>Đánh giá sản phẩm
        </h3>
        @if(count($product['reviews']) > 0)
        <div class="row g-4">
            @foreach($product['reviews'] as $review)
            <div class="col-md-6">
                <div class="card p-4 rounded-4 shadow-sm h-100">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-person-circle fs-4 text-muted"></i>
                        <div>
                            <strong class="text-dark">{{ $review['user']['name'] }}</strong><br>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($review['created_at'])->format('d/m/Y') }}</small>
                        </div>
                    </div>

                    {{-- Rating stars --}}
                    <div class="mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <=$review['rating'])
                            <i class="bi bi-star-fill text-warning"></i>
                            @else
                            <i class="bi bi-star text-warning"></i>
                            @endif
                            @endfor
                    </div>

                    <p class="text-secondary mb-0">{{ $review['comment'] }}</p>

                    {{-- Images --}}
                    @if(!empty($review['images']))
                    <div class="mt-2 d-flex gap-2 flex-wrap">
                        @foreach($review['images'] as $img)
                        <img src="{{ asset('storage/'.$img) }}"
                            class="rounded shadow-sm"
                            width="80" height="80"
                            style="object-fit: cover;">
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-muted">Chưa có đánh giá nào cho sản phẩm này.</p>
        @endif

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
        const productImageThumbnails = document.querySelectorAll('.product-image-thumbnail');
        const productImagesGallery = document.getElementById('product-images-gallery');
        const variantImagesGallery = document.getElementById('variant-images-gallery');
        const variantOptions = document.querySelectorAll('.variant-option');

        // --- Helper functions ---

        // Format price to Vietnamese currency
        function formatPrice(price) {
            return `${parseFloat(price).toLocaleString('vi-VN')}đ`;
        }

        // Set active style for a thumbnail
        function setActiveThumbnail(thumbnail) {
            document.querySelectorAll('.product-image-thumbnail, .variant-thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbnail.classList.add('active');
        }

        // Set active style for a variant option
        function setActiveVariantOption(option) {
            variantOptions.forEach(opt => {
                opt.classList.remove('active');
            });
            option.classList.add('active');
        }

        // Update product info (price, image) based on selected variant
        function updateProductInfo(selectedVariant) {
            if (selectedVariant) {
                const price = selectedVariant.dataset.price;
                const originalPrice = selectedVariant.dataset.originalPrice || 0;
                const discount = selectedVariant.dataset.discount;
                const thumbnail = selectedVariant.dataset.thumbnail;

                displayPrice.innerHTML = formatPrice(price);

                if (discount && originalPrice > price) {
                    if (displayOriginalPrice) {
                        displayOriginalPrice.innerHTML = formatPrice(originalPrice);
                        displayOriginalPrice.style.display = 'block';
                    }
                    if (displayDiscount) {
                        displayDiscount.innerHTML = `-${discount}%`;
                        displayDiscount.style.display = 'inline-block';
                    }
                } else {
                    if (displayOriginalPrice) displayOriginalPrice.style.display = 'none';
                    if (displayDiscount) displayDiscount.style.display = 'none';
                }

                if (thumbnail && productMainImage) {
                    productMainImage.src = thumbnail;
                }

                // Show variant gallery and hide product gallery
                if (productImagesGallery) productImagesGallery.style.display = 'none';
                if (variantImagesGallery) variantImagesGallery.style.display = 'flex';

                // Set active thumbnail and variant option
                const correspondingThumbnail = document.querySelector(`.variant-thumbnail[data-variant-id="${selectedVariant.value}"]`);
                if (correspondingThumbnail) {
                    setActiveThumbnail(correspondingThumbnail);
                }
                const variantOption = selectedVariant.closest('.variant-option');
                if (variantOption) {
                    setActiveVariantOption(variantOption);
                }
            } else {
                // No variant selected, reset to main product
                displayPrice.innerHTML = formatPrice("{{ $product['price_after_discount'] }}");
                if ("{{ $product['discount'] }}") {
                    if (displayOriginalPrice) {
                        displayOriginalPrice.innerHTML = formatPrice("{{ $product['original_price'] }}");
                        displayOriginalPrice.style.display = 'block';
                    }
                    if (displayDiscount) {
                        displayDiscount.innerHTML = `-${{ $product['discount'] }}%`;
                        displayDiscount.style.display = 'inline-block';
                    }
                } else {
                    if (displayOriginalPrice) displayOriginalPrice.style.display = 'none';
                    if (displayDiscount) displayDiscount.style.display = 'none';
                }

                productMainImage.src = `{{ asset('storage/' . $product['image']) }}`;

                // Show product gallery and hide variant gallery
                if (productImagesGallery) productImagesGallery.style.display = 'flex';
                if (variantImagesGallery) variantImagesGallery.style.display = 'none';

                // Set active on first product thumbnail
                const mainProductThumbnail = document.querySelector('.product-image-thumbnail:first-of-type');
                if (mainProductThumbnail) {
                    setActiveThumbnail(mainProductThumbnail);
                }

                // Clear active variant option
                variantOptions.forEach(opt => opt.classList.remove('active'));
            }
        }

        // --- Event Listeners ---

        // Quantity controls
        window.decreaseQuantity = function() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        };

        window.increaseQuantity = function() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            quantityInput.value = currentValue + 1;
        };

        // Handle variant selection change
        variantRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    selectedVariantInput.value = this.value;
                    updateProductInfo(this);
                }
            });
        });

        // Handle product thumbnail click
        productImageThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                productMainImage.src = this.dataset.mainImage;
                setActiveThumbnail(this);

                variantRadios.forEach(radio => radio.checked = false);
                selectedVariantInput.value = '';
                updateProductInfo(null);
            });
        });

        // Handle variant thumbnail click
        variantThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const variantId = this.dataset.variantId;
                const radioToSelect = document.getElementById(`variant-${variantId}`);
                if (radioToSelect) {
                    radioToSelect.checked = true;
                    selectedVariantInput.value = variantId;
                    updateProductInfo(radioToSelect);
                }
            });
        });

        // Prevent form submission if variant is not selected
        const form = document.getElementById('add-to-cart-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (variantRadios.length > 0 && !selectedVariantInput.value) {
                    e.preventDefault();
                    alert('Vui lòng chọn phiên bản sản phẩm trước khi thêm vào giỏ hàng.');
                }
            });
        }

        // --- Initialization on page load ---

        // Re-select old variant if any (e.g., after form validation error)
        const oldVariantId = "{{ old('variant_id') }}";
        if (oldVariantId) {
            const oldRadio = document.getElementById(`variant-${oldVariantId}`);
            if (oldRadio) {
                oldRadio.checked = true;
                selectedVariantInput.value = oldVariantId;
                updateProductInfo(oldRadio);
            }
        } else {
            // Set initial state for main product
            updateProductInfo(null);
        }
    });
</script>

<style>
    .thumbnail-wrapper {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .img-thumbnail {
        border-radius: 12px;
        border: 3px solid #dee2e6;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .img-thumbnail:hover {
        transform: scale(1.05);
        border-color: #0d6efd;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }

    .img-thumbnail.active {
        border-color: #0d6efd;
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(13, 110, 253, 0.3);
    }

    .variant-option {
        border-color: #dee2e6;
    }

    .variant-option:hover {
        border-color: #0d6efd !important;
        background-color: #f8f9ff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15) !important;
    }

    .variant-option.active {
        border-color: #0d6efd !important;
        background-color: #f8f9ff !important;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15) !important;
    }

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection