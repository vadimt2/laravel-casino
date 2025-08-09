import { forwardRef, useEffect, useImperativeHandle, useRef, useState } from 'react';
import { Slot } from './Slot';

type SlotBoardProps = {
    result: string[] | null;
};

type SlotBoardRef = {
    reset: () => void;
    spin: (newResult: string[]) => void;
};

const symbolIcons: Record<string, string> = {
    cherry: 'C',
    lemon: 'L',
    orange: 'O',
    watermelon: 'W',
};

const xSymbols = ['X', 'X', 'X'];

export const SlotBoard = forwardRef<SlotBoardRef, SlotBoardProps>(({ result }, ref) => {
    const [displayed, setDisplayed] = useState<string[]>(xSymbols);
    const [reelSpinning, setReelSpinning] = useState<[boolean, boolean, boolean]>([false, false, false]);
    const timers = useRef<number[]>([]);
    const lastResult = useRef<string | null>(null);
    const isFirstRender = useRef<boolean>(true);

    const clearAllTimers = () => {
        timers.current.forEach(clearTimeout);
        timers.current = [];
    };

    const reset = () => {
        clearAllTimers();
        setDisplayed(xSymbols);
        setReelSpinning([false, false, false]);
        lastResult.current = null;
    };

    const spin = (newResult: string[]) => {
        clearAllTimers();
        setDisplayed(xSymbols);
        setReelSpinning([true, true, true]);

        newResult.forEach((sym, idx) => {
            const id = window.setTimeout(
                () => {
                    setDisplayed((prev) => {
                        const next = [...prev];
                        next[idx] = symbolIcons[sym] ?? sym;
                        return next;
                    });
                    setReelSpinning((prev) => {
                        const next = [...prev] as [boolean, boolean, boolean];
                        next[idx] = false;
                        return next;
                    });
                },
                (idx + 1) * 1000,
            );

            timers.current.push(id);
        });
    };

    useImperativeHandle(ref, () => ({ reset, spin }));

    useEffect(() => {
        if (!result) {
            reset();
            return;
        }

        const resultKey = result.join('|');

        if (isFirstRender.current) {
            isFirstRender.current = false;
            lastResult.current = resultKey;
            return;
        }

        if (lastResult.current !== resultKey) {
            lastResult.current = resultKey;
            spin(result);
        }
    }, [result]);

    useEffect(() => clearAllTimers, []);

    return (
        <div className="flex gap-4 text-5xl">
            {displayed.map((sym, i) => (
                <Slot key={i} symbol={sym} spinning={reelSpinning[i]} />
            ))}
        </div>
    );
});
