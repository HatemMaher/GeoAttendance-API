<?php

namespace Modules\Attendance\Application\Services;

use Modules\Attendance\Application\DTOs\CheckInData;
use Modules\Attendance\Infrastructure\Models\Attendance;

class AttendanceService
{
    public function checkIn($user, CheckInData $data): Attendance
    {
        $activeAttendance = Attendance::query()
            ->where('user_id', $user->id)
            ->whereNull('checked_out_at')
            ->exists();

        if ($activeAttendance) {
            abort(400, 'You already have an active check-in.');
        }

        return Attendance::create([
            'user_id' => $user->id,

            'check_in_latitude' => $data->latitude,
            'check_in_longitude' => $data->longitude,

            'checked_in_at' => now(),
        ]);
    }

    public function checkOut($user, CheckInData $data)
    {
        $attendance = Attendance::query()
            ->where('user_id', $user->id)
            ->whereNull('checked_out_at')
            ->latest()
            ->first();

        if (! $attendance) {
            abort(400, 'No active check-in found.');
        }

        $attendance->update([
            'check_out_latitude' => $data->latitude,
            'check_out_longitude' => $data->longitude,
            'checked_out_at' => now(),
        ]);

        return $attendance;
    }
}
