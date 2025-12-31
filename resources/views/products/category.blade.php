@extends('layouts.app')

@section('title', $category->name . ' - ' . ($settings['site_name'] ?? 'أحسن سعر'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- هيدر القسم -->
    <div class="bg-gradient-to-r from-primary to-red-600 text-white py-12 mb-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-4xl border border-white/30 shadow-lg">
                        <i class="fa-solid {{ $category->icon }}"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl md:text-5xl font-black mb-2">{{ $category->name }}</h1>
                        <p class="opacity-90 text-lg">{{ $category->description ?? 'تصفح المنتجات وقارن الأسعار' }}</p>
                    </div>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/20">
                    <div class="text-center">
                        <div class="text-3xl font-black">{{ $products->total() }}</div>
                        <div class="text-sm opacity-90">منتج متوفر</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 mb-16">
        <!-- الفلترة بالأقسام الفرعية -->
        @if($subCategories->count() > 0)
        <div class="mb-10">
            <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-filter text-primary"></i>
                اختر النوع:
            </h3>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('category.show', $category->slug) }}" class="px-5 py-2.5 rounded-full font-bold shadow-sm transition {{ !request('subcategory_id') ? 'bg-primary text-white ring-2 ring-offset-2 ring-primary' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    الكل ({{ $products->total() }})
                </a>
                
                @foreach($subCategories as $sub)
                <a href="{{ route('category.show', $category->slug) }}?subcategory_id={{ $sub->id }}" class="px-5 py-2.5 rounded-full font-bold bg-white border border-gray-200 text-gray-600 hover:border-primary hover:text-primary transition {{ request('subcategory_id') == $sub->id ? 'border-primary text-primary bg-primary/10' : '' }}">
                    {{ $sub->name }} ({{ $sub->products_count ?? 0 }})
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- فلترة إضافية -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- بحث داخل القسم -->
                <div>
                    <input type="text" id="searchInCategory" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary" placeholder="ابحث عن منتج...">
                </div>
                
                <!-- فلترة حسب الماركة -->
                <div>
                    <select id="filterBrand" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary">
                        <option value="">كل الماركات</option>
                        @php
                            $brands = \App\Models\Brand::whereHas('subCategory', function($q) use ($category) {
                                $q->where('category_id', $category->id);
                            })->where('is_active', true)->orderBy('name')->get();
                        @endphp
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- فلترة حسب السعر -->
                <div>
                    <select id="filterPrice" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary">
                        <option value="">كل الأسعار</option>
                        <option value="0-500">أقل من 500 ₪</option>
                        <option value="500-1000">500 - 1000 ₪</option>
                        <option value="1000-2000">1000 - 2000 ₪</option>
                        <option value="2000-5000">2000 - 5000 ₪</option>
                        <option value="5000-10000">5000 - 10000 ₪</option>
                        <option value="10000-999999">أكثر من 10000 ₪</option>
                    </select>
                </div>
                
                <!-- فلترة حسب التوفر -->
                <div>
                    <select id="filterAvailability" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary">
                        <option value="">جميع المنتجات</option>
                        <option value="with_offers">لديه عروض فقط</option>
                        <option value="no_offers">بدون عروض</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- شبكة المنتجات -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="productsGrid">
            @forelse($products as $product)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-2 transition duration-300 flex flex-col group product-card">
                <!-- الصورة -->
                <div class="h-56 bg-gray-50 flex items-center justify-center relative p-4">
                    @if($product->image)
                        <img src="{{ $product->image_url }}" class="h-full w-full object-contain mix-blend-multiply group-hover:scale-110 transition duration-500">
                    @else
                        <i class="fa-solid fa-box-open text-7xl text-gray-200 group-hover:text-primary/50 transition duration-500 group-hover:scale-110"></i>
                    @endif
                    
                    <!-- العلامة التجارية -->
                    <span class="absolute top-3 right-3 text-[10px] font-black text-gray-400 bg-white px-2 py-1 rounded shadow-sm uppercase">
                        {{ $product->brand->name ?? '' }}
                    </span>
                    
                    <!-- زر سريع لإضافة سعر -->
                    <a href="{{ route('product.create') }}?product_id={{ $product->id }}" class="absolute top-3 left-3 w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-primary shadow-sm opacity-0 group-hover:opacity-100 transition z-20 hover:bg-primary hover:text-white" title="أضف سعر">
                        <i class="fa-solid fa-plus"></i>
                    </a>
                </div>
                
                <!-- المحتوى -->
                <div class="p-5 flex-grow flex flex-col">
                    <h3 class="font-black text-lg text-gray-800 mb-1 line-clamp-2 group-hover:text-primary transition">{{ $product->name }}</h3>
                    <p class="text-xs font-bold text-gray-400 mb-4 bg-gray-50 inline-block px-2 py-1 rounded self-start">
                        {{ $product->brand->name ?? 'عام' }}
                    </p>
                    
                    <!-- الإحصائيات -->
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                        <span class="flex items-center gap-1">
                            <i class="fa-solid fa-tags text-primary"></i>
                            <b>{{ $product->active_entries_count }}</b> عروض
                        </span>
                        <span class="text-xs bg-green-50 text-green-600 px-2 py-1 rounded font-bold">
                            {{ $product->cheapestEntry ? number_format($product->cheapestEntry->price) . ' ₪' : 'بدون عروض' }}
                        </span>
                    </div>
                    
                    <!-- الأزرار -->
                    <div class="mt-auto pt-4 border-t border-gray-50">
                        @if($product->active_entries_count > 0)
                            <a href="{{ route('product.show', $product->id) }}" class="flex items-center justify-center gap-2 w-full bg-secondary text-white text-center py-3 rounded-xl font-bold hover:bg-primary transition shadow-lg shadow-gray-200">
                                <span>قارن الأسعار</span>
                                <i class="fa-solid fa-arrow-left text-xs transition group-hover:-translate-x-1"></i>
                            </a>
                        @else
                            <a href="{{ route('product.create') }}?product_id={{ $product->id }}" class="flex items-center justify-center gap-2 w-full bg-primary text-white text-center py-3 rounded-xl font-bold hover:bg-red-700 transition shadow-lg shadow-gray-200">
                                <span>كن أول من يضيف سعر</span>
                                <i class="fa-solid fa-plus text-xs"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl text-gray-300">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-600">لا توجد منتجات في هذا القسم</h3>
                <p class="text-gray-400">يمكنك إضافة منتجات جديدة</p>
                @auth
                <a href="{{ route('product.create') }}" class="inline-block mt-4 px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-red-700 transition">
                    <i class="fa-solid fa-plus ml-1"></i>
                    أضف منتج جديد
                </a>
                @endauth
            </div>
            @endforelse
        </div>
        
        <!-- التصفح -->
        @if($products->hasPages())
        <div class="mt-12">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>

<!-- JavaScript للفلترة -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInCategory');
    const filterBrand = document.getElementById('filterBrand');
    const filterPrice = document.getElementById('filterPrice');
    const filterAvailability = document.getElementById('filterAvailability');
    const productsGrid = document.getElementById('productsGrid');
    const productCards = Array.from(productsGrid.querySelectorAll('.product-card'));
    
    // دالة الفلترة
    function filterProducts() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedBrand = filterBrand.value;
        const selectedPrice = filterPrice.value;
        const selectedAvailability = filterAvailability.value;
        
        productCards.forEach(card => {
            let show = true;
            
            // فلترة النص
            if (searchTerm) {
                const productName = card.querySelector('h3').textContent.toLowerCase();
                const brandName = card.querySelector('.text-xs').textContent.toLowerCase();
                if (!productName.includes(searchTerm) && !brandName.includes(searchTerm)) {
                    show = false;
                }
            }
            
            // فلترة الماركة
            if (selectedBrand) {
                const brandElement = card.querySelector('.text-xs');
                // يمكن تحسين هذا بجلب الـ ID من البيانات
            }
            
            // فلترة السعر
            if (selectedPrice && selectedPrice !== '') {
                const priceRange = selectedPrice.split('-');
                const minPrice = parseInt(priceRange[0]);
                const maxPrice = parseInt(priceRange[1]);
                const priceText = card.querySelector('.bg-green-50').textContent;
                const price = parseInt(priceText.replace(/[^0-9]/g, ''));
                
                if (!isNaN(price)) {
                    if (price < minPrice || price > maxPrice) {
                        show = false;
                    }
                } else if (selectedPrice !== '0-500') {
                    show = false;
                }
            }
            
            // فلترة التوفر
            if (selectedAvailability === 'with_offers') {
                const offersCount = parseInt(card.querySelector('b').textContent);
                if (offersCount === 0) {
                    show = false;
                }
            } else if (selectedAvailability === 'no_offers') {
                const offersCount = parseInt(card.querySelector('b').textContent);
                if (offersCount > 0) {
                    show = false;
                }
            }
            
            // إظهار/إخفاء المنتج
            if (show) {
                card.style.display = 'flex';
                card.classList.remove('hidden');
            } else {
                card.style.display = 'none';
                card.classList.add('hidden');
            }
        });
        
        // التحقق إذا لم تظهر أي نتائج
        const visibleCards = productCards.filter(card => card.style.display !== 'none');
        if (visibleCards.length === 0) {
            if (!productsGrid.querySelector('.no-results')) {
                const noResults = document.createElement('div');
                noResults.className = 'col-span-full text-center py-20 no-results';
                noResults.innerHTML = `
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl text-gray-300">
                        <i class="fa-solid fa-search"></i>
                    </div>
                    <h3 class="font-bold text-xl text-gray-600">لا توجد نتائج</h3>
                    <p class="text-gray-400">جرب مصطلحات بحث أخرى</p>
                `;
                productsGrid.appendChild(noResults);
            }
        } else {
            const noResults = productsGrid.querySelector('.no-results');
            if (noResults) {
                noResults.remove();
            }
        }
    }
    
    // إضافة مستمعات الأحداث
    searchInput.addEventListener('input', filterProducts);
    filterBrand.addEventListener('change', filterProducts);
    filterPrice.addEventListener('change', filterProducts);
    filterAvailability.addEventListener('change', filterProducts);
});
</script>
@endsection