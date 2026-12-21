<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('registrations.create');
    }

    public function store(StoreRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['email'] = Str::lower(trim($data['email']));

        Registration::create($data);

        return redirect()
            ->route('registration.create')
            ->with('success', 'Your registration has been received successfully.');
    }
}
