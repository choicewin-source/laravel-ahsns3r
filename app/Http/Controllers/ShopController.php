<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;

class ShopController extends Controller
{
    public function create()
    {
        $cities = City::all();
        return view('auth.register-shop', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'owner_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|confirmed|min:8',
            'phone' => 'required|string|max:20',
            'shop_name' => 'required|string|max:255|unique:shops,name',
            'city_id' => 'required|exists:cities,id',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $user = User::create([
            'name' => $request->owner_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'shop',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('shops', 'public');
        }

        Shop::create([
            'user_id' => $user->id,
            'city_id' => $request->city_id,
            'name' => $request->shop_name,
            'slug' => \Str::slug($request->shop_name) . '-' . rand(100,999),
            'phone' => $request->phone,
            'address' => $request->address,
            'logo' => $logoPath,
            'is_approved' => false, // يحتاج موافقة الإدارة
        ]);

        Auth::login($user);
        event(new Registered($user));

        return redirect()->route('verification.notice');
    }

    public function index()
    {
        // عرض المتاجر الموافق عليها فقط
        $shops = Shop::where('is_approved', true)->with('city')->withCount('entries')->latest()->paginate(20);
        return view('shops.index', compact('shops'));
    }

    public function show($slug)
    {
        $shop = Shop::where('slug', $slug)->with('city')->firstOrFail();
        
        // التحقق من الموافقة (يظهر فقط للأدمن أو صاحب المحل إذا لم يكن موافق عليه)
        $isOwner = auth()->id() === $shop->user_id;
        $isAdmin = auth()->user()?->role === 'admin';

        if (!$shop->is_approved && !$isOwner && !$isAdmin) {
            abort(404);
        }

        $entries = $shop->entries()->with('product')->latest()->paginate(20);
        return view('shops.show', compact('shop', 'entries'));
    }
}