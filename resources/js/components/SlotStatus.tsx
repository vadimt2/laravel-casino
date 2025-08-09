interface SlotStatusProps {
    credits: number;
    bank: number;
    lastResult?: {
        credits: number;
        isWin: boolean;
        reward: number;
    };
    error?: string;
}

export function SlotStatus({ credits, bank, lastResult, error }: SlotStatusProps) {
    return (
        <div className="mt-4 text-lg">
            Credits: <b>{lastResult?.credits ?? credits}</b>
            <br />
            Bank: <b>{bank}</b>
            {error && <div className="mt-2 font-bold text-red-600">{error}</div>}
            {lastResult && (
                <div className="mt-2 text-lg">
                    {lastResult.isWin ? (
                        <span className="font-bold text-green-600">You won {lastResult.reward} credits!</span>
                    ) : (
                        <span className="font-bold text-red-600">No win, try again!</span>
                    )}
                </div>
            )}
        </div>
    );
}
