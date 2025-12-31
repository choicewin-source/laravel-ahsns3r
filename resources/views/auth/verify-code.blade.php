@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="mx-auto h-16 w-16 bg-primary text-white rounded-full flex items-center justify-center text-3xl mb-4">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h2 class="text-3xl font-black text-dark">تفعيل الحساب</h2>
        <p class="mt-2 text-sm text-gray-600">
            تم إرسال رمز تحقق إلى بريدك الإلكتروني: <br>
            <span class="font-bold text-dark">{{ Auth::user()->email }}</span>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-gray-100">
            <form method="POST" action="{{ route('shop.verify.submit') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 text-center mb-2">أدخل رمز التحقق (5 أرقام)</label>
                    <input type="text" name="code" required class="block w-full text-center text-3xl tracking-widest font-black rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 border" placeholder="xxxxx">
                    @error('code')
                        <span class="text-red-500 text-xs font-bold block mt-2 text-center">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-primary hover:bg-red-700 focus:outline-none transition">
                    تأكيد وتفعيل
                </button>
            </form>
        </div>
    </div>
</div>
@endsection