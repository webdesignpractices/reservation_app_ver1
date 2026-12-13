<x-layout>
<x-slot:title>日時選択</x-slot:title>  

        @if(session('error'))
        <p class = error>{{session('error')}}</p>
        @endif        
        <h1>選ばれているメニュー↓</h1>
        @if(session('selected.service_ids'))
            @foreach($selectedServices as $service)
        <div class="menu-container">        

            <div>
                <span>メニュー：{{$service->name}}</span><br>
                <span>所要時間：{{$service->formatted_duration}}</span><br>
                <span>料金：{{$service->formatted_price}}</span>
            </div>
        </div>
                @endforeach
            @else
                <p>メニューが選ばれていません</p>
            @endif
        
        <h1>選ばれているスタイリスト↓</h1>
        @if(session('selected.staff_id'))
        <div class="staff-container">        
        
            <div>
                <span>{{$selectedStaff->name}}</span><br>
                <span>コメント：{{$selectedStaff->description}}</span>
            </div>
        </div>
        @else
        <p>スタイリストが未選択です</p>
        @endif
        

        <div class="navigation">
            @if($prevWeek !== null)
            <a href="{{ route('appointments.index' ,array_filter([
            'date' => $prevWeek,
            'staff_id' => $selectedStaffId ?? null,])) }}">◀ 前の週</a>
            @else
            <span>◁ 前の週</span>
            @endif
            <span>{{ $days[0]->format('Y年m月') }}</span>
            @if($nextWeek !== null)
            <a href="{{ route('appointments.index' ,array_filter([
            'date' => $nextWeek,
            'staff_id' => $selectedStaffId ?? null,])) }}">次の週 ▶</a>
            @else
            <span>次の週 ▷</span>
            @endif
        </div>
        
    <table>
        <thead>
            <tr>
                <th>時間</th>
                @foreach($days as $day)   
                 <th>
                        {{ $day->format('m/d')}}<br>
                        {{ $day->isoFormat('dd')}}
                 </th>
                @endforeach
                
            </tr>
        </thead>
        <tbody>
            @foreach($timeLists as $timeList)
                <tr>
                    <td>{{ $timeList }}</td>
                        @foreach($days as $day)
                            @php
                            $datekey = $day->format('Y-m-d');
                            $slot = $calendarData[$datekey][$timeList] ?? null;
                            $status = $slot['status'] ?? '〇';
                            $appointment = $slot['appointment'] ?? null;
                                                 
                            @endphp
                    <td>
                                @if($status === '✕' && $appointment)
                                 <div class="tooltip-container">
                                    <span class="unavailable-mark">✕</span>
                                    <span class="tooltip-text">{{ $day->isoFormat('YYYY年MM月DD日') }}<br>開始:{{ $timeList }}</span>
                                </div>
                                @elseif($status === '✕')
                                <div>
                                    <span>✕</span>
                                </div>
                                @elseif($status === '過去')
                                <div class="tooltip-container">
                                    <span class= "pastOrdayoff">■</span>
                                    <span class="tooltip-text">予約不可</span>
                                </div>
                                @else
                                @if(session('selected.service_ids'))
                                <form action="{{route('appointments.index.session')}}" method="post">
                                    @csrf
                                        @error('date')
                                        <p class = error>{{$message}}</p>
                                        @enderror
                                    <input type="hidden" name="date" value="{{$day->format('Y-m-d')}}">
                                    <input type="hidden" name="time" value="{{$timeList}}">
                                    <div class="tooltip-container">
                                        <button type="submit">〇</button>
                                        <span class="tooltip-text">{{$day->isoFormat('YYYY年MM月DD日')}}<br>開始:{{$timeList}}</span>
                                    </div>
                                </form>
                                    @else
                                    <div class="tooltip-container">
                                    <span">〇</span>
                                    <span class="tooltip-text">{{ $day->isoFormat('YYYY年MM月DD日') }}<br>開始:{{ $timeList }}</span>
                                @endif            
                    </td>
                                
                               @endif

                        @endforeach    
                </tr>
            @endforeach
               
            </tbody>

        </table>
        
        
        <div class="next_button">
        <a href="{{route('menu.services.index')}}" >メニュー選択画面へ</a>
        </div>
        <div class="back_button">
        <a href="{{route('menu.staff.index')}}">戻る</a>
        </div>

</x-layout>
