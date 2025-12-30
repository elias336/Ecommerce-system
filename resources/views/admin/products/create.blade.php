@extends('layouts.admin')

@section('title', 'Add New Product')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
.container-fluid { padding: 2rem; font-family: 'Poppins', sans-serif; background: #f5f7fa; }
.page-header { margin-bottom: 2rem; text-align: center; }
.page-title { font-size: 30px; font-weight: 700; color: #4e73df; }
.form-card { background: #fff; padding: 2rem; border-radius: 20px; max-width: 900px; margin: 0 auto; box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
.form-group { margin-bottom: 1.5rem; }
.form-label { font-weight: 600; display: block; margin-bottom: 6px; }
.required-label:after { content:' *'; color:#ef4444; }
.form-control { width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid #d1d5db; }
.form-control:focus { outline:none; border-color:#4e73df; box-shadow:0 0 12px rgba(78,115,223,0.25); }
.btn { padding: 10px 25px; border-radius:50px; font-weight:600; cursor:pointer; border:none; }
.btn-primary { background: #4e73df; color: #fff; }
.btn-secondary { background: #f3f4f6; color: #374151; border:1px solid #d1d5db; }
.tag-container { display:flex; flex-wrap:wrap; gap:0.5rem; min-height:40px; padding:0.5rem; border:1px solid #d1d5db; border-radius:10px; background:#fdfdff; }
.tag { background:#4e73df; color:#fff; padding:5px 12px; border-radius:20px; display:flex; align-items:center; gap:5px; }
.tag-remove { background:rgba(255,255,255,0.2); border:none; color:white; width:20px; height:20px; border-radius:50%; display:flex; justify-content:center; align-items:center; cursor:pointer; }
.bg-lock { background:#f9fafb; cursor:not-allowed; }
</style>

<div class="container-fluid">
    <div class="page-header">
        <h1 class="page-title">Add New Product</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Validation Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
            @csrf

            {{-- Product Name --}}
            <div class="form-group">
                <label class="form-label required-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            {{-- Category --}}
            <div class="form-group">
                <label class="form-label required-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->category_id }}" @selected(old('category_id') == $category->category_id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Product Type --}}
            <div class="form-group">
                <label class="form-label required-label">Product Type</label>
                <select name="product_type" id="productType" class="form-control" required>
                    <option value="restock" @selected(old('product_type')=='restock')>Restockable Product</option>
                    <option value="one_time" @selected(old('product_type')=='one_time')>One Time Purchase</option>
                    <option value="subscription" @selected(old('product_type')=='subscription')>Subscription Product</option>
                    <option value="digital" @selected(old('product_type')=='digital')>Digital Product</option>
                    <option value="service" @selected(old('product_type')=='service')>Service Product</option>
                </select>
                <div class="form-text" id="typeHelpText">Restockable products can be replenished.</div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    {{-- Base Price --}}
                    <div class="form-group">
                        <label class="form-label required-label">Base Price</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    {{-- Stock --}}
                    <div class="form-group">
                        <label class="form-label required-label" id="stockLabel">Stock Quantity</label>
                        <input type="number" name="stock" id="stockInput" class="form-control" min="0" value="{{ old('stock') }}" required>
                    </div>
                </div>
            </div>

            {{-- Cost Tiers --}}
            <div class="form-group" id="costTiersSection">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label" id="costTiersLabel">Bulk Pricing Tiers (Optional)</label>
                    <button type="button" id="addTier" class="btn btn-primary btn-sm">+ Add Tier</button>
                </div>
                <div id="costTiersContainer"></div>
            </div>

            {{-- Tags --}}
            <div class="form-group">
                <label class="form-label">Product Tags</label>
                <div class="tag-container" id="tagContainer">
                    <input type="text" id="tagInput" class="tag-input" placeholder="Type tag and press Enter">
                </div>
                <input type="hidden" name="tags" id="tagsInput" value="{{ old('tags') }}">
            </div>

            {{-- Image --}}
            <div class="form-group">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            {{-- Description --}}
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe your product...">{{ old('description') }}</textarea>
            </div>

            <div class="form-actions d-flex justify-content-between mt-3">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<template id="priceTierTemplate">
    <div class="cost-tier-card mb-2">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="tier-title">Tier {index}</span>
            <button type="button" class="remove-tier btn btn-secondary btn-sm">×</button>
        </div>
        <div class="row gap-2">
            <div class="col-md-6">
                <input type="number" name="cost_tiers[{index}][min_quantity]" placeholder="Minimum Quantity" class="form-control tier-min-qty" min="1" required>
            </div>
            <div class="col-md-6">
                <input type="number" name="cost_tiers[{index}][price]" placeholder="Price per Unit" class="form-control tier-price" step="0.01" min="0.01" required>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const productType = document.getElementById('productType');
    const stockInput = document.getElementById('stockInput');
    const stockLabel = document.getElementById('stockLabel');
    const typeHelpText = document.getElementById('typeHelpText');
    const costTiersContainer = document.getElementById('costTiersContainer');
    const addTierBtn = document.getElementById('addTier');
    const tagInput = document.getElementById('tagInput');
    const tagContainer = document.getElementById('tagContainer');
    const tagsInput = document.getElementById('tagsInput');

    let tierCount = 0;
    let tags = [];

    // ===== Product Type Handler =====
    function toggleStockAndLabels() {
        const type = productType.value;
        stockInput.readOnly = false;
        stockInput.classList.remove('bg-lock');

        switch(type) {
            case 'one_time':
                stockInput.value = 1;
                stockInput.readOnly = true;
                stockInput.classList.add('bg-lock');
                stockLabel.textContent = 'Stock Quantity (Fixed)';
                typeHelpText.textContent = 'One Time Purchase items are sold once and cannot be restocked.';
                hideCostTiers();
                break;
            case 'digital':
                stockInput.value = 9999;
                stockInput.readOnly = true;
                stockInput.classList.add('bg-lock');
                stockLabel.textContent = 'License Count';
                typeHelpText.textContent = 'Digital products have unlimited licenses.';
                hideCostTiers();
                break;
            case 'subscription':
                stockInput.value = '';
                stockInput.readOnly = true;
                stockInput.classList.add('bg-lock');
                stockLabel.textContent = 'Max Subscribers';
                typeHelpText.textContent = 'Enter max subscribers if applicable.';
                hideCostTiers();
                break;
            case 'service':
                stockInput.value = '';
                stockInput.readOnly = false;
                stockLabel.textContent = 'Available Slots';
                typeHelpText.textContent = 'Service products are booked by time slots.';
                hideCostTiers();
                break;
            case 'restock':
            default:
                stockInput.value = '';
                stockInput.readOnly = false;
                stockLabel.textContent = 'Stock Quantity';
                typeHelpText.textContent = 'Restockable products can be replenished.';
                showCostTiers();
        }
    }

    function showCostTiers() {
        document.getElementById('costTiersSection').style.display = 'block';
        if (tierCount === 0) addCostTier();
    }

    function hideCostTiers() {
        document.getElementById('costTiersSection').style.display = 'none';
        costTiersContainer.innerHTML = '';
        tierCount = 0;
    }

    // ===== Cost Tiers =====
    function addCostTier(minQty = '', price = '') {
        tierCount++;
        const template = document.getElementById('priceTierTemplate').content.cloneNode(true);
        const tierCard = template.querySelector('.cost-tier-card');

        tierCard.querySelector('.tier-title').textContent = `Tier ${tierCount}`;
        const minInput = tierCard.querySelector('.tier-min-qty');
        const priceInput = tierCard.querySelector('.tier-price');
        minInput.name = `cost_tiers[${tierCount}][min_quantity]`;
        priceInput.name = `cost_tiers[${tierCount}][price]`;
        if (minQty) minInput.value = minQty;
        if (price) priceInput.value = price;

        const removeBtn = tierCard.querySelector('.remove-tier');
        removeBtn.onclick = () => {
            tierCard.remove();
            tierCount--;
            updateTiers();
        };
        if (tierCount === 1) removeBtn.style.display = 'none';

        costTiersContainer.appendChild(tierCard);
    }

    function updateTiers() {
        const tiers = costTiersContainer.querySelectorAll('.cost-tier-card');
        tiers.forEach((tier, i) => {
            const idx = i + 1;
            tier.querySelector('.tier-title').textContent = `Tier ${idx}`;
            tier.querySelector('.tier-min-qty').name = `cost_tiers[${idx}][min_quantity]`;
            tier.querySelector('.tier-price').name = `cost_tiers[${idx}][price]`;
            const removeBtn = tier.querySelector('.remove-tier');
            removeBtn.style.display = tiers.length > 1 ? 'block' : 'none';
        });
    }

    addTierBtn.addEventListener('click', () => addCostTier());

    // ===== Tags =====
    function addTag(tagText) {
        tagText = tagText.trim().toLowerCase();
        if (!tagText || tags.includes(tagText)) return;
        tags.push(tagText);

        const tagElement = document.createElement('div');
        tagElement.className = 'tag';
        tagElement.innerHTML = `${tagText}<button type="button" class="tag-remove">×</button>`;
        tagElement.querySelector('.tag-remove').onclick = () => removeTag(tagText);

        tagContainer.insertBefore(tagElement, tagInput);
        updateTagsInput();
        tagInput.value = '';
    }

    function removeTag(tagText) {
        tags = tags.filter(t => t !== tagText);
        const tagElements = tagContainer.querySelectorAll('.tag');
        tagElements.forEach(el => {
            if (el.textContent.includes(tagText)) el.remove();
        });
        updateTagsInput();
    }

    function updateTagsInput() {
        tagsInput.value = JSON.stringify(tags);
    }

    tagInput.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            addTag(tagInput.value);
        }
    });

    tagContainer.addEventListener('click', () => tagInput.focus());

    // ===== Init =====
    toggleStockAndLabels();
    productType.addEventListener('change', toggleStockAndLabels);
});
</script>
@endsection
