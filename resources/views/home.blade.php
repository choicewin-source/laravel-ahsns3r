@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#FFF9F3] font-sans" dir="rtl">
    
    <!-- استدعاء الخط والأنيميشن -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
        body { font-family: 'Tajawal', sans-serif; }

        /* Animation Styles */
        @keyframes float-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes float-medium { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        @keyframes float-fast { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes bounce-slow { 0%, 100% { transform: translate(-50%, 0); } 50% { transform: translate(-50%, -5px); } }
        
        .animate-float-slow { animation: float-slow 4s ease-in-out infinite; }
        .animate-float-medium { animation: float-medium 3s ease-in-out infinite; }
        .animate-float-fast { animation: float-fast 5s ease-in-out infinite; }
        .animate-bounce-slow { animation: bounce-slow 3s ease-in-out infinite; }

        /* تحسينات للشبكة */
        .product-card {
            transition: all 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>

    <!-- 1. شريط البحث والفلترة السريع -->
    <div class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm py-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                
                <!-- مربع البحث -->
                <div class="flex-1 w-full">
                    <form action="{{ route('product.search') }}" method="GET" class="relative flex group shadow-sm rounded-lg overflow-hidden border border-gray-300 focus-within:ring-2 focus-within:ring-red-500 transition-all bg-white">
                        <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-red-600 cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                        <input type="text" name="q" value="{{ request('q') }}" class="block w-full p-2.5 pr-10 text-sm text-gray-900 border-none bg-transparent focus:ring-0 font-bold" placeholder="ابحث عن منتج...">
                        
                        <div class="w-px bg-gray-300 my-2"></div>
                        
                        <select name="city_id" class="bg-gray-50 border-none text-gray-700 text-sm font-bold focus:ring-0 p-2.5 cursor-pointer hover:bg-gray-100 w-32">
                            <option value="">كل المدن</option>
                            @foreach(\App\Models\City::active()->get() as $city)
                                <option value="{{ $city->id }}" {{ request('city_id') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <!-- شريط تصنيفات سريع -->
                <div class="hidden md:flex gap-3 overflow-x-auto no-scrollbar">
                    @foreach($categories->take(6) as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" class="text-xs font-bold text-gray-600 bg-gray-50 px-3 py-1.5 rounded-full hover:bg-red-50 hover:text-red-600 transition border border-gray-100 text-decoration-none whitespace-nowrap">
                            <i class="fa-solid {{ $cat->icon }} ml-1"></i>
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Hero Section -->
    <div class="relative bg-gradient-to-br from-red-50 to-orange-50 overflow-hidden min-h-[550px] flex items-center justify-center py-20 border-b border-[#F5EBE0]">
        
        <!-- خلفية جمالية -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-200 rounded-full -translate-y-32 translate-x-32 opacity-20"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-orange-200 rounded-full translate-y-48 -translate-x-48 opacity-20"></div>

        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-black text-gray-800 mb-4 leading-tight">
                {{ $settings['site_name'] ?? 'أحسن سعر' }}
            </h1>
            <h2 class="text-2xl md:text-4xl font-extrabold text-gray-700 mb-6">
                الأسعار الأفضل في <span class="text-red-600">غزة</span>
            </h2>
            <p class="text-gray-500 text-lg font-medium max-w-lg mx-auto bg-white/70 backdrop-blur-sm py-2 px-6 rounded-full border border-white/60">
                {{ $settings['site_description'] ?? 'اختار، قارن، واشتري صح .. وفر فلوسك وجهدك' }}
            </p>
            
            <!-- إحصائيات سريعة -->
            <div class="flex flex-wrap justify-center gap-6 mt-8">
                <div class="text-center">
                    <div class="text-3xl font-black text-red-600">{{ \App\Models\Product::active()->count() }}</div>
                    <div class="text-sm text-gray-500">منتج</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-red-600">{{ \App\Models\ProductEntry::where('status', 'approved')->count() }}</div>
                    <div class="text-sm text-gray-500">عرض سعر</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-red-600">{{ \App\Models\Shop::where('is_approved', true)->count() }}</div>
                    <div class="text-sm text-gray-500">متجر</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-red-600">{{ \App\Models\City::active()->count() }}</div>
                    <div class="text-sm text-gray-500">مدينة</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. قسم التصنيفات -->
    <div class="bg-white py-12">
        <div class="text-center mb-10">
            <h3 class="text-2xl font-black text-gray-800 inline-block relative z-10">
                <span class="flex items-center justify-center gap-2">
                    <i class="fa-solid fa-tags text-red-600"></i>
                    تصفح الأقسام
                </span>
                <div class="absolute w-full h-3 bg-red-100 bottom-1 -z-10 rounded-full"></div>
            </h3>
            <p class="text-gray-500 mt-2">اختر القسم الذي تبحث فيه عن أفضل الأسعار</p>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                @foreach($categories as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}" class="flex flex-col items-center group cursor-pointer text-decoration-none">
                        <div class="w-20 h-20 md:w-24 md:h-24 rounded-2xl bg-gradient-to-br from-gray-50 to-white border-2 border-gray-100 flex items-center justify-center mb-3 shadow-sm group-hover:border-red-300 group-hover:shadow-lg group-hover:scale-105 transition-all duration-300">
                            <i class="fa-solid {{ $cat->icon }} text-3xl md:text-4xl text-gray-400 group-hover:text-red-600 transition-colors"></i>
                        </div>
                        <span class="text-sm font-bold text-gray-700 group-hover:text-red-600 transition-colors text-center">
                            {{ $cat->name }}
                        </span>
                        <span class="text-xs text-gray-400 mt-1">{{ $cat->products_count ?? 0 }} منتج</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 4. أحدث العروض -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-black text-gray-800 flex items-center gap-3">
                        <span class="w-3 h-8 bg-red-600 rounded-full"></span>
                        أحدث العروض المضافة
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">أسعار حديثة أضافها المستخدمون</p>
                </div>
                <a href="{{ route('product.create') }}" class="text-red-600 font-bold hover:underline text-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i>
                    أضف سعراً جديداً
                </a>
            </div>

            @if($latestEntries->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($latestEntries as $entry)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden product-card">
                        <!-- رأس البطاقة -->
                        <div class="p-4 border-b border-gray-100">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-bold text-gray-900 text-sm line-clamp-2">
                                        {{ $entry->product->name }}
                                    </h3>
                                    <p class="text-xs text-gray-400 mt-1">
                                        <i class="fa-solid fa-tag"></i>
                                        {{ $entry->product->brand->name ?? 'عام' }}
                                    </p>
                                </div>
                                @if($entry->shop_id && $entry->shop)
                                    <span class="bg-blue-50 text-blue-600 text-[10px] font-bold px-2 py-1 rounded">متجر</span>
                                @else
                                    <span class="bg-green-50 text-green-600 text-[10px] font-bold px-2 py-1 rounded">زبون</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- محتوى البطاقة -->
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold">السعر</p>
                                    <span class="text-2xl font-black text-red-600 leading-none">
                                        {{ number_format($entry->price) }} <span class="text-sm font-bold text-gray-400">₪</span>
                                    </span>
                                </div>
                                
                                <div class="text-right">
                                    <p class="text-[10px] text-gray-400 font-bold">المدينة</p>
                                    <span class="text-sm font-bold text-gray-600">
                                        <i class="fa-solid fa-location-dot text-red-500"></i>
                                        {{ $entry->city->name }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- معلومات البائع -->
                            <div class="flex items-center gap-3 pt-4 border-t border-gray-50">
                                <div class="w-8 h-8 rounded-full overflow-hidden">
                                    @if($entry->shop_id && $entry->shop && $entry->shop->logo)
                                        <img src="{{ asset('storage/' . $entry->shop->logo) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-red-100 flex items-center justify-center text-red-600 text-xs">
                                            <i class="fa-solid fa-store"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-bold text-gray-700">
                                        {{ $entry->shop ? $entry->shop->name : ($entry->manual_shop_name ?? 'مستخدم') }}
                                    </p>
                                    <p class="text-[10px] text-gray-400">
                                        {{ $entry->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- زر التفاصيل -->
                        <div class="px-4 pb-4">
                            <a href="{{ route('product.show', $entry->product->id) }}" class="block w-full text-center bg-gray-900 text-white text-sm font-bold py-2.5 rounded-lg hover:bg-red-600 transition">
                                <i class="fa-solid fa-chart-line ml-1"></i>
                                قارن الأسعار
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- رابط عرض المزيد -->
            <div class="mt-10 text-center">
                <a href="{{ route('product.search') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white border border-gray-200 rounded-full font-bold text-gray-600 hover:bg-gray-50 hover:text-red-600 transition shadow-sm">
                    <span>عرض المزيد من العروض</span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-4xl text-gray-300 mx-auto mb-4">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-600">لا توجد عروض حديثة</h3>
                <p class="text-gray-400 text-sm mt-1">كن أول من يضيف سعراً جديداً</p>
                <a href="{{ route('product.create') }}" class="inline-block mt-4 px-6 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition">
                    <i class="fa-solid fa-plus ml-1"></i>
                    أضف سعراً جديداً
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- 5. المنتجات المميزة -->
    @if($featuredProducts->count() > 0)
    <div class="bg-white py-16 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h3 class="text-2xl font-black text-gray-800 inline-block relative z-10">
                    <span class="flex items-center justify-center gap-2">
                        <i class="fa-solid fa-star text-yellow-500"></i>
                        منتجات مميزة
                    </span>
                    <div class="absolute w-full h-3 bg-yellow-100 bottom-1 -z-10 rounded-full"></div>
                </h3>
                <p class="text-gray-500 mt-2">أفضل المنتجات مع أسعار تنافسية</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <a href="{{ route('product.show', $product->id) }}" class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden product-card block text-decoration-none">
                        <!-- الصورة -->
                        <div class="h-48 bg-gray-50 flex items-center justify-center relative">
                            @if($product->image)
                                <img src="{{ $product->image_url }}" class="h-full w-full object-contain p-4">
                            @else
                                <div class="text-gray-200 text-6xl">
                                    <i class="fa-solid fa-box"></i>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="bg-red-600 text-white text-[10px] font-bold px-2 py-1 rounded">مميز</span>
                            </div>
                        </div>
                        
                        <!-- المحتوى -->
                        <div class="p-4">
                            <h3 class="font-bold text-gray-900 text-sm mb-2 line-clamp-2">
                                {{ $product->name }}
                            </h3>
                            
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                    {{ $product->brand->name ?? 'عام' }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    <i class="fa-solid fa-tags ml-1"></i>
                                    {{ $product->active_entries_count }} عرض
                                </span>
                            </div>
                            
                            <!-- السعر -->
                            <div class="mt-4 pt-3 border-t border-gray-50">
                                @if($product->cheapestEntry)
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold">أقل سعر</p>
                                            <span class="text-xl font-black text-red-600">
                                                {{ number_format($product->cheapestEntry->price) }} <span class="text-sm text-gray-400">₪</span>
                                            </span>
                                        </div>
                                        <span class="text-xs bg-green-50 text-green-600 px-2 py-1 rounded font-bold">متوفر</span>
                                    </div>
                                @else
                                    <div class="text-center py-2">
                                        <span class="text-sm text-gray-400">لا توجد عروض بعد</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- 6. دعوة لإضافة متجر -->
    @guest
    <div class="bg-gradient-to-r from-red-600 to-orange-500 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h3 class="text-2xl md:text-3xl font-black mb-4">هل تملك متجراً؟</h3>
            <p class="text-lg opacity-90 mb-8">انضم إلى منصتنا واعرض منتجاتك للآلاف من العملاء في غزة</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('shops.create') }}" class="bg-white text-red-600 font-bold px-8 py-3 rounded-lg hover:bg-gray-100 transition shadow-lg">
                    <i class="fa-solid fa-store ml-2"></i>
                    سجل متجرك الآن
                </a>
                <a href="{{ route('product.create') }}" class="bg-transparent border-2 border-white text-white font-bold px-8 py-3 rounded-lg hover:bg-white/10 transition">
                    <i class="fa-solid fa-plus ml-2"></i>
                    أضف سعراً جديداً
                </a>
            </div>
        </div>
    </div>
    @endguest
</div>

@endsection