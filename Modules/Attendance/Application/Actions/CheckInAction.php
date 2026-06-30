<?php

namespace Modules\Attendance\Application\Actions;

use App\Models\User;
use Modules\Attendance\Application\DTOs\CheckInData;
use Modules\Attendance\Application\Services\AttendanceService;

class CheckInAction
{
    public function __construct(
        protected AttendanceService $attendanceService,
    ) {}

    public function execute(User $user, CheckInData $data)
    {
        return $this->attendanceService->checkIn($user, $data);
    }
}
