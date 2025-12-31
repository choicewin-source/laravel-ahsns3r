// views.products..blade.php

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 min-h-[80vh]">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black text-dark mb-2">إضافة عرض سعر جديد</h1>
            <p class="text-gray-500">اختر نوع المنتج، حدد الموديل، وشارك السعر</p>
        </div>

        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-xl border border-gray-100">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <!-- === 1. اختيار المنتج (متسلسل) === -->
                <div class="space-y-4 bg-gray-50 p-6 rounded-2xl border border-gray-200">
                    <h3 class="font-bold text-dark flex items-center gap-2 mb-4">
                        <span class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-xs">1</span>
                        اختر المنتج
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">القسم الرئيسي</label>
                            <select id="category_select" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary"><option value="">-- اختر القسم --</option>@foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">نوع المنتج</label>
                            <select id="subcategory_select" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary bg-gray-100" disabled><option value="">-- اختر القسم أولاً --</option></select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">الشركة / الماركة</label>
                            <select id="brand_select" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary bg-gray-100" disabled><option value="">-- اختر النوع أولاً --</option></select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">الموديل / الاسم</label>
                            <select name="product_id" id="product_select" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary bg-gray-100" disabled required><option value="">-- اختر الشركة أولاً --</option></select>
                        </div>
                    </div>
                </div>

                <!-- === 2. تفاصيل السعر === -->
                <div id="price_details_section" class="hidden space-y-6 opacity-0 transition-all duration-500">
                    <div class="border-t border-gray-200 my-6"></div>
                    <h3 class="font-bold text-dark flex items-center gap-2 mb-4">
                        <span class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-xs">2</span>
                        تفاصيل العرض
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- السعر -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">السعر (شيكل) <span class="text-red-500">*</span></label>
                            <input type="number" name="price" required class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary font-bold text-lg" placeholder="مثلاً: 1500">
                        </div>

                        <!-- المدينة -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">المدينة <span class="text-red-500">*</span></label>
                            <select name="city_id" required class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary">
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- اسم المحل (للزبائن والزوار فقط) -->
                    @if(!auth()->check() || auth()->user()->role !== 'shop')
                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <label class="block text-sm font-bold text-dark mb-2">اسم المحل / المعرض <span class="text-red-500">*</span></label>
                        <input type="text" name="manual_shop_name" required class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary" placeholder="عند مين لقيت هذا السعر؟ (مثلاً: معرض العمدة)">
                        <p class="text-xs text-gray-500 mt-1">اكتب اسم المحل عشان الناس تعرف وين تروح.</p>
                    </div>
                    @endif

                    <!-- الحالة -->
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer"><input type="radio" name="condition" value="new" checked class="hidden peer"><div class="py-3 text-center border rounded-xl peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition font-bold">جديد</div></label>
                        <label class="flex-1 cursor-pointer"><input type="radio" name="condition" value="used" class="hidden peer"><div class="py-3 text-center border rounded-xl peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition font-bold">مستعمل</div></label>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">رقم جوال للتواصل (اختياري)</label>
                            <input type="text" name="contact_phone" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary" placeholder="059xxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">صورة (اختياري)</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer border rounded-xl p-2">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">ملاحظات إضافية</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary" placeholder="تفاصيل إضافية..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-dark text-white font-bold py-4 rounded-xl hover:bg-primary transition shadow-lg text-lg">نشر السعر</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- JS نفس السابق -->
<script>
    const categorySelect = document.getElementById('category_select');
    const subcategorySelect = document.getElementById('subcategory_select');
    const brandSelect = document.getElementById('brand_select');
    const productSelect = document.getElementById('product_select');
    const priceSection = document.getElementById('price_details_section');

    categorySelect.addEventListener('change', function() {
        const catId = this.value; resetSelect(subcategorySelect); resetSelect(brandSelect); resetSelect(productSelect); priceSection.classList.add('hidden', 'opacity-0');
        if(catId) fetchData(`/ajax/subcategories/${catId}`, subcategorySelect);
    });
    subcategorySelect.addEventListener('change', function() {
        const subId = this.value; resetSelect(brandSelect); resetSelect(productSelect);
        if(subId) fetchData(`/ajax/brands/${subId}`, brandSelect);
    });
    brandSelect.addEventListener('change', function() {
        const brandId = this.value; resetSelect(productSelect);
        if(brandId) fetchData(`/ajax/products/${brandId}`, productSelect);
    });
    productSelect.addEventListener('change', function() {
        if(this.value) { priceSection.classList.remove('hidden'); setTimeout(() => priceSection.classList.remove('opacity-0'), 100); } else { priceSection.classList.add('hidden', 'opacity-0'); }
    });
    function fetchData(url, target) {
        fetch(url).then(r => r.json()).then(d => {
            target.innerHTML = '<option value="">-- اختر --</option>';
            d.forEach(i => { let o = document.createElement('option'); o.value = i.id; o.textContent = i.name; target.appendChild(o); });
            target.disabled = false; target.classList.remove('bg-gray-100');
        });
    }
    function resetSelect(s) { s.innerHTML = '<option value="">-- اختر ما قبله --</option>'; s.disabled = true; s.classList.add('bg-gray-100'); }
</script>
@endsection