<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $settings['site_name'] ?? 'أحسن سعر') | دليلك الأول في غزة</title>
    
    <meta name="description" content="{{ $settings['site_description'] ?? 'منصة مقارنة الأسعار في قطاع غزة' }}">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Tajawal', 'system-ui', 'sans-serif'] 
                    },
                    colors: { 
                        primary: '#e11d48', // الأحمر الرئيسي
                        secondary: '#1e293b', // الكحلي
                        accent: '#f97316', // البرتقالي
                        light: '#fdfbf7', // البيج الفاتح
                        border: '#f3eee6' // لون الحدود
                    },
                    boxShadow: {
                        'soft': '0 10px 40px -10px rgba(0,0,0,0.08)',
                        'medium': '0 20px 60px -15px rgba(0,0,0,0.1)',
                        'hard': '0 25px 50px -12px rgba(0,0,0,0.25)'
                    }
                }
            }
        }
    </script>
    
    <style>
        body { 
            font-family: 'Tajawal', sans-serif;
            background-color: #fdfbf7;
        }
        
        /* Scrollbar personalizada */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #e11d48;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #c11236;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Utilities */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-light text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- الشريط الإخباري المتحرك -->
    @if(($settings['ticker_enabled'] ?? true) && ($settings['ticker_text'] ?? ''))
    <div class="bg-secondary text-white py-2 overflow-hidden relative z-50 border-b border-gray-700">
        <div class="container mx-auto px-4 flex items-center">
            <span class="bg-primary px-3 py-1 rounded font-bold ml-2 shrink-0 animate-pulse text-sm">عاجل</span>
            <div class="flex-grow overflow-hidden relative h-6">
                <div class="absolute whitespace-nowrap animate-marquee flex items-center">
                    <i class="fa-solid fa-bullhorn ml-2"></i>
                    <span class="font-bold text-sm">{{ $settings['ticker_text'] }}</span>
                </div>
            </div>
        </div>
        <style>
            @keyframes marquee {
                0% { transform: translateX(100%); }
                100% { transform: translateX(-100%); }
            }
            .animate-marquee {
                animation: marquee 30s linear infinite;
            }
        </style>
    </div>
    @endif

    <!-- القائمة العلوية -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-border sticky top-0 z-40 shadow-sm">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-20">
                
                <!-- القسم الأيمن: اللوجو -->
                <div class="flex items-center gap-4 md:gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-red-200 group-hover:scale-110 transition duration-300">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-black text-secondary leading-none tracking-tight flex items-center gap-2">
                                أحسن <span class="text-primary">سعر</span>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/00/Flag_of_Palestine.svg" alt="فلسطين" class="w-6 h-4 rounded-sm shadow-sm border border-gray-100">
                            </span>
                            <span class="text-[10px] font-bold text-gray-400">دليلك الذكي في غزة</span>
                        </div>
                    </a>

                    <!-- زر سجل متجرك (للغرباء) -->
                    @guest
                    <a href="{{ route('shops.create') }}" class="hidden md:flex items-center gap-2 bg-green-50 text-green-700 px-4 py-2 rounded-full text-xs font-bold border border-green-200 hover:bg-green-100 transition shadow-sm">
                        <i class="fa-solid fa-store"></i> 
                        <span>سجل متجرك</span>
                    </a>
                    @endguest
                </div>

                <!-- القسم الوسط: روابط التنقل (للشاشات الكبيرة) -->
                <div class="hidden md:flex gap-8 text-sm font-bold text-gray-500">
                    <a href="{{ route('home') }}" class="hover:text-primary transition flex items-center gap-2 {{ request()->routeIs('home') ? 'text-primary' : '' }}">
                        <i class="fa-solid fa-house"></i>
                        الرئيسية
                    </a>
                    
                    <!-- قائمة التصنيفات المنسدلة -->
                    <div class="relative group">
                        <button class="hover:text-primary transition flex items-center gap-2">
                            <i class="fa-solid fa-tags"></i>
                            التصنيفات
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-hard border border-gray-100 hidden group-hover:block z-50 p-4">
                            <div class="grid grid-cols-2 gap-3">
                                @foreach($categories->take(8) as $cat)
                                <a href="{{ route('category.show', $cat->slug) }}" class="flex items-center gap-2 p-2 rounded-lg hover:bg-red-50 transition text-sm font-bold text-gray-700">
                                    <i class="fa-solid {{ $cat->icon }} text-gray-400"></i>
                                    {{ $cat->name }}
                                </a>
                                @endforeach
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <a href="{{ route('product.search') }}" class="block text-center text-primary font-bold text-sm hover:bg-red-50 p-2 rounded-lg">
                                    <i class="fa-solid fa-search ml-1"></i>
                                    تصفح كل المنتجات
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('shops.index') }}" class="hover:text-primary transition flex items-center gap-2 {{ request()->routeIs('shops.*') ? 'text-primary' : '' }}">
                        <i class="fa-solid fa-store"></i>
                        دليل المتاجر
                    </a>
                    
                    @auth
                        @if(auth()->user()->isShopOwner() && auth()->user()->hasShop())
                        <a href="{{ route('shop.show', auth()->user()->shop->slug) }}" class="hover:text-primary transition flex items-center gap-2 {{ request()->routeIs('shop.show') ? 'text-primary' : '' }}">
                            <i class="fa-solid fa-shop"></i>
                            متجري
                        </a>
                        @endif
                    @endauth
                </div>

                <!-- القسم الأيسر: أزرار المستخدم -->
                <div class="flex items-center gap-3">
                    <!-- زر إضافة سعر -->
                    <a href="{{ route('product.create') }}" class="bg-secondary text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition shadow-lg shadow-gray-200 flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> 
                        <span class="hidden md:inline">أضف سعر</span>
                    </a>

                    @auth
                        <!-- قائمة المستخدم -->
                        <div class="relative group">
                            <button class="flex items-center gap-2">
                                <img src="{{ auth()->user()->avatar_url }}" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                                <i class="fa-solid fa-chevron-down text-gray-400 text-xs hidden md:block"></i>
                            </button>
                            <div class="absolute left-0 mt-2 w-56 bg-white rounded-2xl shadow-hard border border-gray-100 hidden group-hover:block p-2 z-50">
                                <div class="p-3 border-b border-gray-100">
                                    <p class="font-bold text-gray-900">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                                </div>
                                
                                @if(auth()->user()->isShopOwner() && auth()->user()->hasShop())
                                    <a href="{{ route('shop.show', auth()->user()->shop->slug) }}" class="block px-4 py-3 text-sm text-primary font-bold hover:bg-red-50 rounded-xl mb-1">
                                        <i class="fa-solid fa-shop me-2"></i> متجري
                                    </a>
                                @endif
                                
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded-xl">
                                    <i class="fa-solid fa-user-gear me-2"></i> الإعدادات
                                </a>
                                
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ url('/admin') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded-xl">
                                        <i class="fa-solid fa-gauge-high me-2"></i> لوحة التحكم
                                    </a>
                                @endif
                                
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-right px-4 py-3 text-sm text-red-600 hover:bg-red-50 rounded-xl font-bold mt-1">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> تسجيل خروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- زر الدخول للمستخدمين الزائرين -->
                        <a href="{{ route('login') }}" class="text-secondary font-bold text-sm hover:text-primary px-3 hidden md:block">دخول</a>
                        <a href="{{ route('register') }}" class="text-primary font-bold text-sm hover:text-red-700 px-3 hidden md:block">تسجيل</a>
                    @endauth
                    
                    <!-- زر القائمة للموبايل -->
                    <button id="mobileMenuButton" class="md:hidden text-gray-600 hover:text-primary">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- القائمة المتنقلة للموبايل -->
    <div id="mobileMenu" class="fixed inset-0 bg-black/50 z-50 hidden md:hidden">
        <div class="absolute right-0 top-0 h-full w-80 bg-white shadow-hard animate-fadeIn">
            <div class="p-6">
                <!-- رأس القائمة -->
                <div class="flex justify-between items-center mb-8">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <span class="text-xl font-black">القائمة</span>
                    </div>
                    <button id="closeMobileMenu" class="text-gray-400 hover:text-red-600">
                        <i class="fa-solid fa-xmark text-2xl"></i>
                    </button>
                </div>
                
                <!-- روابط القائمة -->
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 font-bold text-gray-700">
                        <i class="fa-solid fa-house text-primary"></i>
                        الرئيسية
                    </a>
                    
                    <!-- التصنيفات في الموبايل -->
                    <div class="border-t border-gray-100 pt-4">
                        <h4 class="font-bold text-gray-500 mb-3 px-3">التصنيفات</h4>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($categories->take(6) as $cat)
                            <a href="{{ route('category.show', $cat->slug) }}" class="flex flex-col items-center p-3 rounded-lg hover:bg-red-50">
                                <i class="fa-solid {{ $cat->icon }} text-primary text-lg mb-1"></i>
                                <span class="text-xs font-bold">{{ $cat->name }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    
                    <a href="{{ route('shops.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 font-bold text-gray-700">
                        <i class="fa-solid fa-store text-primary"></i>
                        دليل المتاجر
                    </a>
                    
                    <a href="{{ route('product.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 font-bold text-gray-700">
                        <i class="fa-solid fa-plus text-primary"></i>
                        أضف سعر جديد
                    </a>
                    
                    @guest
                    <a href="{{ route('shops.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 font-bold text-gray-700">
                        <i class="fa-solid fa-store text-green-600"></i>
                        سجل متجرك
                    </a>
                    @endguest
                    
                    @auth
                        @if(auth()->user()->isShopOwner() && auth()->user()->hasShop())
                        <a href="{{ route('shop.show', auth()->user()->shop->slug) }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 font-bold text-gray-700">
                            <i class="fa-solid fa-shop text-primary"></i>
                            متجري
                        </a>
                        @endif
                        
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 font-bold text-gray-700">
                            <i class="fa-solid fa-user-gear text-primary"></i>
                            الإعدادات
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100 pt-4">
                            @csrf
                            <button type="submit" class="w-full text-right flex items-center gap-3 p-3 rounded-xl hover:bg-red-50 font-bold text-red-600">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                تسجيل خروج
                            </button>
                        </form>
                    @else
                        <div class="border-t border-gray-100 pt-4 space-y-2">
                            <a href="{{ route('login') }}" class="block text-center bg-secondary text-white font-bold py-3 rounded-lg hover:bg-gray-800">
                                تسجيل الدخول
                            </a>
                            <a href="{{ route('register') }}" class="block text-center border-2 border-primary text-primary font-bold py-3 rounded-lg hover:bg-red-50">
                                إنشاء حساب
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- المحتوى الرئيسي -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="container mx-auto px-4 mt-6">
                <div class="bg-green-50 border-r-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm flex items-center gap-3 animate-fadeIn">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <div>
                        <p class="font-bold">تمت العملية بنجاح!</p>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="container mx-auto px-4 mt-6">
                <div class="bg-red-50 border-r-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm flex items-center gap-3 animate-fadeIn">
                    <i class="fa-solid fa-circle-exclamation text-xl"></i>
                    <div>
                        <p class="font-bold">حدث خطأ!</p>
                        <p class="text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif
        
        @if($errors->any())
            <div class="container mx-auto px-4 mt-6">
                <div class="bg-red-50 border-r-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm animate-fadeIn">
                    <p class="font-bold mb-2">يوجد أخطاء في المدخلات:</p>
                    <ul class="list-disc pr-4 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- الفوتر -->
    <footer class="bg-white border-t border-gray-200 mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- معلومات الموقع -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <span class="text-xl font-black text-secondary">أحسن <span class="text-primary">سعر</span></span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">
                        منصة مقارنة الأسعار الأولى في قطاع غزة. نساعدك تجد أفضل الأسعار وتوفر فلوسك.
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition">
                            <i class="fa-brands fa-telegram"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <!-- روابط سريعة -->
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 text-lg">روابط سريعة</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-primary transition text-sm">الرئيسية</a></li>
                        <li><a href="{{ route('product.create') }}" class="text-gray-600 hover:text-primary transition text-sm">أضف سعر جديد</a></li>
                        <li><a href="{{ route('shops.index') }}" class="text-gray-600 hover:text-primary transition text-sm">دليل المتاجر</a></li>
                        <li><a href="{{ route('shops.create') }}" class="text-gray-600 hover:text-primary transition text-sm">سجل متجرك</a></li>
                    </ul>
                </div>
                
                <!-- التصنيفات -->
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 text-lg">التصنيفات</h4>
                    <ul class="space-y-2">
                        @foreach($categories->take(5) as $cat)
                        <li><a href="{{ route('category.show', $cat->slug) }}" class="text-gray-600 hover:text-primary transition text-sm">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- معلومات الاتصال -->
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 text-lg">تواصل معنا</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <i class="fa-solid fa-phone text-primary"></i>
                            <span>{{ $settings['contact_phone'] ?? '0590000000' }}</span>
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <i class="fa-solid fa-envelope text-primary"></i>
                            <span>{{ $settings['contact_email'] ?? 'info@ahsensar.com' }}</span>
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <i class="fa-brands fa-telegram text-primary"></i>
                            <span>{{ $settings['telegram_username'] ?? '@shady2013' }}</span>
                        </li>
                        <li class="flex items-center gap-2 text-gray-600 text-sm">
                            <i class="fa-solid fa-location-dot text-primary"></i>
                            <span>قطاع غزة، فلسطين</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- حقوق النشر -->
            <div class="border-t border-gray-200 mt-8 pt-6 text-center">
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'أحسن سعر' }}. جميع الحقوق محفوظة.
                    <span class="block mt-1 text-xs text-gray-400">صنع بحب ❤️ في غزة</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // القائمة المتنقلة
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.remove('hidden');
        });
        
        document.getElementById('closeMobileMenu').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.add('hidden');
        });
        
        // إغلاق القائمة بالنقر خارجها
        document.getElementById('mobileMenu').addEventListener('click', function(e) {
            if (e.target.id === 'mobileMenu') {
                this.classList.add('hidden');
            }
        });
        
        // إغلاق رسائل التنبيه تلقائياً
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('[class*="bg-"]');
                alerts.forEach(alert => {
                    if (alert.classList.contains('animate-fadeIn')) {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                    }
                });
            }, 5000);
        });
        
        // تنبيه عند مغادرة الصفحة مع نموذج غير محفوظ
        window.addEventListener('beforeunload', function (e) {
            const forms = document.querySelectorAll('form[data-unsaved]');
            let hasUnsavedChanges = false;
            
            forms.forEach(form => {
                if (form.dataset.unsaved === 'true') {
                    hasUnsavedChanges = true;
                }
            });
            
            if (hasUnsavedChanges) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        
        // تتبع التغيرات في النماذج
        document.querySelectorAll('form').forEach(form => {
            let initialData = new FormData(form);
            
            form.addEventListener('change', function() {
                let currentData = new FormData(form);
                let changed = false;
                
                for (let [key, value] of initialData.entries()) {
                    if (currentData.get(key) !== value) {
                        changed = true;
                        break;
                    }
                }
                
                form.dataset.unsaved = changed;
            });
            
            form.addEventListener('submit', function() {
                form.dataset.unsaved = 'false';
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>