<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bill;

class BillPolicy
{
    /**
     * Determine if the user can view the bill.
     */
    public function view(User $user, Bill $bill): bool
    {
        // Admin and staff can view all bills
        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        // Users can only view their own bills
        return $bill->user_id === $user->id;
    }

    /**
     * Determine if the user can update the bill.
     */
    public function update(User $user, Bill $bill): bool
    {
        // Only admin and staff can update bills
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Determine if the user can pay the bill.
     */
    public function pay(User $user, Bill $bill): bool
    {
        // Users can pay their own bills if pending
        return $bill->user_id === $user->id && $bill->status === 'pending';
    }
}

