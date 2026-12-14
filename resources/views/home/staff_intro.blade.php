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
    @endforeach
</x-layout>