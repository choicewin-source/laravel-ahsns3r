//views.products.add_price.blade.php
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-black text-dark mb-2">إضافة سعر جديد</h1>
            <p class="text-gray-500">للمنتج: <span class="text-primary font-bold">{{ $product->name }}</span></p>
        </div>

        <form action="{{ route('entry.store', $product->id) }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">السعر (شيكل)</label>
                    <input type="number" name="price" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="مثلاً: 3500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">المدينة</label>
                    <select name="city_id" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary outline-none bg-white">
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">حالة المنتج</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer bg-gray-50 px-4 py-2 rounded-lg border border-gray-200 hover:border-primary">
                        <input type="radio" name="condition" value="new" checked class="text-primary focus:ring-primary">
                        <span class="font-bold text-sm">جديد (New)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer bg-gray-50 px-4 py-2 rounded-lg border border-gray-200 hover:border-primary">
                        <input type="radio" name="condition" value="used" class="text-primary focus:ring-primary">
                        <span class="font-bold text-sm">مستعمل (Used)</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">ملاحظات إضافية (اختياري)</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary outline-none" placeholder="مثلاً: المحل عامل عرض، أو الجهاز بدون كرتونة..."></textarea>
            </div>

            <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl hover:bg-red-800 transition shadow-lg">
                نشر السعر الآن
            </button>
        </form>
    </div>
</div>
@endsection