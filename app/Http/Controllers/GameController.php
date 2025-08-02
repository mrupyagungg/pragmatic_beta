<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        return view('game');
    }

  public function spin(Request $request)
{
    $betOptions = [200,500,800,1200,1500,2000,2500,5000,10000,20000,50000,75000,100000,200000,500000,1000000];
    $symbols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', '0'];

    $balance = session('balance', 100000);
    $bet = (int) $request->input('bet');
    $enableZero = $request->input('enableZero');

    if (!in_array($bet, $betOptions)) {
        return response()->json(['error' => 'Bet tidak valid'], 400);
    }

    if ($balance < $bet) {
        return response()->json(['error' => 'Saldo tidak cukup'], 400);
    }

    $balance -= $bet;

    // Spin
    $result = [];
    if ($enableZero) {
        $result = array_fill(0, 4, '0');
        while (count($result) < 30) {
            $result[] = $symbols[array_rand($symbols)];
        }
        shuffle($result);
    } else {
        for ($i = 0; $i < 30; $i++) {
            $result[] = $symbols[array_rand($symbols)];
        }
    }

    $counts = array_count_values($result);
    $highlight = [];
    $win = 0;

    $symbolValues = [
        'A' => 500, 'B' => 700, 'C' => 1000, 'D' => 12000,
        'E' => 3000, 'F' => 5000, 'G' => 10000
    ];

    foreach ($counts as $char => $count) {
        if ($count >= 8 && $char !== '0') {
            for ($i = 0; $i < count($result); $i++) {
                if ($result[$i] === $char) {
                    $highlight[] = $i;
                }
            }
            $win = ($symbolValues[$char] ?? 0);
            break;
        }

        if ($char === '0' && $count === 4) {
            for ($i = 0; $i < count($result); $i++) {
                if ($result[$i] === '0') {
                    $highlight[] = $i;
                }
            }
            $win = $bet * 2;
        }
    }

    $balance += $win;
    session(['balance' => $balance]);

    return response()->json([
        'result' => $result,
        'highlight' => $highlight,
        'win' => $win,
        'balance' => $balance
    ]);
}

}