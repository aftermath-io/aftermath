<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LegalContactRequest;
use App\Mail\LegalContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class LegalContactController extends Controller
{
    public function store(LegalContactRequest $request): RedirectResponse
    {
        Mail::to(config('legal.email'))->send(new LegalContactMessage(
            name: $request->string('name')->toString(),
            email: $request->string('email')->toString(),
            message: $request->string('message')->toString(),
        ));

        return to_route('imprint')->with('status', 'Ihre Nachricht wurde gesendet.');
    }
}
