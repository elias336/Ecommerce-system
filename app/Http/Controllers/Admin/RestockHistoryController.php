<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestockHistoryRequest;
use App\Models\RestockHistory;

class RestockHistoryController extends Controller
{
    /**
     * Display a listing of the restock histories.
     */
    public function index()
    {
        // Eager load user relation
        $histories = RestockHistory::with('user')->latest()->paginate(10);

        // Return the index view
        return view('admin.restock_histories.index', compact('histories'));
    }

    /**
     * Show the form for creating a new restock history.
     */
    public function create()
    {
        return view('admin.restock_histories.create');
    }

    /**
     * Store a newly created restock history in storage.
     */
    public function store(RestockHistoryRequest $request)
    {
        RestockHistory::create($request->validated());

        return redirect()
            ->route('admin.restock-histories.index')
            ->with('success', 'Restock record added successfully.');
    }

    /**
     * Display the specified restock history.
     */
    public function show(RestockHistory $restockHistory)
    {
        return view('admin.restock_histories.show', compact('restockHistory'));
    }

    /**
     * Remove the specified restock history from storage.
     */
    public function destroy(RestockHistory $restockHistory)
    {
        $restockHistory->delete();

        return redirect()
            ->route('admin.restock-histories.index')
            ->with('success', 'Restock record deleted successfully.');
    }
}
