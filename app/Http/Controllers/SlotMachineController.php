<?php

namespace App\Http\Controllers;

use App\Interfaces\Services\SlotMachineServiceInterface;
use Illuminate\Http\Request;

class SlotMachineController extends Controller
{
    public function __construct(private readonly SlotMachineServiceInterface $slotMachineService)
    {
    }

    public function createSession()
    {
        $session = $this->slotMachineService->createSession();

        return response()->json([
            'token' => $session->token,
            'credits' => $session->credits,
            'bank' => $session->bank,
        ]);
    }

    public function roll(Request $request)
    {
        $session = $request->attributes->get('gameSession');

        $result = $this->slotMachineService->roll($session);

        return response()->json($result);
    }

    public function cashOut(Request $request)
    {
        $session = $request->attributes->get('gameSession');

        $result = $this->slotMachineService->cashOut($session);

        return response()->json($result);
    }
}