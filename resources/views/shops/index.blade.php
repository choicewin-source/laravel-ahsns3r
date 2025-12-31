//views.shops.index.blade.php

@extends('layouts.app')

@section('content')
<div class="bg-dark py-12 text-white mb-10">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl font-black mb-4">دليل متاجر غزة</h1>
        <p class="text-gray-400">تصفح أفضل المحلات التجارية في قطاع غزة وتعرف على عروضهم</p>
    </div>
</div>

<div class="container mx-auto px-4 mb-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($shops as $shop)
        <a href="{{ route('shop.show', $shop->slug) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center hover:shadow-lg hover:-translate-y-1 transition duration-300">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 border-2 border-primary">
                @if($shop->logo)
                    <img src="{{ asset('storage/'.$shop->logo) }}" class="w-full h-full rounded-full object-cover">
                @else
                    <i class="fa-solid fa-store text-3xl text-primary"></i>
                @endif
            </div>
            <h3 class="font-black text-xl text-dark mb-1">{{ $shop->name }}</h3>
            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded mb-4">{{ $shop->city->name }}</span>
            <div class="w-full border-t border-gray-50 pt-3 flex justify-between text-sm text-gray-400">
                <span><i class="fa-solid fa-tags"></i> {{ $shop->entries_count ?? 0 }} عرض</span>
                <span class="text-primary font-bold">زيارة المتجر <i class="fa-solid fa-arrow-left"></i></span>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection