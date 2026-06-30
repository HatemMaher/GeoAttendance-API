<?php

namespace Modules\Auth\Application\Actions;

use App\Models\User;
use Modules\Auth\Application\Services\AuthService;

class LogoutAction
{
    public function __construct(
        protected AuthService $authService,
    ) {}

    public function execute(User $user): void
    {
        $this->authService->logout($user);
    }
}
