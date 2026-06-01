<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, Service $service): bool { return true; }

    public function create(User $user): bool
    {
        return $user->isProvider() &&
               $user->providerProfile?->isVerified();
    }

    public function update(User $user, Service $service): bool
    {
        return $user->isProvider() &&
               $service->provider_profile_id === $user->providerProfile?->id;
    }

    public function delete(User $user, Service $service): bool
    {
        return $this->update($user, $service);
    }
}