<x-layout>
    <x-slot:title>スタイリスト閲覧</x-slot:title>
    @foreach($staff_s as $staff)
    <div class="staff-container">
        <div class="intro-image">
            
        </div>
        <div>
            <p>{{ $staff->name }}</p>
            <p>{{ $staff->description }}</p>
        </div>
    </div>
    <div>
        <a href="{{route('home')}}">戻る</a>
    </div>
    @endforeach
</x-layout>