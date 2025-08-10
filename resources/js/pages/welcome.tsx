import { SlotMachine } from '@/components/SlotMachine';
import { SlotMachinePageProps } from '@/types';
import { usePage } from '@inertiajs/react';

export default function Welcome() {
    const { credits, bank, lastResult, error } = usePage<SlotMachinePageProps>().props;

    return (
        <SlotMachine
            credits={credits}
            bank={bank}
            lastResult={lastResult}
            error={error}
        />
    );
}
