<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 sticky top-0 z-50 font-sans" dir="rtl">
    
    <!-- 1. الشريط العلوي (Top Bar) - لملء الفراغ وإضافة الخيارات الثانوية -->
    <div class="bg-gray-50 border-b border-gray-100 py-2 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center text-xs font-medium text-gray-500">
            
            <!-- يمين: الموقع والدعم -->
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1 text-gray-700 font-bold">
                    🇵🇸 غزة، فلسطين
                </span>
                <span class="text-gray-300">|</span>
                <a href="#" class="hover:text-[#e11d48] transition flex items-center gap-1">
                    <i class="fa-solid fa-envelope"></i>
                    تواصل معنا
                </a>
            </div>

            <!-- يسار: التاريخ والسوشيال -->
            <div class="flex items-center gap-3">
                <span class="font-bold">{{ date('Y-m-d') }}</span>
                <span class="text-gray-300">|</span>
                <div class="flex gap-3 opacity-70">
                    <a href="#" class="hover:text-blue-600"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="hover:text-pink-600"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="hover:text-blue-400"><i class="fa-brands fa-telegram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. الشريط الرئيسي (Main Navigation) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            
            <!-- الجزء الأيمن: اللوجو والروابط -->
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="group flex items-center gap-2 text-decoration-none">
                        <!-- أيقونة اللوجو -->
                        <div class="w-10 h-10 bg-[#e11d48] text-white rounded-xl flex items-center justify-center text-lg shadow-sm group-hover:rotate-12 transition transform">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <div class="flex flex-col">
                            <h1 class="text-2xl font-black text-slate-900 leading-none m-0">
                                أحسن <span class="text-[#e11d48]">سعر</span>
                            </h1>
                            <span class="text-[10px] font-bold text-gray-400">دليلك الذكي في غزة</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Links (الروابط) -->
                <div class="hidden space-x-8 space-x-reverse md:flex h-full items-center font-bold text-sm text-gray-600">
                    <a href="{{ route('home') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('home') ? 'border-[#e11d48] text-[#e11d48]' : 'border-transparent hover:text-[#e11d48]' }} transition h-full">
                        الرئيسية
                    </a>
                    
                    <a href="{{ route('shops.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('shops.*') ? 'border-[#e11d48] text-[#e11d48]' : 'border-transparent hover:text-[#e11d48]' }} transition h-full">
                        دليل المتاجر
                    </a>
                </div>
            </div>

            <!-- الجزء الأيسر: الأزرار وحساب المستخدم -->
            <div class="hidden md:flex items-center gap-4">
                
                <!-- زر سجل متجرك (أخضر فاتح - للمحلات) -->
                <a href="{{ route('shops.create') }}" class="flex items-center gap-2 bg-[#ecfdf5] text-[#047857] border border-[#d1fae5] px-4 py-2 rounded-full font-bold text-xs hover:bg-[#d1fae5] transition">
                    <i class="fa-solid fa-store"></i>
                    <span>سجل متجرك</span>
                </a>

                <!-- زر إضافة سعر (كحلي غامق - للمستخدمين) -->
                <a href="{{ route('product.create') }}" class="bg-[#1e293b] hover:bg-slate-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-slate-200 transition flex items-center gap-2">
                    <span>أضف سعر</span>
                    <i class="fa-solid fa-plus"></i>
                </a>

                @auth
                    <!-- Dropdown للمسجلين -->
                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-gray-200 text-sm leading-4 font-bold rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <i class="fa-solid fa-angle-down text-xs"></i>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                الملف الشخصي
                            </x-dropdown-link>
                            
                            @if(auth()->user()->role === 'admin')
                                <x-dropdown-link href="/admin">
                                    لوحة التحكم
                                </x-dropdown-link>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    تسجيل خروج
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <!-- زر الدخول -->
                    <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-[#e11d48] px-3 py-2 transition">
                        دخول
                    </a>
                @endauth
            </div>

            <!-- Hamburger (زر الموبايل) -->
            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu (قائمة الجوال) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-white border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                الرئيسية
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('shops.index')" :active="request()->routeIs('shops.*')">
                دليل المتاجر
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('product.create')" :active="request()->routeIs('product.create')">
                أضف سعر جديد
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('shops.create')" :active="request()->routeIs('shops.create')">
                سجل متجرك
            </x-responsive-nav-link>
        </div>

        <!-- إعدادات المستخدم في الموبايل -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">الملف الشخصي</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            تسجيل خروج
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="p-4 flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="block text-center text-white bg-[#1e293b] py-3 rounded-xl font-bold">تسجيل الدخول</a>
                </div>
            @endauth
        </div>
    </div>
</nav>