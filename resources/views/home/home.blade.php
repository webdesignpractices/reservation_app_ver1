<x-layout>
<x-slot:title>TOP</x-slot:title>
<x-flash-toast :toast="session('toast')" />
    <ul>
        <li><a href="{{route('menu.services.index')}}">メニュー選択へ</a></li>
        <li><a href="{{route('home.staff')}}">スタイリスト紹介</a></li>
    </ul>    
</x-layout>
     