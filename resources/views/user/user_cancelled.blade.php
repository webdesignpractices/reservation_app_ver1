<x-layout>
    <x-slot:title>キャンセルした予約</x-slot:title>

    <h1>キャンセルした予約</h1>

    <ul>
        @forelse($appointments ?? [] as $appointment)
            <li class ="cancelled">
                
                @foreach($appointment->services as $service)
                <div>
                    <span>メニュー：{{$service->name}}</span><br>
                    <span>所要時間：{{$service->formatted_duration}}</span><br>
                    <span>料金：{{$service->formatted_price}}</span>
                </div>
                @endforeach

                <div>   
                    <span>スタイリスト：{{$appointment->staff->name}}</span>
                </div>
                <h2>予約時間</h2>
                <div>
                    <span>{{$appointment->start_at->isoFormat('YYYY年MM月DD日')}}
                        {{$appointment->start_at->format('H:i')}}～{{$appointment->end_at->format('H:i')}}（終了予定）
                    </span>
                </div>
                <div>
                    <p>キャンセルした日時：
                        {{ $appointment->cancelled_at?->isoFormat('YYYY年MM月DD日 HH:mm') ?? 'データなし'}}
                    </p>
                </div>

            </li>
             @empty
             <li>
             <p>キャンセルした予約がありません<p>
            </li>   
             @endforelse      
    </ul>
            <div>
                <a href="{{ route('user.mypage') }}">マイページに戻る</a>
            </div>
</x-layout>