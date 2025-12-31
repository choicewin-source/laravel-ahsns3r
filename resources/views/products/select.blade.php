// views.products.select.blade.php

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="max-w-2xl mx-auto text-center">
        <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6 text-primary text-3xl">
            <i class="fa-solid fa-plus"></i>
        </div>
        <h1 class="text-3xl font-black text-dark mb-4">إضافة عرض سعر جديد</h1>
        <p class="text-gray-500 mb-10 text-lg">ساعد الناس تعرف الأسعار الحقيقية. ابحث عن المنتج الذي تريد إضافة سعره.</p>

        <!-- بحث لايف -->
        <div class="relative">
            <input type="text" id="product-search" class="w-full px-6 py-4 rounded-2xl border-2 border-gray-200 focus:border-primary focus:ring-0 outline-none text-xl text-center font-bold" placeholder="ابحث عن اسم المنتج (مثلاً: ايفون 13)">
            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                <i class="fa-solid fa-search text-xl"></i>
            </div>
        </div>

        <!-- نتائج البحث (ثابتة مؤقتاً للتجربة) -->
        <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-right">
            <div class="p-4 bg-gray-50 border-b border-gray-100 font-bold text-gray-500 text-sm">اختر المنتج من القائمة</div>
            
            @foreach(\App\Models\Product::take(5)->get() as $product)
            <a href="{{ route('entry.create', $product->id) }}" class="flex justify-between items-center p-4 hover:bg-red-50 transition border-b border-gray-50 last:border-0 group">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <span class="font-bold text-dark group-hover:text-primary">{{ $product->name }}</span>
                </div>
                <i class="fa-solid fa-angle-left text-gray-300 group-hover:text-primary"></i>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection