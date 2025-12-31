@extends('layouts.app')

@section('title', $product->name . ' - مقارنة الأسعار')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    <!-- رأس الصفحة -->
    <div class="bg-white border-b border-gray-200 py-10 shadow-sm">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <!-- صورة المنتج -->
                <div class="w-40 h-40 bg-gray-100 rounded-3xl flex items-center justify-center shadow-inner p-4">
                    @if($product->image)
                        <img src="{{ $product->image_url }}" class="w-full h-full object-contain mix-blend-multiply">
                    @else
                        <i class="fa-solid fa-box-open text-8xl text-gray-300"></i>
                    @endif
                </div>
                
                <!-- معلومات المنتج -->
                <div class="flex-grow text-center md:text-right">
                    <!-- مسار التنقل -->
                    <div class="flex items-center justify-center md:justify-start gap-2 text-sm text-gray-500 mb-3">
                        <a href="{{ route('home') }}" class="hover:text-primary">الرئيسية</a>
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                        <a href="{{ route('category.show', $product->brand->subCategory->category->slug) }}" class="hover:text-primary">
                            {{ $product->brand->subCategory->category->name }}
                        </a>
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                        <span class="text-primary font-bold">{{ $product->name }}</span>
                    </div>
                    
                    <!-- العنوان -->
                    <h1 class="text-3xl md:text-5xl font-black text-gray-800 mb-2">{{ $product->name }}</h1>
                    
                    <!-- الماركة -->
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-4">
                        @if($product->brand->logo)
                            <img src="{{ asset('storage/' . $product->brand->logo) }}" class="h-8">
                        @endif
                        <span class="text-xl font-bold text-gray-600">{{ $product->brand->name }}</span>
                    </div>
                    
                    <!-- أفضل سعر -->
                    @if($entries->count() > 0)
                    <div class="inline-block bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-2xl shadow-lg">
                        <div class="text-sm font-bold opacity-90">أفضل سعر متوفر</div>
                        <div class="text-4xl font-black">{{ number_format($entries->first()->price) }} <span class="text-xl">₪</span></div>
                    </div>
                    @endif
                </div>
                
                <!-- إحصائيات سريعة -->
                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200">
                    <div class="text-center">
                        <div class="text-3xl font-black text-primary">{{ $entries->count() }}</div>
                        <div class="text-sm text-gray-500">عرض سعر</div>
                    </div>
                    <div class="flex gap-4 mt-4">
                        <div class="text-center">
                            <div class="text-lg font-bold text-gray-700">{{ number_format($product->min_price) }} ₪</div>
                            <div class="text-xs text-gray-400">أقل سعر</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-gray-700">{{ number_format($product->max_price) }} ₪</div>
                            <div class="text-xs text-gray-400">أعلى سعر</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="container mx-auto px-4 mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- قسم العروض -->
        <div class="lg:col-span-2">
            <!-- فلترة العروض -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <h3 class="font-black text-xl text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-list-ul text-primary"></i>
                        العروض المتاحة ({{ $entries->count() }})
                    </h3>
                    
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-500">فرز حسب:</span>
                        <select id="sortSelect" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-primary focus:border-primary">
                            <option value="price_asc">السعر (من الأقل)</option>
                            <option value="price_desc">السعر (من الأعلى)</option>
                            <option value="newest">الأحدث أولاً</option>
                            <option value="featured">المميزة أولاً</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- قائمة العروض -->
            <div id="entriesList" class="space-y-4">
                @forelse($entries as $entry)
                <div class="bg-white p-5 rounded-2xl border shadow-sm hover:shadow-md transition flex flex-col md:flex-row justify-between items-center gap-4 relative overflow-hidden {{ $entry->is_featured ? 'border-yellow-200 bg-yellow-50/30' : ($entry->shop_id ? 'border-blue-200 bg-blue-50/30' : 'border-gray-100') }}">
                    
                    <!-- شارة العرض المميز -->
                    @if($entry->is_featured)
                    <div class="absolute top-0 right-0 bg-gradient-to-r from-yellow-500 to-amber-500 text-white text-xs font-bold px-3 py-1 rounded-bl-xl shadow-sm z-10">
                        <i class="fa-solid fa-star"></i> مميز
                    </div>
                    @endif
                    
                    <!-- رقم العرض -->
                    <div class="absolute top-2 left-2 text-[10px] font-mono text-gray-400 bg-white/80 px-2 py-1 rounded shadow-sm border border-gray-100">
                        #{{ $entry->id }}
                    </div>

                    <!-- معلومات البائع -->
                    <div class="flex items-center gap-4 w-full md:w-auto mt-6 md:mt-0">
                        <div class="w-14 h-14 rounded-full flex items-center justify-center text-white font-bold shadow-sm border-2 overflow-hidden {{ $entry->shop_id ? 'bg-blue-600 border-blue-200' : 'bg-gray-400 border-white' }}">
                            @if($entry->shop_id && $entry->shop->logo)
                                <img src="{{ $entry->shop->logo_url }}" class="w-full h-full object-cover">
                            @elseif($entry->shop_id)
                                <i class="fa-solid fa-store text-xl"></i>
                            @else
                                <i class="fa-solid fa-user text-xl"></i>
                            @endif
                        </div>
                        
                        <div>
                            <h4 class="font-bold text-gray-800 flex items-center gap-2">
                                @if($entry->shop_id)
                                    <a href="{{ route('shop.show', $entry->shop->slug) }}" class="hover:text-primary transition hover:underline">
                                        {{ $entry->shop->name }}
                                    </a>
                                    @if($entry->shop->is_verified)
                                        <i class="fa-solid fa-circle-check text-blue-500 text-xs" title="متجر موثق"></i>
                                    @endif
                                @else
                                    <span>عند: {{ $entry->manual_shop_name ?? 'زبون' }}</span>
                                @endif
                            </h4>
                            <div class="text-xs text-gray-500 flex items-center gap-3 font-medium">
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-location-dot text-primary"></i>
                                    {{ $entry->city->name }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid {{ $entry->condition == 'new' ? 'fa-gift text-green-500' : 'fa-recycle text-orange-500' }}"></i>
                                    {{ $entry->condition == 'new' ? 'جديد' : 'مستعمل' }}
                                </span>
                                @if($entry->contact_phone)
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-phone"></i>
                                    {{ $entry->contact_phone }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- التفاصيل الإضافية -->
                    <div class="text-center md:text-right flex-grow w-full md:w-auto bg-gray-50/50 p-3 rounded-lg md:bg-transparent md:p-0">
                        @if($entry->notes)
                        <p class="text-sm text-gray-600 max-w-xs mx-auto md:mx-0 italic mb-2">
                            "{{ Str::limit($entry->notes, 80) }}"
                        </p>
                        @endif
                        
                        @if($entry->image)
                        <a href="{{ asset('storage/'.$entry->image) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-primary hover:underline">
                            <i class="fa-solid fa-image"></i>
                            شاهد صورة المنتج
                        </a>
                        @endif
                    </div>

                    <!-- السعر -->
                    <div class="text-center min-w-[120px]">
                        <div class="text-3xl font-black {{ $entry->is_featured ? 'text-yellow-600' : ($entry->shop_id ? 'text-blue-600' : 'text-gray-800') }}">
                            {{ number_format($entry->price) }} <span class="text-sm text-gray-400 font-medium">₪</span>
                        </div>
                        <div class="text-[10px] text-gray-400 mt-1">
                            {{ $entry->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white p-8 rounded-2xl text-center border border-gray-200 border-dashed">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-inbox"></i>
                    </div>
                    <p class="text-gray-500 font-bold">لا توجد عروض أسعار لهذا المنتج بعد.</p>
                    <p class="text-gray-400 text-sm mt-1">كن أول من يضيف سعراً للمساعدة في مقارنة الأسعار</p>
                    <a href="{{ route('product.create') }}" class="inline-block mt-4 px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-red-700 transition">
                        <i class="fa-solid fa-plus ml-1"></i>
                        أضف سعراً جديداً
                    </a>
                </div>
                @endforelse
            </div>
        </div>

        <!-- الشريط الجانبي -->
        <div class="space-y-6">
            <!-- دعوة لإضافة سعر -->
            <div class="bg-gradient-to-br from-secondary to-gray-900 text-white p-6 rounded-3xl shadow-lg text-center">
                <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <h3 class="font-bold text-xl mb-2">معك سعر أرخص؟</h3>
                <p class="text-gray-300 text-sm mb-6">شارك تجربتك وساعد الناس تلاقي أفضل عرض</p>
                <a href="{{ route('product.create') }}?product_id={{ $product->id }}" class="block w-full bg-primary text-white font-bold py-3 rounded-xl hover:bg-rose-600 transition shadow-md">
                    أضف عرض سعر
                </a>
            </div>

            <!-- معلومات المنتج -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-primary"></i>
                    معلومات المنتج
                </h4>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500">التصنيف:</span>
                        <span class="font-bold text-gray-800">
                            <a href="{{ route('category.show', $product->brand->subCategory->category->slug) }}" class="hover:text-primary">
                                {{ $product->brand->subCategory->category->name }}
                            </a>
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-500">الماركة:</span>
                        <span class="font-bold text-gray-800">{{ $product->brand->name }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-500">عدد العروض:</span>
                        <span class="font-bold text-primary">{{ $entries->count() }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-500">نطاق الأسعار:</span>
                        <span class="font-bold text-gray-800">
                            {{ number_format($product->min_price) }} - {{ number_format($product->max_price) }} ₪
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-500">متوسط السعر:</span>
                        <span class="font-bold text-gray-800">{{ number_format($product->average_price) }} ₪</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-500">المدن المتاحة:</span>
                        <span class="font-bold text-gray-800">{{ $product->cities->count() }} مدينة</span>
                    </div>
                </div>
            </div>

            <!-- المدن المتاحة -->
            @if($product->cities->count() > 0)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <i class="fa-solid fa-city text-primary"></i>
                    المدن المتاحة
                </h4>
                
                <div class="grid grid-cols-2 gap-2">
                    @foreach($product->cities as $city)
                    <div class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                        <i class="fa-solid fa-location-dot text-gray-400"></i>
                        <span class="text-sm font-bold text-gray-700">{{ $city->name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- منتجات ذات صلة -->
            @php
                $relatedProducts = \App\Models\Product::where('brand_id', $product->brand_id)
                    ->where('id', '!=', $product->id)
                    ->where('is_active', true)
                    ->with(['cheapestEntry', 'brand'])
                    ->withCount(['activeEntries'])
                    ->take(4)
                    ->get();
            @endphp
            
            @if($relatedProducts->count() > 0)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <i class="fa-solid fa-link text-primary"></i>
                    منتجات ذات صلة
                </h4>
                
                <div class="space-y-3">
                    @foreach($relatedProducts as $related)
                    <a href="{{ route('product.show', $related->id) }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition group">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                            @if($related->image)
                                <img src="{{ $related->image_url }}" class="w-full h-full object-contain">
                            @else
                                <i class="fa-solid fa-box text-gray-400"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h5 class="font-bold text-gray-800 text-sm group-hover:text-primary transition line-clamp-1">
                                {{ $related->name }}
                            </h5>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-xs text-gray-500">
                                    {{ $related->active_entries_count }} عرض
                                </span>
                                @if($related->cheapestEntry)
                                <span class="text-xs font-bold text-primary">
                                    {{ number_format($related->cheapestEntry->price) }} ₪
                                </span>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- JavaScript للفلترة -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sortSelect = document.getElementById('sortSelect');
    const entriesList = document.getElementById('entriesList');
    const entries = Array.from(entriesList.children);
    
    sortSelect.addEventListener('change', function() {
        const sortedEntries = [...entries];
        
        switch(this.value) {
            case 'price_asc':
                sortedEntries.sort((a, b) => {
                    const priceA = parseInt(a.querySelector('.text-3xl').textContent.replace(/,/g, ''));
                    const priceB = parseInt(b.querySelector('.text-3xl').textContent.replace(/,/g, ''));
                    return priceA - priceB;
                });
                break;
                
            case 'price_desc':
                sortedEntries.sort((a, b) => {
                    const priceA = parseInt(a.querySelector('.text-3xl').textContent.replace(/,/g, ''));
                    const priceB = parseInt(b.querySelector('.text-3xl').textContent.replace(/,/g, ''));
                    return priceB - priceA;
                });
                break;
                
            case 'newest':
                sortedEntries.sort((a, b) => {
                    const timeA = a.querySelector('.text-\\[10px\\]').textContent;
                    const timeB = b.querySelector('.text-\\[10px\\]').textContent;
                    // يمكن تحسين هذا بمقارنة التواريخ الفعلية
                    return 0; // مؤقتاً
                });
                break;
                
            case 'featured':
                sortedEntries.sort((a, b) => {
                    const isFeaturedA = a.classList.contains('border-yellow-200');
                    const isFeaturedB = b.classList.contains('border-yellow-200');
                    return isFeaturedB - isFeaturedA;
                });
                break;
        }
        
        // إعادة ترتيب العناصر
        sortedEntries.forEach(entry => {
            entriesList.appendChild(entry);
        });
    });
});
</script>
@endsection