<?php

namespace Modules\Auth\Application\Actions;

use Modules\Auth\Application\DTOs\LoginData;
use Modules\Auth\Application\Services\AuthService;

class LoginAction
{
    public function __construct(
        protected AuthService $authService,
    ) {}

    public function execute(LoginData $data): array
    {
        return $this->authService->login($data);
    }
}
