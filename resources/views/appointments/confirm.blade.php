<x-layout>
<x-slot:title>確認画面</x-slot:title>
        <h1>選ばれているメニュー↓</h1>
        @foreach($selectedServices as $service)

        
        <div>
            <span>メニュー：{{$service->name}}</span><br>
            <span>所要時間：{{$service->formatted_duration}}</span><br>
            <span>料金：{{$service->formatted_price}}</span>
        </div>
        @endforeach
                <h1>選ばれているスタイリスト↓</h1>   
            <span>{{$selectedStaff->name}}</span>
        </div>
        <h1>予約時間</h1>
        <div>
            <span>{{$date->isoFormat('YYYY年MM月DD日')}}　{{$startTime}}～{{$endTime}}（終了予定）</span>
        </div>
        <form action="{{route('appointments.store')}}" method="post">
            @csrf
            <div class="next_button">
            <button type="submit" >予約を確定させる</button>
            </div>
        </form>
        <div class="back_button">
        <a href="{{route('appointments.index')}}">戻る</a>
        </div>

</x-layout>