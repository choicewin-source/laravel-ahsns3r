// views.profile.partials.update-password-form.blade.php.blade.php

<section>
    <header>
        <h2 class="text-lg font-bold text-dark flex items-center gap-2">
            <i class="fa-solid fa-lock text-primary"></i>
            تحديث كلمة المرور
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            استخدم كلمة مرور طويلة وعشوائية للحفاظ على أمان حسابك.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <!-- كلمة المرور الحالية -->
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-2">كلمة المرور الحالية</label>
            <div class="relative">
                <input name="current_password" type="password" id="current_password" autocomplete="current-password" 
                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 px-4 bg-gray-50 border pr-10">
                <button type="button" onclick="togglePassword('current_password', 'icon_current')" class="absolute top-1/2 left-3 -translate-y-1/2 text-gray-400 hover:text-primary">
                    <i class="fa-solid fa-eye" id="icon_current"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <!-- كلمة المرور الجديدة -->
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-2">كلمة المرور الجديدة</label>
            <div class="relative">
                <input name="password" type="password" id="new_password" autocomplete="new-password" 
                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 px-4 bg-gray-50 border pr-10">
                <button type="button" onclick="togglePassword('new_password', 'icon_new')" class="absolute top-1/2 left-3 -translate-y-1/2 text-gray-400 hover:text-primary">
                    <i class="fa-solid fa-eye" id="icon_new"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <!-- تأكيد كلمة المرور -->
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-2">تأكيد كلمة المرور</label>
            <div class="relative">
                <input name="password_confirmation" type="password" id="confirm_password" autocomplete="new-password" 
                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring-primary py-3 px-4 bg-gray-50 border pr-10">
                <button type="button" onclick="togglePassword('confirm_password', 'icon_confirm')" class="absolute top-1/2 left-3 -translate-y-1/2 text-gray-400 hover:text-primary">
                    <i class="fa-solid fa-eye" id="icon_confirm"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-dark text-white font-bold py-2 px-6 rounded-lg hover:bg-primary transition shadow-md">
                تحديث كلمة المرور
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-bold">
                    تم التحديث بنجاح.
                </p>
            @endif
        </div>
    </form>
</section>