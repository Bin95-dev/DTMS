<?php

namespace App\Http\Controllers;

use Milon\Barcode\Facades\DNS1DFacade;
use App\Models\Incoming;
use Illuminate\Http\Request;

class IncomingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10); // Default to 10 items per page
    $incoming = Incoming::paginate($perPage);

    $start = ($incoming->currentPage() - 1) * $incoming->perPage() + 1;
    $end = min($start + $incoming->count() - 1, $incoming->total());
    $totalEntries = $incoming->total();

    // Count total documents for the badge
    $incomingCount = Incoming::count();

    if ($request->ajax()) {
        return response()->json([
            'data' => view('incoming._table', compact('incoming'))->render(),
            'pagination' => view('incoming._pagination', compact('incoming', 'perPage'))->render(),
            'start' => $start,
            'end' => $end,
            'totalEntries' => $totalEntries,
            'perPage' => $perPage,
        ]);
    }

    return view('incoming.index', compact('incoming', 'start', 'end', 'totalEntries', 'perPage', 'incomingCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $incoming = Incoming::findOrFail($id);
        $incoming ->delete();

        return redirect()->route('incoming.index')->with('success', 'Document deleted successfully.');
    
    }
}
