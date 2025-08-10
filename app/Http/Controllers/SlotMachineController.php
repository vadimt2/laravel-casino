<?php

namespace App\Http\Controllers;

use App\Interfaces\Services\SlotMachineServiceInterface;
use Inertia\Inertia;

class SlotMachineController extends Controller
{
    public function __construct(private readonly SlotMachineServiceInterface $service)
    {
    }

    public function show()
    {
        $state = $this->service->state();
        return Inertia::render('welcome', [
            'credits' => $state->credits,
            'bank' => $state->bank,
            'lastResult' => $state->lastResult,
        ]);
    }

    public function roll()
    {
        $this->service->roll();
        return redirect()->route('home');
    }

    public function cashOut()
    {
        $this->service->cashOut();
        return redirect()->route('home');
    }

    public function clearSession() 
    {
        $this->service->clearSession();

        return redirect()->route('home');
    }
}
