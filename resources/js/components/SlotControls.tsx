type SlotControlsProps = {
    onRoll: () => void;
    onCashOut: () => void;
    onClearSession: () => void;
    spinning: boolean;
    credits: number;
    sessionActive: boolean;
};

export function SlotControls({ onRoll, onCashOut, onClearSession, spinning, credits, sessionActive }: SlotControlsProps) {
    return (
        <div>
            <button className="btn btn-primary" onClick={onRoll} disabled={spinning || !sessionActive || credits < 1}>
                {spinning ? 'Spinning' : 'Roll'}
            </button>
            <button className="btn btn-secondary ml-4" onClick={onCashOut} disabled={!sessionActive || spinning || credits < 1}>
                Cash Out
            </button>
            <button className="btn btn-secondary ml-4" onClick={onClearSession}>
                Start New Game
            </button>
        </div>
    );
}
