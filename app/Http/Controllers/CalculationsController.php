<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\GradeAlternativeCriteria as Grade;
use Illuminate\Support\Collection;

class CalculationsController extends Controller
{
    public function index()
    {
        $criteria = Criteria::where('user_id', auth()->user()->id)->get();
        $alternatives = Alternative::where('user_id', auth()->user()->id)->get();

        if (count($criteria) == 0 || count($alternatives) == 0) {
            return view('modal.calculationModal.noCalculationModal');
        }

        $decisionMatrix = $this->getDecisionMatrix($alternatives);
        $preferenceMatrix = $this->calculatePreferenceMatrix($decisionMatrix, $criteria);
        $flows = $this->calculateFlows($preferenceMatrix);
        $pairwiseDiff = $this->getPairwiseDifferencePerCriteria($decisionMatrix, $alternatives, $criteria);
        $pairwisePreference = $this->getPairwisePreferenceMatrix($decisionMatrix, $criteria);

        return view('calculation', compact(
            'decisionMatrix',
            'preferenceMatrix',
            'flows',
            'criteria',
            'alternatives',
            'pairwiseDiff',
            'pairwisePreference'
        ));
    }

    public function getDecisionMatrix($alternatives)
    {
        $matrix = [];
        foreach ($alternatives as $alternative) {
            $GradesData = Grade::where('alternative_id', $alternative->id)
                ->orderBy('criteria_id', 'asc')
                ->get();

            $temp = [];
            foreach ($GradesData as $Gradedata) {
                array_push($temp, $Gradedata->grade);
            }
            array_push($matrix, $temp);
        }
        return $matrix;
    }

    // Fungsi perhitungan matriks preferensi agregat tanpa bobot (rata-rata)
    public function calculatePreferenceMatrix($decisionMatrix, $criteria)
    {
        $n = count($decisionMatrix); // jumlah alternatif
        $m = count($criteria);       // jumlah kriteria
        $prefMatrix = array_fill(0, $n, array_fill(0, $n, 0));

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) continue;
                $preferenceSum = 0;

                for ($k = 0; $k < $m; $k++) {
                    $diff = $decisionMatrix[$i][$k] - $decisionMatrix[$j][$k];

                    if ($criteria[$k]->benefited) {
                        $pref = $diff > 0 ? 1 : 0;
                    } else {
                        $pref = $diff < 0 ? 1 : 0;
                    }

                    $preferenceSum += $pref; // tanpa bobot
                }

                // rata-rata preferensi antar kriteria
                $prefMatrix[$i][$j] = $preferenceSum / $m;
            }
        }

        return $prefMatrix;
    }

    public function calculateFlows($prefMatrix)
    {
        $n = count($prefMatrix);
        $leaving = [];
        $entering = [];
        $net = [];

        for ($i = 0; $i < $n; $i++) {
            $leave = array_sum($prefMatrix[$i]) / ($n - 1);
            $enter = 0;
            for ($j = 0; $j < $n; $j++) {
                $enter += $prefMatrix[$j][$i];
            }
            $enter /= ($n - 1);

            $leaving[] = round($leave, 4);
            $entering[] = round($enter, 4);
            $net[] = round($leave - $enter, 4);
        }

        return [
            'leaving' => $leaving,
            'entering' => $entering,
            'net' => $net
        ];
    }

    // 🔍 Tabel selisih antar alternatif untuk setiap kriteria
    public function getPairwiseDifferencePerCriteria($decisionMatrix, $alternatives, $criteria)
    {
        $result = [];

        foreach ($criteria as $k => $criterion) {
            $matrix = [];
            foreach ($alternatives as $i => $alt_i) {
                foreach ($alternatives as $j => $alt_j) {
                    if ($i === $j) {
                        $matrix[$i][$j] = '–';
                    } else {
                        $diff = $decisionMatrix[$i][$k] - $decisionMatrix[$j][$k];
                        $sign = $diff > 0 ? '+' : ($diff < 0 ? '' : '');
                        $matrix[$i][$j] = $sign . $diff;
                    }
                }
            }
            $result[] = [
                'criteria_name' => $criterion->name,
                'matrix' => $matrix,
            ];
        }

        return $result;
    }

    // ✅ Preferensi 0/1 per kriteria
    public function getPairwisePreferenceMatrix($decisionMatrix, $criteria)
    {
        $result = [];

        foreach ($criteria as $k => $criterion) {
            $matrix = [];
            $n = count($decisionMatrix);

            for ($i = 0; $i < $n; $i++) {
                $row = [];
                for ($j = 0; $j < $n; $j++) {
                    if ($i === $j) {
                        $row[] = '–';
                        continue;
                    }

                    $diff = $decisionMatrix[$i][$k] - $decisionMatrix[$j][$k];
                    $pref = $criterion->benefited
                        ? ($diff > 0 ? 1 : 0)
                        : ($diff < 0 ? 1 : 0);

                    $row[] = $pref;
                }
                $matrix[] = $row;
            }

            $result[] = [
                'criteria_name' => $criterion->name,
                'matrix' => $matrix
            ];
        }

        return $result;
    }
}
