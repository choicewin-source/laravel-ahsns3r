@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#FFF9F3] font-sans" dir="rtl">
    
    <!-- استدعاء الخط والأنيميشن -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
        body { font-family: 'Tajawal', sans-serif; }

        /* Animation Styles */
        @keyframes float-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes float-medium { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        @keyframes float-fast { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes bounce-slow { 0%, 100% { transform: translate(-50%, 0); } 50% { transform: translate(-50%, -5px); } }
        
        .animate-float-slow { animation: float-slow 4s ease-in-out infinite; }
        .animate-float-medium { animation: float-medium 3s ease-in-out infinite; }
        .animate-float-fast { animation: float-fast 5s ease-in-out infinite; }
        .animate-bounce-slow { animation: bounce-slow 3s ease-in-out infinite; }
    </style>

    <!-- 1. شريط البحث والفلترة السريع (تحت الناف بار) -->
    <div class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm py-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                
                <!-- مربع البحث -->
                <div class="flex-1 w-full">
                    <form action="{{ route('home') }}" method="GET" class="relative flex group shadow-sm rounded-lg overflow-hidden border border-gray-300 focus-within:ring-2 focus-within:ring-red-500 transition-all bg-white">
                        <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-red-600 cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                        <input type="text" name="q" class="block w-full p-2.5 pr-10 text-sm text-gray-900 border-none bg-transparent focus:ring-0 font-bold" placeholder="بدك ايفون 13؟ ثلاجة؟ خيمة؟">
                        
                        <div class="w-px bg-gray-300 my-2"></div>
                        
                        <select name="city" class="bg-gray-50 border-none text-gray-700 text-sm font-bold focus:ring-0 p-2.5 cursor-pointer hover:bg-gray-100 w-32">
                            <option value="">📍 كل غزة</option>
                            <option value="غزة">غزة</option>
                            <option value="خانيونس">خانيونس</option>
                            <option value="رفح">رفح</option>
                            <option value="الشمال">الشمال</option>
                            <option value="الوسطى">الوسطى</option>
                        </select>
                    </form>
                </div>

                <!-- شريط تصنيفات سريع -->
                <div class="hidden md:flex gap-3 overflow-x-auto no-scrollbar">
                    @foreach($categories->take(5) as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" class="text-xs font-bold text-gray-600 bg-gray-50 px-3 py-1.5 rounded-full hover:bg-red-50 hover:text-red-600 transition border border-gray-100 text-decoration-none">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Hero Section (التصميم البيج الجديد) -->
    <div class="relative bg-[#FFF9F3] overflow-hidden min-h-[550px] flex items-center justify-center py-20 border-b border-[#F5EBE0]">
        
        <!-- الخلفية الجمالية (Blob) -->
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-[#F5EBE0] rounded-full opacity-60 blur-[80px] -z-0"></div>

        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-black text-gray-800 mb-4 leading-tight">
                منصة <span class="text-red-600 inline-block transform hover:scale-105 transition duration-300">أحسن سعر</span>
            </h1>
            <h2 class="text-2xl md:text-4xl font-extrabold text-gray-700 mb-6">
                الأسعار الأفضل في <span class="underline decoration-green-600 decoration-4 underline-offset-4">غزة</span>
            </h2>
            <p class="text-gray-500 text-lg font-medium max-w-lg mx-auto bg-white/50 backdrop-blur-sm py-2 px-6 rounded-full border border-white/60">
                اختار، قارن، واشتري صح .. وفر فلوسك وجهدك
            </p>
        </div>

        <!-- === العناصر العائمة === -->
        <!-- 1. أقصى اليمين (عقارات) -->
        <div class="hidden md:block absolute top-[20%] right-[5%] animate-float-slow hover:z-20">
            <a href="{{ route('category.show', 'real-estate') }}" class="w-24 h-24 bg-white rounded-2xl border-2 border-gray-100 shadow-xl flex flex-col items-center justify-center transform rotate-6 hover:rotate-0 transition duration-300 text-decoration-none group">
                <span class="text-4xl group-hover:scale-110 transition">🏠</span>
                <span class="text-[10px] font-bold text-gray-500 mt-1">عقارات</span>
            </a>
        </div>

        <!-- 2. يمين وسط (جوالات) -->
        <div class="absolute top-[15%] right-[15%] md:right-[20%] animate-float-medium hover:z-20">
            <a href="{{ route('category.show', 'mobiles') }}" class="w-20 h-32 bg-gray-800 rounded-2xl border-4 border-gray-700 shadow-2xl flex items-center justify-center relative transform -rotate-6 hover:rotate-0 transition duration-300 text-decoration-none group">
                <span class="text-4xl group-hover:scale-110 transition">📱</span>
                <div class="absolute bottom-2 w-1 h-1 bg-white rounded-full"></div>
            </a>
        </div>

        <!-- 3. يمين تحت (طاقة شمسية) -->
        <div class="absolute bottom-[20%] right-[10%] md:right-[25%] animate-float-fast hover:z-20">
            <a href="{{ route('category.show', 'electric-solar') }}" class="w-28 h-20 bg-blue-600 rounded-lg border-2 border-blue-400 shadow-xl flex items-center justify-center transform rotate-12 hover:rotate-0 transition duration-300 text-decoration-none group">
                <span class="text-4xl group-hover:scale-110 transition">☀️</span>
            </a>
        </div>

        <!-- 4. منتصف تحت (سيارة) -->
        <div class="absolute bottom-[10%] left-1/2 transform -translate-x-1/2 animate-bounce-slow hover:z-20">
            <a href="{{ route('category.show', 'vehicles') }}" class="w-36 h-20 bg-red-50 rounded-2xl border border-red-100 flex flex-col items-center justify-center shadow-lg text-decoration-none group">
                <span class="text-5xl drop-shadow-md group-hover:scale-110 transition">🚗</span>
            </a>
        </div>

        <!-- 5. يسار تحت (كهربائية) -->
        <div class="absolute bottom-[20%] left-[10%] md:left-[25%] animate-float-slow hover:z-20">
            <a href="{{ route('category.show', 'electric-solar') }}" class="w-20 h-32 bg-gray-100 rounded-lg border border-gray-300 shadow-xl flex flex-col items-center justify-center relative transform -rotate-6 hover:rotate-0 transition duration-300 text-decoration-none group">
                <div class="w-full h-[40%] border-b border-gray-300"></div>
                <div class="absolute top-10 right-2 w-1 h-6 bg-gray-300 rounded"></div>
                <div class="absolute bottom-10 right-2 w-1 h-6 bg-gray-300 rounded"></div>
                <span class="text-3xl absolute z-10 group-hover:scale-110 transition">❄️</span>
            </a>
        </div>

        <!-- 6. يسار وسط (خيام) -->
        <div class="absolute top-[15%] left-[15%] md:left-[20%] animate-float-medium hover:z-20">
            <a href="{{ route('category.show', 'furniture-tents') }}" class="w-28 h-24 bg-orange-50 rounded-xl border-b-4 border-orange-200 shadow-xl flex items-center justify-center transform rotate-6 hover:rotate-0 transition duration-300 text-decoration-none group">
                <span class="text-5xl group-hover:scale-110 transition">⛺</span>
            </a>
        </div>

        <!-- 7. أقصى اليسار (أثاث) -->
        <div class="hidden md:block absolute top-[20%] left-[5%] animate-float-fast hover:z-20">
            <a href="{{ route('category.show', 'furniture-tents') }}" class="w-24 h-24 bg-white rounded-2xl border-2 border-gray-100 shadow-xl flex flex-col items-center justify-center transform -rotate-12 hover:rotate-0 transition duration-300 text-decoration-none group">
                <span class="text-4xl group-hover:scale-110 transition">🛋️</span>
                <span class="text-[10px] font-bold text-gray-500 mt-1">أثاث</span>
            </a>
        </div>
    </div>

    <!-- 3. قسم التصنيفات (Grid) -->
    <div class="bg-white py-12">
        <div class="text-center mb-10">
            <h3 class="text-2xl font-black text-gray-800 inline-block relative z-10">
                تصفح الأقسام
                <div class="absolute w-full h-3 bg-red-100 bottom-1 -z-10 rounded-full"></div>
            </h3>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-8 md:gap-14">
                @foreach($categories as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}" class="flex flex-col items-center group cursor-pointer w-20 md:w-auto text-decoration-none">
                        <div class="w-20 h-20 md:w-24 md:h-24 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center mb-3 shadow-sm group-hover:bg-red-50 group-hover:border-red-200 group-hover:scale-110 transition-all duration-300">
                            <i class="fa-solid {{ $cat->icon }} text-3xl md:text-4xl text-gray-400 group-hover:text-red-600 transition-colors"></i>
                        </div>
                        <span class="text-sm font-bold text-gray-700 group-hover:text-red-600 transition-colors">
                            {{ $cat->name }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 4. أفضل العروض (المنتجات) - التصميم النهائي -->
    <div class="bg-[#F9FAFB] py-16 border-t border-gray-200 rounded-t-[40px] shadow-inner -mt-8 relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-4">
                <h2 class="text-2xl font-black text-gray-800 flex items-center gap-3">
                    <span class="w-3 h-8 bg-red-600 rounded-full"></span>
                    أحدث الأسعار المضافة
                </h2>
                <a href="{{ route('category.show', 'mobiles') }}" class="text-red-600 font-bold hover:underline text-sm">عرض الكل</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($latestEntries as $entry)
                    <a href="{{ route('product.show', $entry->product->id) }}" class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-xl hover:-translate-y-1 hover:border-red-100 transition-all duration-300 flex flex-col h-full group text-decoration-none">
                        
                        <!-- الصورة (Placeholder متفاعل أو صورة حقيقية) -->
                        <div class="h-44 bg-gray-50 rounded-xl flex items-center justify-center mb-4 group-hover:scale-105 transition-transform duration-500 relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-tr from-white/0 to-white/40 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                             @if($entry->image)
                                <img src="{{ asset('storage/'.$entry->image) }}" class="h-full object-contain mix-blend-multiply">
                             @else
                                <i class="fa-solid fa-box-open text-6xl text-gray-200"></i>
                             @endif
                        </div>

                        <!-- التفاصيل -->
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-900 text-lg mb-2 line-clamp-2 group-hover:text-red-600 transition-colors">
                                {{ $entry->product->name }}
                            </h3>
                            <div class="flex items-center gap-2 text-xs text-gray-500 mb-3 bg-gray-50 w-fit px-2 py-1 rounded">
                                <i class="fa-solid fa-location-dot text-gray-400"></i>
                                {{ $entry->city->name }} | {{ $entry->shop ? $entry->shop->name : ($entry->manual_shop_name ?? 'فاعل خير') }}
                            </div>
                        </div>

                        <!-- السعر والزر -->
                        <div class="mt-4 flex justify-between items-end border-t border-gray-50 pt-3">
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold">السعر</p>
                                <span class="text-2xl font-black text-red-600 leading-none">
                                    {{ number_format($entry->price) }} <span class="text-sm font-bold text-gray-400">₪</span>
                                </span>
                            </div>
                            
                            @if($entry->shop_id)
                                <span class="bg-gray-900 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm">محل تجاري</span>
                            @else
                                <span class="bg-green-600 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm">تجربة مواطن</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 grayscale opacity-50">🔍</div>
                        <h3 class="text-lg font-bold text-gray-600">عفواً، لا توجد نتائج</h3>
                        <p class="text-gray-400 text-sm mt-1">حاول البحث عن شيء آخر أو كن أول من يضيف سعراً!</p>
                        <a href="{{ route('product.create') }}" class="inline-block mt-4 text-red-600 font-bold hover:underline">إضافة سعر جديد +</a>
                    </div>
                @endforelse
            </div>
            
            <!-- (Pagination Placeholder) -->
             <div class="mt-10 flex justify-center">
                <a href="{{ route('category.show', 'mobiles') }}" class="px-6 py-2 bg-white border border-gray-200 rounded-full font-bold text-gray-600 hover:bg-gray-50 hover:text-red-600 transition">تصفح المزيد من العروض</a>
            </div>
        </div>
    </div>
</div>

@endsection