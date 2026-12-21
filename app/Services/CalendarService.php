<?php
namespace App\Services;

use Illuminate\Support\Facades\Session;
use App\Enums\StaffStatus;
use App\Services\BookingAuth;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use App\Http\Controllers\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\StaffController;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\StoreDatetimeRequest;
use App\Http\Controllers\Admin\AdminCalendarController;



class CalendarService {

private const OPEN_TIME = '09:00';
private const CLOSE_TIME = '18:00';
private const CLOSE_TIMELIST = '17:30';
private const SLOT_MINUTES = 30;

    public function getCalendarSkeleton(){
        $isStaffOrAdmin = BookingAuth::isStaffOrAdmin();

        $dateInput = request()->query('date');
        try{
            $requestedDate = $dateInput ? Carbon::parse($dateInput) : today();
        }catch(\Exception $e){
            $requestedDate = today();
        }
        
        //一般ユーザーが今日より過去を指定した場合は「今日」に強制補正
        if(!$isStaffOrAdmin && $requestedDate->lt(today())){
            $baseDate = today();
        }else{
            $baseDate = $requestedDate;
        }

        $startDate = $baseDate->copy()->startOfWeek(Carbon::MONDAY);
        

        $days = [];
        for($i = 0; $i < 7; $i++){
            $days[] = $startDate->copy()->addDays($i);
            }

        $slots = CarbonPeriod::since(self::OPEN_TIME)->minutes(self::SLOT_MINUTES)->until(self::CLOSE_TIMELIST);

        $timeLists = [];
        foreach($slots as $slot){
            $timeLists[] = $slot->format('H:i');
            }
        
        $prevWeekDate = $startDate->copy()->subWeek();

        //一般ユーザーの場合、前週の開始日が「今日の属する週の開始日」より前になるなら、前週リンクを無効化
        $currentWeekStart = today()->startOfWeek(Carbon::MONDAY);
        if(!$isStaffOrAdmin && $prevWeekDate->lt($currentWeekStart)){
            $prevWeek = null;
        }else{
            $prevWeek = $prevWeekDate->format('Y-m-d');
        }

        $nextWeekDate = $startDate->copy()->addWeek();
        $maxLimitDate = today()->addMonths(2);
        if(!$isStaffOrAdmin && $nextWeekDate->gt($maxLimitDate)){
            $nextWeek = null;
        }else{
            $nextWeek = $nextWeekDate->format('Y-m-d');
        }

        return [
                'timeLists' => $timeLists,
                'days' => $days,
                'prevWeek' => $prevWeek,
                'nextWeek' => $nextWeek,
                'startDate' => $startDate,
                'isStaffOrAdmin' => $isStaffOrAdmin,
                
        ];
    }

    public function getConditionsFromSession(){
        $selectedServiceIds = session('selected.service_ids',[]);
        $selectedServices = Service::whereIn('id',$selectedServiceIds)->get();

        $selectedStaffId = session('selected.staff_id');
        $selectedStaff = $selectedStaffId ? Staff::find($selectedStaffId) : null;

        return [
                'selectedServices' => $selectedServices,
                'selectedStaff' => $selectedStaff,
                'selectedStaffId' => $selectedStaffId,
        ];
    }

    public function getReservedData(bool $isStaffOrAdmin ,?int $staffId = null){

            $skeleton = $this->getCalendarSkeleton(); 
            $days = $skeleton['days'];
            $timeLists = $skeleton['timeLists'];
            $appointments = $this->getAppointments($days[0] ?? Carbon::today(),$staffId) ?? collect();


            if($isStaffOrAdmin){
                $selectedDurationMinutes = self::SLOT_MINUTES;
            }else{
                $selectedServiceIds = session('selected.service_ids' ,[]);
                $selectedDurationMinutes = empty($selectedServiceIds) ? 0
                : Service::whereIn('id',
                $selectedServiceIds
            )->sum('duration_minutes');
            }
            


            if(!is_null($staffId)){
                return $this->buildSingleStaffCalendarData($days, 
                $timeLists,
                $appointments,
                (int) $staffId,
                (int)$selectedDurationMinutes
                );
            }

            return $this->buildCombinedCalendarData(
                $days, 
                $timeLists, 
                $appointments,
                (int) ($selectedDurationMinutes ?? 0)      
                );
    }

