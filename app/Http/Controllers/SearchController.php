<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return response()->json([]);
        }

        $results = Medicine::with(['category', 'manufacturer'])
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('generic_name', 'LIKE', "%{$query}%")
            ->where('status', 'active')
            ->limit(10)
            ->get();

        return response()->json($results);
    }

    public function index(Request $request)
    {
        $query = $request->get('q');
        $medicines = Medicine::with(['category', 'manufacturer'])
            ->when($query, function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('generic_name', 'LIKE', "%{$query}%");
            })
            ->where('status', 'active')
            ->paginate(12);

        return view('search.results', compact('medicines', 'query'));
    }
}
