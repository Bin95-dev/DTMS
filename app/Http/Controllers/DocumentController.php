<?php

namespace App\Http\Controllers;

use Milon\Barcode\Facades\DNS1DFacade;
use App\Models\Document;
use App\Models\Incoming;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10); // Default to 10 items per page
    $documents = Document::paginate($perPage);

    $start = ($documents->currentPage() - 1) * $documents->perPage() + 1;
    $end = min($start + $documents->count() - 1, $documents->total());
    $totalEntries = $documents->total();

     // Count total documents for the badge
     $documentCount = Document::count();

    if ($request->ajax()) {
        return response()->json([
            'data' => view('documents._table', compact('documents'))->render(),
            'pagination' => view('documents._pagination', compact('documents', 'perPage'))->render(),
            'start' => $start,
            'end' => $end,
            'totalEntries' => $totalEntries,
            'perPage' => $perPage,
        ]);
    }

    return view('documents.index', compact('documents', 'start', 'end', 'totalEntries', 'perPage', 'documentCount'));
      
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('documents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'requisitioner' => 'required',
            'title' => 'required',
            'content' => 'required',
            'type' => 'required',
            'remarks' => 'nullable',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048', // Allowed file types
        ]);
    
        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('documents', 'public'); // Saves in storage/app/public/documents
            // Get the file extension
        $fileExtension = strtolower($file->getClientOriginalExtension());

        // Assign 'pdf' if it's a PDF, otherwise 'image'
        $fileType = ($fileExtension === 'pdf') ? 'pdf' : 'image';

        // Save the document
        Document::create([
            'requisitioner' => $request->requisitioner,
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'remarks' => $request->remarks,
            'file_path' => $filePath,
            'file_type' => $fileType,
        ]);

        return redirect()->back()->with('success', 'Document uploaded successfully!');
    }

    return redirect()->back()->with('error', 'Failed to upload document.');
}
    //     // Validate the request data
    //     $validatedData = $request->validate([
    //         'requisitioner' => 'required|string|max:255',
    //         'title' => 'nullable|string|max:255',
    //         'content' => 'required|string|max:255',
    //         'type' => 'required|string|max:255',
    //         //'remarks' => 'required|string|max:255',
    //     ]);

    //     $documents = new Document([
    //         'requisitioner' => $request->get('requisitioner'),
    //         'title' => $request->get('title'),
    //         'content' => $request->get('content'),
    //         'type' => $request->get('type'),
    //         'remarks' => $request->get('remarks') ?? '', // Handle null value
    //     ]);
    
    //     $documents->save();
    
    //     return redirect()->route('documents.index')->with('success', 'Document created successfully.');
    
    // }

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
        $documents = Document::findOrFail($id);
        $documents ->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted successfully.');
    
    }
    public function forward(Request $request, $id)
{
    try {
        // Debugging: Check if request data is received
        Log::info('Request Data:', $request->all());

        // Retrieve the document
        $document = Document::findOrFail($id);

        // Create a new incoming record
        $incoming = Incoming::create([
            'requisitioner' => $document->requisitioner,
            'title' => $document->title,
            'content' => $document->content,
            'type' => $request->type,  
            'remarks' => $request->remarks ?? $document->remarks,
            'forwarded_by' => auth()->user()->name ?? 'System', 
            'forwarded_date' => now(),
        ]);

        // Log success
        Log::info('Created Incoming Record:', $incoming->toArray());

        // Delete the original document
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document forwarded successfully.');
    } 
    catch (\Exception $e) {
        Log::error('Error Forwarding Document:', ['error' => $e->getMessage()]);
        return redirect()->route('documents.index')->with('error', 'Failed to forward document.');
    }
}

    public function printBarcode($id)
    {
        
        $documents = Document::findOrFail($id);

        // Generate barcode image
        $barcode = DNS1DFacade::getBarcodePNG($documents->id, 'C128');

        return view('documents.print_barcode', [
        'documents' => $documents,
        'barcodeImage' => $barcode,
    ]);
    }
    public function getData($id)
{
    $document = Document::find($id);
    
    if ($document) {
        return response()->json($document);
    }

    return response()->json(['error' => 'Document not found'], 404);
}
}
