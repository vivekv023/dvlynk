<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        return $invoice->card->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->cards()->exists();
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $invoice->card->user_id === $user->id;
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $invoice->card->user_id === $user->id;
    }
}
