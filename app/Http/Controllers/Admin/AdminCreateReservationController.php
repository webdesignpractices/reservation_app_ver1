<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Enums\StaffStatus;
use App\Services\CalendarService;
use App\Http\Requests\Admin\StoreReservationRequest;
use Illuminate\Http\Request;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\StoreDatetimeRequest;
use App\Models\Service;
use App\Models\User;
use App\Models\Staff;
use App\Models\Appointment;
use Carbon\Carbon;

class AdminCreateReservationController extends Controller
{
    public function create(Request $request){

        $date = $request->input('date');
        $time = $request->input('time');


        $services = Service::all();
        $users = User::all();
        $staff_s = Staff::where('status', StaffStatus::Active)->get();

        return view('admin.reservation.create_reservation',[
            'date' => $date, 
            'time' => $time,
            'services' => $services,
            'users' => $users,
            'staff_s' => $staff_s,
            ]);
    }
    public function store(StoreReservationRequest $request ,CalendarService $calendarService){

    $validated = $request->validated();


        $startAt = Carbon::parse($validated['start_at']);
        $totalDurationMinutes = Service::whereIn('id', $validated['service_ids'])->sum('duration_minutes');
        $endAt = $startAt->copy()->addMinutes((int)$totalDurationMinutes);
        $staff = Staff::find($validated['staff_id']);

        if(! $calendarService->isWithinBusinessHours($startAt, $endAt)){
            return redirect()->route('admin.calendar.index')->with('error', '選択されたメニューは営業時間を超えるため予約できません。');
        }

        try{
            DB::transaction(function () use ($validated, $startAt, $endAt){
                $staff = Staff::whereKey($validated['staff_id'])
                ->lockForUpDate()
                ->firstOrFail();

                $hasOverlap = Appointment::query()
                ->where('staff_id',$staff->id)
                ->where('status', '!=' ,'cancelled')
                ->where('start_at','<' ,$endAt)
                ->where('end_at', '>' ,$startAt)
                ->lockForUpdate()
                ->exists();

                if($hasOverlap){
                    throw ValidationException::withMessages([
                        'start_at' => '選択された時間はすでに予約が入っています',
                    ]);
                }
            $appointment = Appointment::create([
                'user_id' => $validated['user_id'] ?? null,
                'staff_id' => $validated['staff_id'],
                'staff_name' => $staff->name,
                'guest_name' => $validated['guest_name'] ?? null,
                'guest_tel' => $validated['guest_tel'] ?? null,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'memo' => $validated['memo'] ?? null,
        ]);
            $appointment->services()->sync($validated['service_ids']);
            });
        } catch (ValidationException $e){
            return redirect()
                ->route('admin.calendar.index')
                ->withErrors($e->errors())
                ->withInput();
        }
        
        return redirect()->route('admin.calendar.index')
            ->with('success', 'カレンダーに予約を登録しました');
    }

    public function edit(Appointment $appointment){

        $staff_s = Staff::where('status', StaffStatus::Active)->get();
        $users = User::all();
        $services = Service::all();

        return view('admin.reservation.edit_reservation',
        ['appointment' => $appointment, 
        'staff_s' => $staff_s,
        'users' => $users,
        'services' => $services,]);
    }

    public function update(StoreReservationRequest $request, Appointment $appointment, CalendarService $calendarService){
        $validated = $request->validated();


        $startAt = Carbon::parse($validated['start_at']);
        $totalDurationMinutes = Service::whereIn('id', $validated['service_ids'])->sum('duration_minutes');
        $endAt = $startAt->copy()->addMinutes((int)$totalDurationMinutes);
        $staff = Staff::find($validated['staff_id']);

        if(! $calendarService->isWithinBusinessHours($startAt, $endAt)){
            return redirect()->route('admin.calendar.index')->with('error', '選択されたメニューは営業時間を超えるため予約できません。');
        }

        try{
            DB::transaction(function () use ($validated, $appointment, $startAt, $endAt){
                $newStaffId = (int)$validated['staff_id'];
                $oldStaffId = (int)$appointment->staff_id;
                //oldStaffIdは変更前のスタッフ、newStaffIdは変更後のスタッフ
                $staffIdsToLock = collect([$oldStaffId, $newStaffId])
                ->unique()  //同じスタッフのままなら変更なし
                ->sort()    //ロックするIdを昇順に並べる（同時に変更した場合デッドロックを防ぐ）
                ->values();

                $staff_s = Staff::whereIn('id',$staffIdsToLock)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

                $staff = $staff_s->get($newStaffId);
                if(!$staff){
                    throw ValidationException::withMessages([
                        'staff_id' => '選択されたスタッフが見つかりません'
                    ]);
                }

                $hasOverlap = Appointment::query()
                            ->where('id', '!=' ,$appointment->id)
                            ->where('staff_id', $newStaffId)
                            ->where(function ($query){
                                $query->whereNull('status')
                                ->orWhere('status', '!=' , 'cancelled');
                            })
                            ->where('start_at' ,'<' ,$endAt)
                            ->where('end_at' ,'>' ,$startAt)
                            ->lockForUpdate()
                            ->exists();
                if($hasOverlap){
                    throw ValidationException::withMessages([
                        'start_at' => '選択された時間帯にはすでに予約が入っています',
                    ]);
                }      
                
                 $appointment->update([
                    'user_id' => $validated['user_id'] ?? null,
                    'staff_name' => $staff->name ?? null,
                    'guest_name' => $validated['guest_name'] ?? null,
                    'guest_tel' => $validated['guest_tel'] ?? null,
                    'start_at' => $startAt,
                    'end_at' => $endAt,
                    'memo' => $validated['memo'] ?? null,
                ]);

            $appointment->services()->sync($validated['service_ids']);
            });
        } catch (ValidationException $e){
            return redirect()
                    ->route('admin.calendar.index')
                    ->withErrors($e->errors())
                    ->withInput();

        }
        return redirect()->route('admin.calendar.index',['appointment' => $appointment])
            ->with('success', '予約を更新しました');

        }
    }

