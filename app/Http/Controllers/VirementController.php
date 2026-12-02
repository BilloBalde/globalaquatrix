<?php

namespace App\Http\Controllers;

use App\Models\Virement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VirementsExport;

class VirementController extends Controller
{
    /**
     * Display a listing of virements.
     */
    public function index(Request $request)
    {
        $query = Virement::with('user')->latest();
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $virements = $query->paginate(15);
        
        // For filter dropdowns
        $users = \App\Models\User::all();
        
        return view('virements.index', compact('virements', 'users'));
    }

    /**
     * Show the form for creating a new virement.
     */
    public function create()
    {
        $users = \App\Models\User::all();
        return view('virements.create', compact('users'));
    }

    /**
     * Store a newly created virement in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'montantFG' => 'required|numeric|min:0',
            'frais' => 'required|numeric|min:0',
            'taux' => 'required|numeric|min:0',
            'status' => 'required|in:en attente,accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Calculate montantUSD = montantFG / taux
            $montantUSD = $request->montantFG / $request->taux;
            
            Virement::create([
                'user_id' => $request->user_id,
                'montantFG' => $request->montantFG,
                'frais' => $request->frais,
                'taux' => $request->taux,
                'montantUSD' => $montantUSD,
                'status' => $request->status,
            ]);
            
            DB::commit();
            
            return redirect()->route('virements.index')
                ->with('success', 'Virement créé avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified virement.
     */
    public function show($id)
    {
        $virement = Virement::with('user')->findOrFail($id);
        return view('virements.show', compact('virement'));
    }

    /**
     * Show the form for editing the specified virement.
     */
    public function edit($id)
    {
        $virement = Virement::findOrFail($id);
        $users = \App\Models\User::all();
        return view('virements.edit', compact('virement', 'users'));
    }

    /**
     * Update the specified virement in storage.
     */
    public function update(Request $request, $id)
    {
        $virement = Virement::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'montantFG' => 'required|numeric|min:0',
            'frais' => 'required|numeric|min:0',
            'taux' => 'required|numeric|min:0',
            'status' => 'required|in:en attente,accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Calculate montantUSD = montantFG / taux
            $montantUSD = $request->montantFG / $request->taux;
            
            $virement->update([
                'user_id' => $request->user_id,
                'montantFG' => $request->montantFG,
                'frais' => $request->frais,
                'taux' => $request->taux,
                'montantUSD' => $montantUSD,
                'status' => $request->status,
            ]);
            
            DB::commit();
            
            return redirect()->route('virements.index')
                ->with('success', 'Virement mis à jour avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified virement from storage.
     */
    public function destroy($id)
    {
        try {
            $virement = Virement::findOrFail($id);
            $virement->delete();
            
            return redirect()->route('virements.index')
                ->with('success', 'Virement supprimé avec succès');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
    
    /**
     * Bulk delete virements
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'virement_ids' => 'required|array',
            'virement_ids.*' => 'exists:virements,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Données invalides'], 422);
        }
        
        try {
            Virement::whereIn('id', $request->virement_ids)->delete();
            
            return response()->json([
                'success' => true,
                'message' => count($request->virement_ids) . ' virement(s) supprimé(s) avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Export virements to Excel
     */
    public function exportExcel()
    {
        return Excel::download(new VirementsExport, 'virements_' . date('Y-m-d') . '.xlsx');
    }
    
    /**
     * Export virements to PDF
     */
    public function exportPdf()
    {
        $virements = Virement::with('user')->latest()->get();
        $pdf = Pdf::loadView('virements.pdf', compact('virements'));
        return $pdf->download('virements_' . date('Y-m-d') . '.pdf');
    }
}