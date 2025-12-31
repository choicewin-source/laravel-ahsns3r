//views.products.index.blade.php
@extends('layouts.app')

@section('content')
<!-- هيدر القسم -->
<div class="bg-dark text-white py-12 mb-8 relative overflow-hidden">
    <!-- خلفية جمالية خفيفة -->
    <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    
    <div class="container mx-auto px-4 text-center relative z-10">
        <div class="w-20 h-20 mx-auto bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4 text-4xl border border-white/20 shadow-lg">
            {{-- ✅ تعديل: استخدام icon بدلاً من image --}}
            <i class="fa-solid {{ $category->icon ?? 'fa-layer-group' }}"></i>
        </div>
        <h1 class="text-4xl md:text-5xl font-black mb-3">{{ $category->name }}</h1>
        <p class="opacity-70 text-lg font-medium max-w-xl mx-auto">تصفح المنتجات، قارن الأسعار، وشوف مين بيبيعه بأرخص سعر في منطقتك</p>
    </div>
</div>

<div class="container mx-auto px-4 mb-16 min-h-screen">
    
    <!-- الفلترة بالأقسام الفرعية (Tabs) -->
    @if($subCategories->count() > 0)
    <div class="flex flex-wrap justify-center gap-3 mb-10">
        <a href="{{ route('category.show', $category->slug) }}" class="px-6 py-2 rounded-full font-bold shadow-sm transition {{ !request('sub') ? 'bg-primary text-white ring-2 ring-offset-2 ring-primary' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
            الكل
        </a>
        @foreach($subCategories as $sub)
            <!-- هنا يمكن تفعيل الفلترة مستقبلاً عبر إضافة رابط -->
            <button class="px-6 py-2 rounded-full font-bold bg-white border border-gray-200 text-gray-600 hover:border-primary hover:text-primary transition">
                {{ $sub->name }}
            </button>
        @endforeach
    </div>
    @endif

    <!-- شبكة المنتجات -->
    {{-- ✅ تعديل: استخدام forelse لمعالجة الحالة الفارغة --}}
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
        <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-2 transition duration-300 flex flex-col group relative">
            
            <!-- زر عائم للإضافة السريعة -->
            <a href="{{ route('product.show', $product->id) }}" class="absolute top-3 left-3 w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-primary shadow-sm opacity-0 group-hover:opacity-100 transition z-20 hover:bg-primary hover:text-white" title="أضف سعر">
                <i class="fa-solid fa-plus"></i>
            </a>

            <div class="h-56 bg-gray-50 flex items-center justify-center relative p-6">
                <!-- شعار الشركة -->
                <span class="absolute top-3 right-3 text-[10px] font-black text-gray-400 bg-white px-2 py-1 rounded shadow-sm uppercase tracking-wider">
                    {{ $product->brand->name ?? '' }}
                </span>
                
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="h-full w-full object-contain mix-blend-multiply group-hover:scale-110 transition duration-500">
                @else
                    <i class="fa-solid fa-box-open text-7xl text-gray-200 group-hover:text-primary/50 transition duration-500 group-hover:scale-110"></i>
                @endif
            </div>
            
            <div class="p-5 flex-grow flex flex-col relative z-10 bg-white">
                <h3 class="font-black text-lg text-dark mb-1 line-clamp-1 group-hover:text-primary transition">{{ $product->name }}</h3>
                <p class="text-xs font-bold text-gray-400 mb-4 bg-gray-50 inline-block px-2 py-1 rounded self-start">
                    {{ $product->brand->name ?? 'عام' }}
                </p>
                
                <div class="mt-auto pt-4 border-t border-gray-50">
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                        <span class="flex items-center gap-1"><i class="fa-solid fa-tags text-primary"></i> <b>{{ $product->entries_count }}</b> عروض</span>
                        <span class="text-xs bg-green-50 text-green-600 px-2 py-1 rounded font-bold">متوفر</span>
                    </div>
                    <a href="{{ route('product.show', $product->id) }}" class="flex items-center justify-center gap-2 w-full bg-dark text-white text-center py-3 rounded-xl font-bold hover:bg-primary transition shadow-lg shadow-gray-200">
                        <span>قارن الأسعار</span>
                        <i class="fa-solid fa-arrow-left text-xs transition group-hover:-translate-x-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
            <div class="col-span-full text-center py-20">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl text-gray-300">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3 class="font-bold text-xl text-dark">لا توجد منتجات حالياً</h3>
                <p class="text-gray-400">كن أول من يضيف منتجات في هذا القسم</p>
            </div>
        @endforelse
    </div>
    
    <!-- التصفح (Pagination) -->
    <div class="mt-12 flex justify-center dir-ltr">
        {{ $products->links() }}
    </div>
</div>
@endsection