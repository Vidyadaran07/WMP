<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Quotation;

class QuotationPolicy
{
    /**
     * Determine if the user can view the quotation.
     */
    public function view(User $user, Quotation $quotation): bool
    {
        // Admin and staff can view all quotations
        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        // Users can only view their own quotations
        return $quotation->user_id === $user->id;
    }

    /**
     * Determine if the user can update the quotation.
     */
    public function update(User $user, Quotation $quotation): bool
    {
        // Only admin and staff can update quotations
        return $user->isAdmin() || $user->isStaff();
    }
}

