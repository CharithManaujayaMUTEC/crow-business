<?php

namespace App\Policies;

use App\Models\SmsApiClient;
use Illuminate\Foundation\Auth\User as AuthUser;

class SmsApiClientPolicy
{
    public function viewAny(AuthUser $user): bool
    {
        return $user->can('ViewAny:SmsSetting');
    }

    public function view(AuthUser $user, SmsApiClient $client): bool
    {
        return $user->can('View:SmsSetting');
    }

    public function create(AuthUser $user): bool
    {
        return $user->can('Create:SmsSetting');
    }

    public function update(AuthUser $user, SmsApiClient $client): bool
    {
        return $user->can('Update:SmsSetting');
    }

    public function delete(AuthUser $user, SmsApiClient $client): bool
    {
        return false;
    }

    public function deleteAny(AuthUser $user): bool
    {
        return false;
    }
}