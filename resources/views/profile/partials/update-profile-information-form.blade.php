// views.profile.partialsupdate-profile-information-form.blade.php
<section>
    <header>
        <h2 class="text-lg font-bold text-dark flex items-center gap-2">
            <i class="fa-solid fa-user-pen text-primary"></i>
            معلومات الحساب
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            تحديث اسم الحساب وعنوان البريد الإلكتروني.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- الاسم -->
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-2">الاسم الكامل</label>
            <input name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 px-4 bg-gray-50 border">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- الإيميل -->
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-2">البريد الإلكتروني</label>
            <input name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 px-4 bg-gray-50 border">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 bg-yellow-50 p-4 rounded-xl border border-yellow-200">
                    <p class="text-sm text-yellow-800 font-bold mb-2">
                        عنوان بريدك الإلكتروني غير مفعل.
                    </p>
                    <button form="send-verification" class="underline text-sm text-gray-600 hover:text-primary rounded-md focus:outline-none">
                        اضغط هنا لإعادة إرسال رمز التفعيل
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            تم إرسال رابط تفعيل جديد لبريدك الإلكتروني.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-dark text-white font-bold py-2 px-6 rounded-lg hover:bg-primary transition shadow-md">
                حفظ التعديلات
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-bold">
                    تم الحفظ بنجاح.
                </p>
            @endif
        </div>
    </form>
</section><section>
    <header>
        <h2 class="text-lg font-bold text-dark flex items-center gap-2">
            <i class="fa-solid fa-user-pen text-primary"></i>
            معلومات الحساب
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            تحديث اسم الحساب وعنوان البريد الإلكتروني.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- الاسم -->
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-2">الاسم الكامل</label>
            <input name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 px-4 bg-gray-50 border">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- الإيميل -->
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-2">البريد الإلكتروني</label>
            <input name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 px-4 bg-gray-50 border">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 bg-yellow-50 p-4 rounded-xl border border-yellow-200">
                    <p class="text-sm text-yellow-800 font-bold mb-2">
                        عنوان بريدك الإلكتروني غير مفعل.
                    </p>
                    <button form="send-verification" class="underline text-sm text-gray-600 hover:text-primary rounded-md focus:outline-none">
                        اضغط هنا لإعادة إرسال رمز التفعيل
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            تم إرسال رابط تفعيل جديد لبريدك الإلكتروني.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-dark text-white font-bold py-2 px-6 rounded-lg hover:bg-primary transition shadow-md">
                حفظ التعديلات
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-bold">
                    تم الحفظ بنجاح.
                </p>
            @endif
        </div>
    </form>
</section>