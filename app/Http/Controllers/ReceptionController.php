<?php

namespace App\Http\Controllers;

use App\Models\Reception;
use App\Models\Virement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ReceptionController extends Controller
{
    /**
     * Display a listing of receptions.
     */
    public function index(Request $request)
    {
        $query = Reception::with('virement.user')->latest();
        
        // Filter by virement
        if ($request->filled('virement_id')) {
            $query->where('virement_id', $request->virement_id);
        }
        
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $receptions = $query->paginate(15);
        $virements = Virement::with('user')->where('status', 'en attente')->get();
        
        return view('receptions.index', compact('receptions', 'virements'));
    }

    /**
     * Show the form for creating a new reception.
     */
    public function create()
    {
        $virements = Virement::with('user')->where('status', 'en attente')->get();
        
        // Check if there are any virements with status 'en attente'
        if ($virements->isEmpty()) {
            return redirect()->route('receptions.index')
                ->with('error', 'Aucun virement ou tous les virements sont déjà réceptionnés.');
        }
        
        return view('receptions.create', compact('virements'));
    }
    
    /**
     * Show the form for creating a new reception from a specific virement.
     */
    public function createFromVirement($virement_id)
    {
        $virement = Virement::with('user')->where('id', $virement_id)
            ->where('status', 'en attente')
            ->first();
        
        // Check if virement exists and is still 'en attente'
        if (!$virement) {
            return redirect()->route('virements.index')
                ->with('error', 'Ce virement n\'existe pas ou a déjà été réceptionné.');
        }
        
        $virements = collect([$virement]); // Pass only this virement
        
        return view('receptions.create', compact('virements', 'virement'));
    }

    /**
     * Store a newly created reception in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'virement_id' => 'required|exists:virements,id',
            'montant_usd' => 'required|numeric|min:0',
            'taux_rmb' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Calculate montant_rmb = montant_usd * taux_rmb
            $montant_rmb = $request->montant_usd * $request->taux_rmb;
            
            $reception = Reception::create([
                'virement_id' => $request->virement_id,
                'montant_usd' => $request->montant_usd,
                'taux_rmb' => $request->taux_rmb,
                'montant_rmb' => $montant_rmb,
            ]);
            
            // Update virement status to 'refusé' (or 'réceptionné')
            $virement = Virement::find($request->virement_id);
            $virement->update(['status' => 'accepted']);
            
            DB::commit();
            
            return redirect()->route('receptions.index')
                ->with('success', 'Réception créée avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified reception.
     */
    public function show($id)
    {
        $reception = Reception::with('virement.user')->findOrFail($id);
        return view('receptions.show', compact('reception'));
    }

    /**
     * Show the form for editing the specified reception.
     */
    public function edit($id)
    {
        $reception = Reception::findOrFail($id);
        $virements = Virement::with('user')->get();
        return view('receptions.edit', compact('reception', 'virements'));
    }

    /**
     * Update the specified reception in storage.
     */
    public function update(Request $request, $id)
    {
        $reception = Reception::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'virement_id' => 'required|exists:virements,id',
            'montant_usd' => 'required|numeric|min:0',
            'taux_rmb' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Calculate montant_rmb = montant_usd * taux_rmb
            $montant_rmb = $request->montant_usd * $request->taux_rmb;
            
            $reception->update([
                'virement_id' => $request->virement_id,
                'montant_usd' => $request->montant_usd,
                'taux_rmb' => $request->taux_rmb,
                'montant_rmb' => $montant_rmb,
            ]);
            
            DB::commit();
            
            return redirect()->route('receptions.index')
                ->with('success', 'Réception mise à jour avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified reception from storage.
     */
    public function destroy($id)
    {
        try {
            $reception = Reception::findOrFail($id);
            $virement_id = $reception->virement_id;
            
            // Restore virement status back to 'en attente'
            $virement = Virement::find($virement_id);
            if ($virement) {
                $virement->update(['status' => 'en attente']);
            }
            
            $reception->delete();
            
            return redirect()->route('receptions.index')
                ->with('success', 'Réception supprimée avec succès. Le virement est à nouveau disponible.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
    
    /**
     * Bulk delete receptions
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reception_ids' => 'required|array',
            'reception_ids.*' => 'exists:receptions,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Données invalides'], 422);
        }
        
        try {
            // Get virement IDs before deleting receptions
            $receptions = Reception::whereIn('id', $request->reception_ids)->get();
            $virementIds = $receptions->pluck('virement_id');
            
            // Delete receptions
            Reception::whereIn('id', $request->reception_ids)->delete();
            
            // Restore virement status back to 'en attente'
            Virement::whereIn('id', $virementIds)->update(['status' => 'en attente']);
            
            return response()->json([
                'success' => true,
                'message' => count($request->reception_ids) . ' réception(s) supprimée(s) avec succès. Les virements sont à nouveau disponibles.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get virement details via AJAX
     */
    public function getVirementDetails($id)
    {
        $virement = Virement::with('user')->find($id);
        if ($virement) {
            return response()->json([
                'success' => true,
                'montant_usd' => $virement->montantUSD,
                'user_name' => $virement->user->name ?? 'N/A'
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Virement non trouvé'], 404);
    }
}