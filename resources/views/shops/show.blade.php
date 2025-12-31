//views.shops.show.blade.php

@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    
    <!-- هيدر المتجر -->
    <div class="bg-white border-b border-gray-200 shadow-sm relative overflow-hidden">
        <div class="absolute inset-0 bg-dark/5 pattern-grid-lg opacity-10"></div>
        
        <div class="container mx-auto px-4 py-10 relative z-10">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <!-- اللوجو -->
                <div class="w-32 h-32 rounded-full border-4 border-white shadow-xl bg-white flex items-center justify-center overflow-hidden shrink-0">
                    @if($shop->logo)
                        <img src="{{ $shop->logo_url }}" class="w-full h-full object-cover">
                    @else
                        <i class="fa-solid fa-store text-4xl text-gray-300"></i>
                    @endif
                </div>
                
                <!-- تفاصيل المتجر -->
                <div class="flex-grow text-center md:text-right">
                    <h1 class="text-3xl md:text-4xl font-black text-dark flex items-center justify-center md:justify-start gap-2 mb-2">
                        {{ $shop->name }}
                        @if($shop->is_verified)
                            <i class="fa-solid fa-circle-check text-blue-500 text-xl" title="موثوق"></i>
                        @endif
                        @if(!$shop->is_approved)
                            <span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded-full border border-red-200">بانتظار الموافقة</span>
                        @endif
                    </h1>
                    
                    <div class="flex flex-wrap justify-center md:justify-start gap-4 text-sm font-bold text-gray-500 mb-4">
                        <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot text-primary"></i> {{ $shop->city->name }} - {{ $shop->address }}</span>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-phone text-primary"></i> {{ $shop->phone }}</span>
                    </div>

                    <!-- إحصائيات سريعة -->
                    <div class="inline-flex bg-gray-100 rounded-lg p-1">
                        <div class="px-4 py-1 border-l border-gray-300">
                            <span class="block font-black text-dark text-lg">{{ $entries->total() }}</span>
                            <span class="text-[10px] text-gray-500">منتج</span>
                        </div>
                        <div class="px-4 py-1">
                            <span class="block font-black text-dark text-lg">{{ $shop->created_at->format('Y') }}</span>
                            <span class="text-[10px] text-gray-500">سنة التأسيس</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- محتوى المتجر (العروض) -->
    <div class="container mx-auto px-4 mt-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-black text-dark border-r-4 border-primary pr-4">قائمة العروض</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($entries as $entry)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition group relative">
                
                <!-- رقم العرض (مهم جداً) -->
                <div class="absolute top-2 left-2 bg-gray-900/80 backdrop-blur text-white text-[10px] font-mono px-2 py-1 rounded-md z-10">
                    #{{ $entry->id }}
                </div>

                <div class="flex p-4 gap-4">
                    <!-- صورة المنتج -->
                    <div class="w-24 h-24 bg-gray-50 rounded-xl flex items-center justify-center shrink-0 border border-gray-100 p-2">
                        @if($entry->image)
                            <img src="{{ asset('storage/'.$entry->image) }}" class="w-full h-full object-contain mix-blend-multiply">
                        @else
                            <i class="fa-solid fa-box text-2xl text-gray-300"></i>
                        @endif
                    </div>
                    
                    <!-- التفاصيل -->
                    <div class="flex-grow flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $entry->condition == 'new' ? 'bg-green-50 text-green-600' : 'bg-orange-50 text-orange-600' }}">
                                    {{ $entry->condition == 'new' ? 'جديد ✨' : 'مستعمل ♻️' }}
                                </span>
                            </div>
                            
                            <h4 class="font-bold text-dark text-sm mb-1 line-clamp-2 leading-tight">
                                <a href="{{ route('product.show', $entry->product->id) }}" class="hover:text-primary transition">
                                    {{ $entry->product->name }}
                                </a>
                            </h4>
                        </div>
                        
                        <div class="flex justify-between items-end mt-2 pt-2 border-t border-gray-50">
                            <div class="text-xl font-black text-dark">{{ number_format($entry->price) }} <span class="text-xs font-normal text-gray-400">₪</span></div>
                            <div class="text-[10px] text-gray-400">{{ $entry->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-16 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400 text-3xl">
                    <i class="fa-solid fa-store-slash"></i>
                </div>
                <h3 class="font-bold text-gray-600">المتجر فارغ حالياً</h3>
                <p class="text-sm text-gray-400">لم يتم إضافة أي عروض بعد.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $entries->links() }}
        </div>
    </div>
</div>
@endsection