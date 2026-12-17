<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ChristmasOffer;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChristmasOfferPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ChristmasOffer');
    }

    public function view(AuthUser $authUser, ChristmasOffer $christmasOffer): bool
    {
        return $authUser->can('View:ChristmasOffer');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ChristmasOffer');
    }

    public function update(AuthUser $authUser, ChristmasOffer $christmasOffer): bool
    {
        return $authUser->can('Update:ChristmasOffer');
    }

    public function delete(AuthUser $authUser, ChristmasOffer $christmasOffer): bool
    {
        return $authUser->can('Delete:ChristmasOffer');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ChristmasOffer');
    }

    public function restore(AuthUser $authUser, ChristmasOffer $christmasOffer): bool
    {
        return $authUser->can('Restore:ChristmasOffer');
    }

    public function forceDelete(AuthUser $authUser, ChristmasOffer $christmasOffer): bool
    {
        return $authUser->can('ForceDelete:ChristmasOffer');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ChristmasOffer');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ChristmasOffer');
    }

    public function replicate(AuthUser $authUser, ChristmasOffer $christmasOffer): bool
    {
        return $authUser->can('Replicate:ChristmasOffer');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ChristmasOffer');
    }

}