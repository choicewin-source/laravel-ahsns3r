// views.profile.partials.delete-user-form.blade.php
<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-red-600 flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation"></i>
            حذف الحساب
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            بمجرد حذف حسابك، سيتم حذف جميع الموارد والبيانات نهائيًا. يرجى تنزيل أي بيانات ترغب في الاحتفاظ بها قبل الحذف.
        </p>
    </header>

    <!-- زر الحذف المباشر (مع تأكيد المتصفح) -->
    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('هل أنت متأكد تماماً أنك تريد حذف حسابك؟ لا يمكن التراجع عن هذا الإجراء.');">
        @csrf
        @method('delete')

        <div class="bg-red-50 p-4 rounded-xl border border-red-200 mb-4">
            <label for="password_del" class="block font-bold text-sm text-red-800 mb-2">للحذف، أدخل كلمة المرور:</label>
            <input type="password" name="password" id="password_del" required class="w-full rounded-lg border-red-300 focus:border-red-500 focus:ring-red-500" placeholder="كلمة المرور">
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="bg-red-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-red-700 transition w-full md:w-auto shadow-md">
            حذف الحساب نهائياً
        </button>
    </form>
</section>