@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="mx-auto h-16 w-16 bg-primary text-white rounded-full flex items-center justify-center text-3xl mb-4">
            <i class="fa-solid fa-store"></i>
        </div>
        <h2 class="text-3xl font-black text-dark">سجّل متجرك الآن</h2>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-gray-100">
            
            <!-- عرض الأخطاء العامة إن وجدت -->
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border-r-4 border-red-500 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fa-solid fa-circle-xmark text-red-500"></i>
                        </div>
                        <div class="mr-3">
                            <h3 class="text-sm font-bold text-red-800">يوجد أخطاء في البيانات:</h3>
                            <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('shops.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- بيانات صاحب الحساب -->
                <div>
                    <h3 class="text-sm font-bold text-gray-400 mb-3 border-b pb-1">بيانات الدخول</h3>
                    
                    <div class="space-y-4">
                        <!-- الاسم -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">اسم صاحب المحل</label>
                            <input type="text" name="owner_name" value="{{ old('owner_name') }}" required 
                                class="mt-1 block w-full rounded-md shadow-sm py-2 px-3 border {{ $errors->has('owner_name') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-primary' }}">
                            @error('owner_name') <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- الجوال -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">رقم الجوال</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required 
                                class="mt-1 block w-full rounded-md shadow-sm py-2 px-3 border {{ $errors->has('phone') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-primary' }}">
                            @error('phone') <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- الإيميل -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ old('email') }}" required 
                                class="mt-1 block w-full rounded-md shadow-sm py-2 px-3 border {{ $errors->has('email') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-primary' }}">
                            @error('email') <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- كلمة المرور -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">كلمة المرور</label>
                            <input type="password" name="password" required 
                                class="mt-1 block w-full rounded-md shadow-sm py-2 px-3 border {{ $errors->has('password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-primary' }}">
                            @error('password') <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- تأكيد كلمة المرور -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" required 
                                class="mt-1 block w-full rounded-md shadow-sm py-2 px-3 border border-gray-300 focus:ring-primary">
                        </div>
                    </div>
                </div>

                <!-- بيانات المحل -->
                <div class="pt-4">
                    <h3 class="text-sm font-bold text-gray-400 mb-3 border-b pb-1">بيانات المتجر</h3>
                    
                    <div class="space-y-4">
                        <!-- اسم المحل -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">اسم المحل / المعرض</label>
                            <input type="text" name="shop_name" value="{{ old('shop_name') }}" required 
                                class="mt-1 block w-full rounded-md shadow-sm py-2 px-3 border {{ $errors->has('shop_name') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-primary' }}" placeholder="مثلاً: جوالات العمدة">
                            @error('shop_name') <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- المدينة -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">المدينة</label>
                            <select name="city_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-2 px-3 border">
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- العنوان -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">العنوان بالتفصيل</label>
                            <input type="text" name="address" value="{{ old('address') }}" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-2 px-3 border">
                        </div>

                        <!-- الشعار -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">شعار المحل (اختياري)</label>
                            <input type="file" name="logo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                            @error('logo') <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition">
                        تسجيل المتجر
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection