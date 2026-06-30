<?php

namespace Modules\Attendance\Presentation\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Attendance\Application\Actions\CheckInAction;
use Modules\Attendance\Application\DTOs\CheckInData;
use Modules\Attendance\Presentation\Requests\CheckInRequest;
use Modules\Attendance\Application\Actions\CheckOutAction;

class AttendanceController extends Controller
{
    public function checkIn(
        CheckInRequest $request,
        CheckInAction $action,
    ): JsonResponse {

        $attendance = $action->execute(
            auth()->user(),
            CheckInData::fromArray($request->validated())
        );

        return response()->json([
            'message' => 'Checked in successfully.',
            'data' => $attendance,
        ]);
    }

    public function checkOut(
    CheckInRequest $request,
    CheckOutAction $action,
): JsonResponse {

    $attendance = $action->execute(
        auth()->user(),
        CheckInData::fromArray($request->validated())
    );

    return response()->json([
        'message' => 'Checked out successfully.',
        'data' => $attendance,
    ]);
}
}
