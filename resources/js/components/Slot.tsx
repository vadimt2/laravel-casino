type SlotReelProps = {
    symbol: string;
    spinning: boolean;
};

export function Slot({ symbol, spinning }: SlotReelProps) {
    return (
        <span className="flex h-16 w-16 items-center justify-center rounded border bg-white text-center shadow">
            {spinning ? <span className="animate-spin">X</span> : symbol}
        </span>
    );
}
