<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Enums\StaffStatus;
use App\Services\BookingAuth;
use App\Http\Controllers\StaffController;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\StoreDatetimeRequest;
use Illuminate\Support\Facades\Session;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Http\Controllers\Auth;
use App\Services\CalendarService;



class AppointmentController extends Controller
{

    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request,CalendarService $calendarService)
    {   
        $staffId = null;

        if($request->filled('staff_id')){
            $staffId = $request->integer('staff_id');
            session(['selected.staff_id' => $staffId]);
        } 

        $isStaffOrAdmin = BookingAuth::isStaffOrAdmin();

        $skeleton = $calendarService->getCalendarSkeleton($request);
        $sessionData = $calendarService->getConditionsFromSession();
        
        
        //クエリできていなければセッション側の値を使う
        $staffId = $staffId ?? $sessionData['selectedStaffId'];

        $calendarData = $calendarService->getReservedData($isStaffOrAdmin,$staffId);
        
        //$staffIdがあればそのスタッフのモデル（Staff）をDBから取得し、なければnullを入れる
        $selectedStaff = $staffId
            ? Staff::find($staffId)
            : null;

        return view('appointments.index',[
            'timeLists' => $skeleton['timeLists'],
            'days' => $skeleton['days'],
            'prevWeek' => $skeleton['prevWeek'],
            'nextWeek' => $skeleton['nextWeek'],
            'isStaffOrAdmin' => $skeleton['isStaffOrAdmin'],
            'selectedServices' => $sessionData['selectedServices'],
            'selectedStaff' => $selectedStaff, 
            'calendarData' => $calendarData,     
            ]);

    }

    public function reserved(Request $request, CalendarService $calendarService){
        $isStaffOrAdmin = BookingAuth::isStaffOrAdmin();
        $sessionData = $calendarService->getConditionsFromSession();
        $staffId = $sessionData['selectedaStaffId'] ?? null;
        $calendarData = $calendarService->getReservedData($isStaffOrAdmin, $staffId);

        return view('admin.menu.calendar',[
            'calendarData' => $calendarData,            
        ]);
    }

    public function confirm(Request $request){
            if(!auth()->check()){
            return redirect()->guest(route('login'))
                ->with('login_message' , '予約を完了するにはログインしてください');
            }

        $selectedServiceIds = session('selected.service_ids',[]);
        $selectedServices = Service::whereIn('id',$selectedServiceIds)->get();

        $selectedStaffId = session('selected.staff_id');
        $selectedStaff = Staff::findOrFail($selectedStaffId);

        $selectedDate = session('selected.date_time.date');//"2026-02-25"
        $date = Carbon::parse($selectedDate);
        $selectedTime = session('selected.date_time.time');//"11:00"

        $startTime = Carbon::parse($selectedDate.' '.$selectedTime);
        $totalDuration = $selectedServices->sum('duration_minutes');
        $endTime = $startTime->copy()->addMinutes($totalDuration);
        
        return view('appointments.confirm',[
            'selectedServices' => $selectedServices,
            'selectedStaff' => $selectedStaff,
            'date' => $date,
            'startTime' => $startTime->format('H:i'),
            'endTime' => $endTime->format('H:i'),
        ]);

    }

    public function postServise(StoreServiceRequest $request){

        $validated = $request->validated();
        session(['selected.service_ids' => $validated['service_ids']]);
        //dd(session('selected.service_ids'));
        return redirect()->route('menu.staff.index');

    }
    public function postStaff(StoreStaffRequest $request){
        
        $validated = $request->validated();
        session(['selected.staff_id' => $validated['staff_id']]);

        return redirect()->route('appointments.index');

    }

    public function postDateTime(StoreDatetimeRequest $request){
        $validated = $request->validated();
        session(['selected.date_time' => $validated]);
        //dd(session('selected.date_time'));
        return redirect()->route('appointments.confirm');

    }

    public function create(Service $service,Staff $staff)
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, CalendarService $calendarService)
    {   

        $selectedServiceIds = session('selected.service_ids');
        $selectedServices = Service::whereIn('id',$selectedServiceIds)->get();

        $staffid = session('selected.staff_id');
        $dateTime = session('selected.date_time');//中身["date" => "2026-04-04","time" => "15:00"]

        $staff = Staff::findOrFail($staffid);

        $startTime = Carbon::parse($dateTime['date'].' '.$dateTime['time']);
        $totalDuration = $selectedServices->sum('duration_minutes');
        $endTime = $startTime->copy()->addMinutes($totalDuration);


        if(! $calendarService->isWithinBusinessHours($startTime, $endTime)){
            return redirect()->route('appointment.index')->with('error', '選択されたメニューは営業時間を超えるため予約できません。');
        }
        try {
            $apppointment = DB::transaction(function () use ($staffid, $staff,$startTime, $endTime, $selectedServices){
                //同一スタッフの同じ時間帯に重複する予約がないか確認（排他確認）
                $hasOrverlap = Appointment::where('staff_id',$staffid)
                ->where('status', '!=', 'cancelled')//キャンセル済みを除外する場合
                ->where(function ($query) use ($startTime,$endTime){
                    //時間帯の重複条件:既存の予約の（開始＜今回の終了）AND　（終了＞今回の開始）
                    $query->where('start_at','<' ,$endTime)
                        ->where('end_at', '>' ,$startTime);
                })
                ->lockForUpdate()//☆ここポイント：他処理からの同時割り込みをブロックする
                ->exists();
            //重複がある場合はロールバックさせる
            if ($hasOrverlap){
                throw new \Exception('指定された時間帯はすでに他の予約が入っています');
            }

            //予約の作成
            $newAppointment = Appointment::create([
                'user_id'    => auth()->id(),    // ログイン中のユーザーID
                'staff_id'   => $staffid,  // 選んだスタッフID
                'staff_name' => $staff->name,    //ここでスタッフの名前をスナップショットとして渡す
                'start_at'   => $startTime,     // 予約開始
                'end_at'     => $endTime,       // 予約終了
                'status'     => 'confirmed',    // デフォルト値があるけど明示してもOK
            ]);

            //中間テーブルの結合
            $newAppointment->services()->attach($selectedServices);
                return $newAppointment;
            });

            //成功した場合のセッションクリア
            session()->forget('selected');
            return redirect()->route('user.mypage');
        } catch (\Exception $e) {
            //重複があった場合、または処理中にエラーがあった場合
            return redirect()->route('appointments.index')->with('error',$e->getMessage());
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function cancel(Appointment $appointment)
    {   //本人確認
        if((int)$appointment->user_id !== (int) auth()->id()){
            abort(403);
        }

        try{
            DB::transaction(function () use ($appointment){
                //対象予約行を排他ロックして最新状態を取り直す
                $lockedAppointment = Appointment::whereKey($appointment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if($lockedAppointment->status === 'cancelled'){
                    throw ValidationException::withMessages([
                        'appointment' => 'この予約はすでにキャンセルされています',
                    ]);
                }

                $lockedAppointment->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                ]);
            });
        } catch (ValidationException $e){
            return redirect()
                ->route('user.mypage')
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('user.mypage')
            ->with('success', '予約をキャンセルしました');
    }
    
}
