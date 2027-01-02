<x-admin.layout>
    <x-slot:title>TOP</x-slot:title>
    <main>
        <section aria-labelledby="hero-heading">
            <h1 id="hero-heading">キャッチコピー</h1>
            <p>サブコピー</p>
            @php
                $heroBanner = $banners->first() ?? null;
                $heroUrl = $heroBanner?->hero_image_path
                    ? \Illuminate\Support\Facades\Storage::url($heroBanner->hero_image_path)
                    : asset('images/default-hero.jpg');
            @endphp
            <img 
                class="hero-image"
                src="{{ $heroUrl }}"
                alt="{{ $setting?->hero_image_alt ?? 'メインビジュアル' }}"
                fetchpriority="high"
            >
    </main>
        <div class="main">
            <div class="nav_menus">
                <ul>
                    <li><a href="{{route('admin.nav.menus.index')}}">施術一覧(メニュー)</a></li>
                    <li><a href="{{route('admin.staff.index')}}">スタイリスト一覧</a></li>
                    <li><a href="{{route('admin.calendar.index')}}">予約カレンダー</a></li>
                </ul>
            </div> 
        </div>
</x-admin.layout>
