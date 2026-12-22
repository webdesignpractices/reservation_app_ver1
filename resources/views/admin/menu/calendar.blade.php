<x-admin.layout>
    <x-slot:title>予約カレンダー</x-slot:title>
    @session('success')
        <div>
            {{ $value }}
        </div>
    @endsession
    @session('error')
        <div>
            {{ $value }}
        </div>
    @endsession
    <div>       
        <a href="{{route('admin.calendar.index')}}"
            @class(['font-bold' => is_null($selectedStaffId)])>
        全体</a>
        @foreach($staff_s as $staff)
        <a href="{{route('admin.calendar.index' ,['staff_id' => $staff->id])}}"
        @class(['font-bold' => $selectedStaffId === $staff->id])>
        {{$staff->name}}</a>
        @endforeach
        
    </div>
    <div class = "navigation">
        @if($prevWeek)
        <a href="{{route('admin.calendar.index',array_filter([
        'date' => $prevWeek,
        'staff_id' => $selectedStaffId ?? null,]))}}">◀前の週</a>
        @endif
        @if($nextWeek)
        <a href="{{route('admin.calendar.index',array_filter([
        'date' => $nextWeek,
        'staff_id' => $selectedStaffId ?? null,]))}}">次の週▶</a>
        @endif
    </div>
    <table>
        <thead>
            <tr>
            <th>時間</th>
                @foreach($days as $day)
                <th>
                    {{$day->format('m/d')}}<br>
                    {{$day->isoFormat('dd')}}
                </th>
                @endforeach
            </tr>
        </thead>
            <tbody>
                @foreach($timeLists as $timeList)
                <tr>
                    <td>{{$timeList}}</td>
                        @foreach($days as $day)

                        @php
                            $datekey = $day->format('Y-m-d');
                            $slot = $calendarData[$datekey][$timeList] ?? null;
                            $status = $slot['status'] ?? '✕';
                            $appointment = $slot['appointment'] ?? null;
                            $isCombined = is_null($selectedStaffId ?? null);
                        @endphp
                        
                    <td>
                        @if(!$isCombined && $appointment)
                        <div>
                            <div class="tooltip-container">
                                    <a href="{{route('admin.edit.reservation',[
                                    'appointment' => $appointment->id])
                                    }}">✕</a>
                                    <span class="tooltip-text">顧客：{{ $appointment->user->name ?? ' '}}様
                                        @foreach($appointment->services ?? [] as $service)                                            
                                        <br>{{ $service->name ?? ' '}}{{ $loop->last ? '' : ' , '}}
                                        <br>{{ $service->formatted_duration ?? ' ' }}
                                        @endforeach
                                        
                                        <br>{{ $appointment->start_at->format('H:i')}} ～ {{ $appointment->end_at->format('H:i') ?? ' ' }}
                                        <br>{{ $appointment->staff->name ?? ' ' }}
                                        <br>{{ $appointment->memo ?? '備考なし'}}</span>
                            </div>
                        </div>
                        @elseif($status === '〇')
                        <div class="tooltip-container">   
                                <a href="{{route('admin.create.reservation',['date' => $day->format('Y-m-d'), 'time' => $timeList])}}">〇</a>
                                <span class="tooltip-text">{{$day->isoFormat('YYYY年MM月DD日')}}<br>開始:{{$timeList}}</span>
                        </div>                        
                        @elseif($status === '過去')
                                <div class="tooltip-container">
                                    <a class="pastOrdayoff" href="{{route('admin.create.reservation',['date' => $day->format('Y-m-d'), 'time' => $timeList])}}">■</a>
                                    <span class="tooltip-text">{{$day->isoFormat('YYYY年MM月DD日')}}<br>開始:{{$timeList}}</span>
                                </div>
                        @else
                                <div>
                                    <span>✕</span>
                                </div>                        
                                    
                        @endif

                        
                    </td>
                    @endforeach    
                        
                </tr>
                @endforeach    
            </tbody>
    </table>
</x-admin.layout>