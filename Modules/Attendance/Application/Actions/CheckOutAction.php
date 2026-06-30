<?php

namespace Modules\Attendance\Application\Actions;

use Modules\Attendance\Application\DTOs\CheckInData;
use Modules\Attendance\Application\Services\AttendanceService;

class CheckOutAction
{
    public function __construct(
        protected AttendanceService $attendanceService,
    ) {}

    public function execute($user, CheckInData $data)
    {
        return $this->attendanceService->checkOut($user, $data);
    }
}
