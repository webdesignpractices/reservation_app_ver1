<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDashboardController extends Controller
{
    public function dashboard(){    

        $banners = Banner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.dashboard',['banners' => $banners]);

    }
    public function createHero(Request $request){
        $validated = $request->validate([
            'hero_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_image_alt' => ['nullable', 'string', 'max:120'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $path = $request->file('hero_image')->store('hero', 'public');

        Banner::create([
            'image_path' => $path,
            'title' => $validated['hero_image_alt'] ?? 'トップ画像',
            'link_url' => $validated['link_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
            ]);

        return Flash::success(back(), 'トップ画像を設定しました');
    }

    public function updateHero(Request $request){
        $validated = $request->validate([
            'hero_image' => ['require', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_image_alt' => ['nullable', 'string', 'max:120'],
        ]);

        $setting = SiteSetting::firstOrCreate([]);

        // 既存画像があれば削除
        if ($setting->hero_image_path) {
            Storage::disk('public')->delete($setting->hero_image_path);
        }

        // storage/app/public/hero に保存（ファイル名は自動生成）
        $path = $request->file('hero_image')->store('hero', 'public');

        $setting->update([
            'hero_image_path' => $path,
            'hero_image_alt' => $validated['hero_image_alt'] ?? 'トップ画像',
        ]);

            return Frash::success(back(), 'トップ画像を変更しました');
        }
}
