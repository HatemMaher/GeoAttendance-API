<?php

namespace Modules\Attendance\Application\DTOs;

class CheckInData
{
    public function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            latitude: (float) $data['latitude'],
            longitude: (float) $data['longitude'],
        );
    }
}
