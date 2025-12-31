<x-guest-layout>
    <!-- عنوان الصفحة -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-black text-dark">تسجيل الدخول</h2>
        <p class="text-sm text-gray-500 mt-2">أهلاً بك مجدداً! يرجى إدخال بياناتك للمتابعة</p>
    </div>

    <!-- عرض حالة الجلسة (نجاح/فشل) -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- 1. البريد الإلكتروني -->
        <div>
            <label class="block font-bold text-sm text-gray-700 mb-2" for="email">البريد الإلكتروني</label>
            <div class="relative">
                <input id="email" class="block w-full pl-4 pr-10 py-3 rounded-xl border-gray-300 focus:border-primary focus:ring-primary shadow-sm transition" 
                       type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                       placeholder="name@example.com" />
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-envelope"></i>
                </div>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- 2. كلمة المرور -->
        <div>
            <label class="block font-bold text-sm text-gray-700 mb-2" for="password">كلمة المرور</label>
            <div class="relative">
                <input id="password" class="block w-full pl-4 pr-10 py-3 rounded-xl border-gray-300 focus:border-primary focus:ring-primary shadow-sm transition" 
                       type="password" name="password" required autocomplete="current-password" 
                       placeholder="••••••••" />
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- 3. تذكرني + نسيت كلمة المرور -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary cursor-pointer" name="remember">
                <span class="ms-2 text-sm text-gray-600 font-bold group-hover:text-primary transition">تذكرني</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-500 hover:text-primary font-bold transition underline decoration-gray-300 hover:decoration-primary" href="{{ route('password.request') }}">
                    نسيت كلمة المرور؟
                </a>
            @endif
        </div>

        <!-- 4. زر الدخول -->
        <button type="submit" class="w-full bg-dark text-white font-black py-3.5 rounded-xl hover:bg-primary transition shadow-lg hover:shadow-xl active:scale-95 transform duration-200 text-lg flex justify-center items-center gap-2">
            <span>دخول</span>
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </button>
    </form>

    <!-- 5. روابط التسجيل (مهمة جداً) -->
    <div class="mt-8 space-y-4">
        
        <!-- فاصل -->
        <div class="relative flex py-2 items-center">
            <div class="flex-grow border-t border-gray-200"></div>
            <span class="flex-shrink-0 mx-4 text-gray-400 text-xs font-bold">ليس لديك حساب؟</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <!-- زر تسجيل المتجر (مميز) -->
        <a href="{{ route('shops.create') }}" class="flex items-center justify-center gap-3 w-full py-3 bg-green-50 text-green-700 border border-green-200 rounded-xl font-bold hover:bg-green-100 transition group">
            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm text-green-600 group-hover:scale-110 transition">
                <i class="fa-solid fa-store"></i>
            </div>
            <span>سجل متجرك وابدأ البيع</span>
        </a>

        <!-- زر تسجيل مستخدم عادي -->
        <div class="text-center">
            <a href="{{ route('register') }}" class="text-sm text-gray-500 font-bold hover:text-primary transition">
                أو سجل حساب مستخدم عادي
            </a>
        </div>
    </div>
</x-guest-layout>