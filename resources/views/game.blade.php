<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Game Slot Bonanza') }}
        </h2>
    </x-slot>

    <div class="py-12 text-center">
        <h1 class="text-3xl font-bold mb-4">🎰 Slot Bonanza 🎰</h1>
        <p class="mb-6 text-gray-600">Tekan tombol spin untuk memutar slot.</p>

        <div class="max-w-4xl mx-auto grid grid-cols-6 gap-3 mb-6" id="slotGrid">
            @php
                $symbols = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
            @endphp
            @for ($col = 0; $col < 6; $col++)
                <div
                    class="slot-column relative overflow-hidden h-[360px] w-full border border-gray-300 rounded shadow bg-gradient-to-b from-white to-gray-100">
                    <div class="slot-inner transform translate-y-0 transition-transform duration-700 ease-in-out">
                        @for ($row = 0; $row < 5; $row++)
                            <div
                                class="symbol-box h-[72px] flex items-center justify-center text-2xl font-bold text-gray-700 bg-white border-b border-gray-100 transition-all duration-300">
                                {{ $symbols[array_rand($symbols)] }}
                            </div>
                        @endfor
                    </div>
                </div>
            @endfor
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" id="enableZero" class="form-checkbox h-5 w-5 text-red-600">
                <span class="ml-2 text-gray-700 font-medium">Aktifkan angka 0 (muncul 4x)</span>
            </label>
        </div>

        <div class="space-x-3 mb-6">
            <button id="spinButton"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow transition-all duration-300">
                🎯 SPIN
            </button>
            <button class="auto-spin bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded shadow"
                data-count="5">Auto Spin 5x</button>
            <button class="auto-spin bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded shadow"
                data-count="10">Auto Spin 10x</button>
            <button class="auto-spin bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded shadow"
                data-count="20">Auto Spin 20x</button>
        </div>
        <div class="mt-4 text-gray-700 font-semibold">
            Total Spin: <span id="spinCounter">0</span><br>
            Auto Spin: <span id="spinCurrent">0</span> dari <span id="spinTotal">0</span>
        </div>

    </div>

    <style>
        .highlight {
            border: 3px solid #facc15;
            box-shadow: 0 0 10px 4px #fde68a;
            border-radius: 8px;
        }

        .highlight-red {
            border: 3px solid #ef4444;
            box-shadow: 0 0 10px 4px #fecaca;
            border-radius: 8px;
        }
    </style>

    <script>
        const spinButton = document.getElementById('spinButton');
        const enableZero = document.getElementById('enableZero');
        const columns = document.querySelectorAll('.slot-column');
        const autoButtons = document.querySelectorAll('.auto-spin');

        const spinCounterEl = document.getElementById('spinCounter'); // Semua spin
        const spinCurrentEl = document.getElementById('spinCurrent'); // Auto spin berjalan
        const spinTotalEl = document.getElementById('spinTotal'); // Target auto spin

        const baseSymbols = ['A', 'A', 'B', 'B', 'C', 'C', 'D', 'D', 'E', 'F', 'G'];

        let totalSpin = 0;
        let currentAuto = 0;
        let totalAuto = 0;
        let inAutoSpin = false;

        function updateSpinCounters() {
            spinCounterEl.textContent = totalSpin;
            spinCurrentEl.textContent = inAutoSpin ? currentAuto : 0;
            spinTotalEl.textContent = inAutoSpin ? totalAuto : 0;
        }

        function doSpin(callback) {
            spinButton.disabled = true;
            autoButtons.forEach(btn => btn.disabled = true);
            spinButton.textContent = '⏳ Spinning...';

            document.querySelectorAll('.symbol-box').forEach(box => {
                box.classList.remove('highlight', 'highlight-red');
            });

            const shouldEnableZero = enableZero.checked;
            let allSymbols = [];

            if (shouldEnableZero) {
                const guaranteedZero = Array(4).fill('0');
                const remainingSymbols = [];

                while (guaranteedZero.length + remainingSymbols.length < 30) {
                    const symbol = baseSymbols[Math.floor(Math.random() * baseSymbols.length)];
                    remainingSymbols.push(symbol);
                }

                allSymbols = guaranteedZero.concat(remainingSymbols);
                allSymbols.sort(() => Math.random() - 0.5);
            } else {
                for (let i = 0; i < 30; i++) {
                    const symbol = baseSymbols[Math.floor(Math.random() * baseSymbols.length)];
                    allSymbols.push(symbol);
                }
            }

            let symbolIndex = 0;
            columns.forEach((column, index) => {
                const inner = column.querySelector('.slot-inner');
                const newContent = Array.from({
                    length: 5
                }, () => {
                    const symbol = allSymbols[symbolIndex++];
                    return `<div class="symbol-box h-[72px] flex items-center justify-center text-2xl font-bold text-gray-700 bg-white border-b border-gray-100 transition-all duration-300">${symbol}</div>`;
                }).join('');

                inner.innerHTML = newContent;
                inner.style.transition = 'none';
                inner.style.transform = 'translateY(-100%)';

                setTimeout(() => {
                    inner.style.transition = 'transform 0.8s ease-in-out';
                    inner.style.transform = 'translateY(0)';
                }, 100 + index * 150);
            });

            setTimeout(() => {
                const allBoxes = document.querySelectorAll('.symbol-box');
                const countMap = {};
                const symbolIndexes = {};

                allSymbols.forEach((sym, idx) => {
                    countMap[sym] = (countMap[sym] || 0) + 1;
                    if (!symbolIndexes[sym]) symbolIndexes[sym] = [];
                    symbolIndexes[sym].push(idx);
                });

                const highlightSymbols = Object.keys(countMap).filter(k => countMap[k] === 8);
                const highlightZero = countMap['0'] === 4 ? symbolIndexes['0'] : [];

                allBoxes.forEach((box, i) => {
                    const symbol = box.textContent.trim();
                    if (highlightSymbols.includes(symbol)) {
                        box.classList.add('highlight');
                    }
                    if (highlightZero.includes(i)) {
                        box.classList.add('highlight-red');
                    }
                });

                totalSpin++;
                updateSpinCounters();

                if (highlightSymbols.length > 0) {
                    console.log('🎉 Menang! Simbol 8x:', highlightSymbols.join(', '));
                    // Tambahan spin otomatis karena menang
                    setTimeout(() => {
                        doSpin(callback);
                    }, 1000);
                    return;
                }

                spinButton.disabled = false;
                autoButtons.forEach(btn => btn.disabled = false);
                spinButton.textContent = '🎯 SPIN';

                if (callback) callback();

            }, 1800);
        }

        // Manual Spin
        spinButton.addEventListener('click', () => {
            inAutoSpin = false;
            currentAuto = 0;
            totalAuto = 0;
            updateSpinCounters();
            doSpin();
        });

        // Auto Spin Buttons
        autoButtons.forEach(button => {
            button.addEventListener('click', () => {
                const spins = parseInt(button.dataset.count);
                let completed = 0;
                currentAuto = 0;
                totalAuto = spins;
                inAutoSpin = true;
                updateSpinCounters();

                const autoSpin = () => {
                    if (completed < totalAuto) {
                        currentAuto = completed + 1;
                        updateSpinCounters();
                        doSpin(() => {
                            completed++;
                            setTimeout(autoSpin, 1000);
                        });
                    } else {
                        // Selesai auto spin
                        inAutoSpin = false;
                        currentAuto = 0;
                        totalAuto = 0;
                        updateSpinCounters();
                    }
                };

                autoSpin();
            });
        });
    </script>

</x-app-layout>
