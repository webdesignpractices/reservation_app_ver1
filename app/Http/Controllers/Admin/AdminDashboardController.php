<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDashboardController extends Controller
{
    public function dashboard(){    
        return view('admin.dashboard');

    }
    public function createHero(Request $request){
        $validated = $request->validate([
            'hero_image' => ['require', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_image_alt' => ['nullable', 'string', 'max:120'],
        ]);

        $path = $request->file('hero_image')->store('hero', 'public');

        Banner::create([
            'hero_image_path' => $path,
            'hero_image_alt' => $validated['hero_image_alt'] ?? 'トップ画像',
            ]);

        return Frash::success(back(), 'トップ画像を設定しました');
    }
}
