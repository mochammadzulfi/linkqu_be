<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Person;
use Illuminate\Support\Facades\Validator;

class PersonController extends Controller
{

    public function store(Request $request)
    {
        $input = strtoupper(trim($request->input('text')));

        [$name, $age, $city] = $this->parseInput($input);

        $capitals = config('capitals');
        if (isset($capitals[$city])) {
            $city .= ' ' . $capitals[$city];
        }

        DB::table('people')->insert([
            'name' => str_pad(substr($name, 0, 30), 30),
            'age'  => str_pad(substr($age, 0, 3), 3, ' ', STR_PAD_LEFT),
            'city' => str_pad(substr($city, 0, 20), 20),
        ]);

        return response()->json([
            'message' => 'Data saved'
        ]);
    }

    private function parseInput(string $s): array
    {
        $i = strlen($s) - 1; // loop dari kanan melalu panjang string
        $result = ['', '', '']; // [city, age, name]
        $state = 0; // 0=city, 1=age, 2=name
        $ageDigits = ''; // angka umur
        $word = ''; // buffer kata city

        while ($i >= 0) {
            $ch = $s[$i];

            // city
            if ($state === 0) {
                if ($ch === ' ') {
                    if ($word !== '') {
                        $result[0] = $word . ($result[0] ? ' ' . $result[0] : '');
                        $word = '';
                    }
                    $state = 1; // pindah ke age
                } else {
                    $word = $ch . $word;
                }
            }

            // age
            elseif ($state === 1) {
                if ($ch >= '0' && $ch <= '9') {
                    $ageDigits = $ch . $ageDigits;
                } elseif ($ageDigits !== '') {
                    $result[1] = $ageDigits;
                    $state = 2; // pindah ke name
                }
            }

            // name
            else {
                $result[2] = $ch . $result[2];
            }

            $i--;
        }

        // city satu kata
        if ($word !== '' && $result[0] === '') {
            $result[0] = $word;
        }

        return [
            trim($result[2]), // name
            $result[1],       // age
            trim($result[0])  // city
        ];
    }
    
}
