//views.profile.edit.blade
@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- الهيدر -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black text-dark">الملف الشخصي</h2>
            <p class="text-gray-500">تحكم في بيانات حسابك وتأمين الدخول</p>
        </div>

        <!-- 1. تعديل البيانات الشخصية -->
        <div class="p-4 sm:p-8 bg-white shadow-lg sm:rounded-3xl border border-gray-100">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- 2. تغيير كلمة المرور -->
        <div class="p-4 sm:p-8 bg-white shadow-lg sm:rounded-3xl border border-gray-100">
            @include('profile.partials.update-password-form')
        </div>

        <!-- 3. حذف الحساب -->
        <div class="p-4 sm:p-8 bg-white shadow-lg sm:rounded-3xl border border-red-100">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>

<!-- سكربت إظهار كلمة المرور (عام لكل الصفحة) -->
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection