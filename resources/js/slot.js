document.addEventListener("DOMContentLoaded", () => {
    const symbolsDefault = ["A", "B", "C", "D", "E", "F", "G", "0"];
    const spinButton = document.getElementById("spinButton");
    const autoSpinBtn = document.getElementById("autoSpinBtn");
    const autoSpinSelect = document.getElementById("autoSpinSelect");
    const spinCounter = document.getElementById("spinCounter");
    const spinCurrent = document.getElementById("spinCurrent");
    const spinTotal = document.getElementById("spinTotal");
    const enableZeroCheckbox = document.getElementById("enableZero");
    const slotGrid = document.getElementById("slotGrid");

    let totalSpins = 0;
    let currentSpin = 0;
    let isAutoSpinning = false;

    function generateSymbols() {
        const useZero = enableZeroCheckbox.checked;
        let symbolsPool = [...symbolsDefault];

        if (useZero) {
            // Jika checkbox aktif, simbol 0 akan muncul 4 kali
            symbolsPool = [
                "0",
                "0",
                "0",
                "0",
                "A",
                "B",
                "C",
                "D",
                "E",
                "F",
                "G",
            ];
        }

        return symbolsPool;
    }

    function getRandomSymbols(count = 5) {
        const symbolsPool = generateSymbols();
        const result = [];

        for (let i = 0; i < count; i++) {
            const randIndex = Math.floor(Math.random() * symbolsPool.length);
            result.push(symbolsPool[randIndex]);
        }

        return result;
    }

    function spinSlots() {
        spinButton.disabled = true;
        autoSpinBtn.disabled = true;

        const columns = slotGrid.querySelectorAll(".slot-column");

        columns.forEach((column) => {
            const slotInner = column.querySelector(".slot-inner");
            slotInner.innerHTML = "";

            const symbols = getRandomSymbols(5);
            symbols.forEach((sym) => {
                const div = document.createElement("div");
                div.className =
                    "symbol-box h-[72px] flex items-center justify-center text-2xl font-bold text-gray-700 bg-white border-b border-gray-100 transition-all duration-300";
                div.textContent = sym;
                slotInner.appendChild(div);
            });
        });

        setTimeout(() => {
            spinButton.disabled = false;
            autoSpinBtn.disabled = false;

            spinCounter.textContent = parseInt(spinCounter.textContent) + 1;
        }, 800);
    }

    function autoSpin(total) {
        if (isAutoSpinning) return;

        isAutoSpinning = true;
        totalSpins = parseInt(total);
        currentSpin = 0;
        spinTotal.textContent = totalSpins;
        spinCurrent.textContent = 0;
        spinButton.disabled = true;
        autoSpinBtn.disabled = true;

        const interval = setInterval(() => {
            if (currentSpin >= totalSpins) {
                clearInterval(interval);
                isAutoSpinning = false;
                spinButton.disabled = false;
                autoSpinBtn.disabled = false;
                return;
            }

            currentSpin++;
            spinCurrent.textContent = currentSpin;
            spinSlots();
        }, 1000);
    }

    spinButton.addEventListener("click", () => {
        if (!isAutoSpinning) spinSlots();
    });

    autoSpinBtn.addEventListener("click", () => {
        const total = autoSpinSelect.value;
        autoSpin(total);
    });
});
