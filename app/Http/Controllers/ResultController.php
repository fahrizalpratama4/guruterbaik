<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Http\Controllers\CalculationsController;

class ResultController extends Controller
{
    public function index()
    {
        $calculatioObj = new CalculationsController;
        $alternatives = Alternative::where('user_id', auth()->user()->id)->get();
        $criteria = Criteria::where('user_id', auth()->user()->id)->get();

        if (count($criteria) == 0 || count($alternatives) == 0) {
            return view('modal.calculationModal.noCalculationModal');
        }

        $decisionMatrix = $calculatioObj->getDecisionMatrix($alternatives);
        $preferenceMatrix = $calculatioObj->calculatePreferenceMatrix($decisionMatrix, $criteria);
        $flows = $calculatioObj->calculateFlows($preferenceMatrix);

        // Gabungkan data alternatif dengan Net Flow
        $ranked = [];
        foreach ($flows['net'] as $i => $net) {
            $ranked[] = (object) [
                'id' => $alternatives[$i]->id,
                'code' => 'A' . ($i + 1),
                'name' => $alternatives[$i]->name,
                'leaving' => $flows['leaving'][$i],
                'entering' => $flows['entering'][$i],
                'net' => $net,
                
            ];
        }

        // Urutkan berdasarkan net flow secara descending
        $sortedResults = collect($ranked)->sortByDesc('net')->values();

        // Tambahkan ranking
        foreach ($sortedResults as $index => $item) {
            $item->rank = $index + 1;
        }

        return view('result', compact('sortedResults'));
    }
}
