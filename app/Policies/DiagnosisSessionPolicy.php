<?php

namespace App\Policies;

use App\Models\DiagnosisSession;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DiagnosisSessionPolicy
{
    public function view(User $user, DiagnosisSession $session): Response
    {
        return $this->owns($user, $session)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function update(User $user, DiagnosisSession $session): Response
    {
        return $this->owns($user, $session)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    private function owns(User $user, DiagnosisSession $session): bool
    {
        return (int) $session->user_id === (int) $user->id;
    }
}
