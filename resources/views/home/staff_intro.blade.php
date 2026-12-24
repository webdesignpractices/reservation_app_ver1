<x-layout>
    <x-slot:title>スタイリスト閲覧</x-slot:title>
    <h1 class="main-logo">スタイリスト紹介</h1>
    @foreach($staff_s as $staff)
    <a href="{{ route('appointments.index', ['staff_id' => $staff->id])}}">
        <span class="remark">●</span>{{ $staff->name }}空き状況を見る
    </a>
    <div class="staff-container">        
        <div class="intro-image">
            
        </div>
        <div>            
            <p>{{ $staff->description }}</p>
        </div>
    </div>
    @endforeach
    <div>
        <a href="{{route('home')}}">戻る</a>
    </div>
</x-layout>