    public function buildSingleStaffCalendarData(array $days, 
        array $timeLists,
        Collection $appointments, 
        ?int $staffId = null,
        ?int $selectedDurationMinutes = 0
    ) :array
    {
        
        $calendarData = [];
        foreach($days as $day){
                $dateKey = $day->format('Y-m-d');
                $closingAt = Carbon::parse($dateKey . ' ' . self::CLOSE_TIME);
            foreach($timeLists as $timeList){

                $slotStart = Carbon::parse($dateKey .' '. $timeList);
                $slotEnd = $slotStart->copy()->addMinutes(self::SLOT_MINUTES);


                $candidateEndAt = $slotStart->copy()->addMinutes($selectedDurationMinutes);
                $isWithinBusinessHours = $candidateEndAt->lte($closingAt);

                $existingAppointment = $appointments->first(function($appointment) use ($slotStart, $slotEnd, $staffId){

                    $isStaffMatched = is_null($staffId) || $appointment->staff_id == $staffId;
                    return $isStaffMatched 
                    && $appointment->status !== 'cancelled'
                    && $slotStart->lt($appointment->end_at)
                    && $slotEnd->gt($appointment->start_at);
                
                    });
            


                if($existingAppointment){
                    $status = '✕';
                    $isAvailable = false;
                }elseif($slotStart->isPast()){
                    $status = '過去';
                    $isAvailable = false;
                }elseif(!$isWithinBusinessHours){
                    $status = '✕';
                    $isAvailable = false;    
                }else{
                    $status = '〇';
                    $isAvailable = true;
                }

                

                $calendarData[$dateKey][$timeList] = [
                    'slotStart' => $slotStart,
                    'slotEnd' => $slotEnd,
                    'status' => $status,
                    'isAvailable' => $isAvailable,
                    'appointment' => $existingAppointment,
                    'appointment_id' => $existingAppointment?->id,
                    'appointment_start_at' => $existingAppointment?->start_at,
                ];
            }
        }
        return $calendarData;
        
    }
    public function buildCombinedCalendarData(array $days, array $timeLists, Collection $appointments ,?int $selectedDurationMinutes = 0): array
    {
        $staff_s = Staff::where('status', StaffStatus::Active)->get();
        $combinedData = [];

        $allStaffCalendars = [];
        foreach($staff_s as $staff){
            $allStaffCalendars[$staff->id] = $this->buildSingleStaffCalendarData(
                $days,
                $timeLists,
                $appointments,
                (int) $staff->id,
                $selectedDurationMinutes
            );
        }
        foreach($days as $day){
            $datekey = $day->format('Y-m-d');

            foreach($timeLists as $timeList){
                $slotStart = Carbon::parse($datekey .' '. $timeList);
                $slotEnd = $slotStart->copy()->addMinutes(self::SLOT_MINUTES);

                $hasAvailableStaff = false;
                $availableStaffIds = [];

            foreach($staff_s as $staff){
                $slot = $allStaffCalendars[$staff->id][$datekey][$timeList] ?? null;
                if($slot && ($slot['status'] ?? null) === '〇'){
                    $hasAvailableStaff = true;
                    $availableStaffIds[] = $staff->id;
                }
            }
            $matchedAppointments = $appointments->filter(function ($appointment) use ($slotStart, $slotEnd){
                return $appointment->status !== 'cancelled'
                    && $slotStart->lt($appointment->end_at)
                    && $slotEnd->gt($appointment->start_at);
            })->values();

            $hasAppointment = $matchedAppointments->isNotEmpty();
            $representativeAppointment = $matchedAppointments->first();

                if($slotStart->isPast()){
                    $status = '過去';
                    $isAvailable = false;
                    
                }elseif(empty($availableStaffIds)){
                    $status = '✕';
                    $isAvailable = false;
                                        
                }elseif($hasAvailableStaff){
                    $status = '〇';
                    $isAvailable = true;
                }else{
                    $status = '✕';
                    $isAvailable = false;
                }
            
            $combinedData[$datekey][$timeList] = [
                'slotStart' => $slotStart,
                'slotEnd' => $slotEnd,
                'status' => $status,
                'isAvailable' => $isAvailable,
                'availableStaffIds' => $availableStaffIds,
                'appointments' => $matchedAppointments,
                'appointment' => $representativeAppointment,
            ];
            }
        }
        return $combinedData;
    }
    public function getAppointments($startDate, $selectedStaffId = null){

        if (!$startDate instanceof Carbon) {
            $startDate = Carbon::parse($startDate);
        }

        
        return $appointments = Appointment::query()
        ->when($selectedStaffId,fn($query,$staffId) => 
            $query->where('staff_id',$staffId)
        )

        ->whereBetween('start_at',[
            $startDate->copy()->startOfDay(),
            $startDate->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay(),
        ])

        ->get() ?? collect();

    }
    public function getClosingAt(string $date): Carbon
    {
     return Carbon::parse($date . ' ' . self::CLOSE_TIME);   
    }
    public function isWithinBusinessHours(Carbon $startAt, Carbon $endAt): bool
    {
        $openingAt = Carbon::parse($startAt->format('Y-m-d') .' '. self::OPEN_TIME);
        $closingAt = Carbon::parse($endAt->format('Y-m-d') .' '. self::CLOSE_TIME);

        return $startAt->gte($openingAt) && $endAt->lte($closingAt);
    }
}