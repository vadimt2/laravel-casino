import { SlotMachinePageProps } from '@/types';
import { useForm } from '@inertiajs/react';
import { useState } from 'react';
import { SlotBoard } from './SlotBoard';
import { SlotControls } from './SlotControls';
import { SlotStatus } from './SlotStatus';

export function SlotMachine({ credits, bank, lastResult, error }: SlotMachinePageProps) {
    const rollForm = useForm();
    const cashForm = useForm();
    const clearForm = useForm();

    const [isRolling, setIsRolling] = useState(false);

    const handleRoll = () => {
        if (isRolling || credits < 1) return;
        setIsRolling(true);

        rollForm.post(route('slot-machine.roll'), {
            onSuccess: () => {
                setTimeout(() => setIsRolling(false), 3000);
            },
            onError: () => setIsRolling(false),
        });
    };

    const handleCashOut = () => cashForm.post(route('slot-machine.cash-out'));
    const handleClearSession = () => clearForm.post(route('slot-machine.clear-session'));

    return (
        <div className="mx-auto flex max-w-lg flex-col items-center gap-6 p-6">
            <h2 className="text-2xl font-bold">Slot Machine</h2>

            <SlotBoard result={lastResult?.roll} />

            <SlotControls
                onRoll={handleRoll}
                onCashOut={handleCashOut}
                onClearSession={handleClearSession}
                spinning={isRolling}
                credits={lastResult?.credits ?? credits}
                sessionActive={true}
            />

            <SlotStatus credits={lastResult?.credits ?? credits} bank={bank} lastResult={lastResult ?? undefined} error={error} />
        </div>
    );
}
