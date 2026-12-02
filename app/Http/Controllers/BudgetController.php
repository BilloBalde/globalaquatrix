<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BudgetController extends Controller
{
    /**
     * Display a listing of budgets.
     */
    public function index(Request $request)
    {
        $query = Budget::with('user')->latest();
        
        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        // Filter by amount range
        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', $request->amount_min);
        }
        
        if ($request->filled('amount_max')) {
            $query->where('amount', '<=', $request->amount_max);
        }
        
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $budgets = $query->paginate(15);
        $users = User::all();
        $totalBudget = Budget::sum('amount');
        
        return view('budgets.index', compact('budgets', 'users', 'totalBudget'));
    }

    /**
     * Show the form for creating a new budget.
     */
    public function create()
    {
        $users = User::all();
        return view('budgets.create', compact('users'));
    }

    /**
     * Store a newly created budget in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            Budget::create([
                'user_id' => $request->user_id,
                'amount' => $request->amount,
            ]);
            
            DB::commit();
            
            return redirect()->route('budgets.index')
                ->with('success', 'Budget créé avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified budget.
     */
    public function show($id)
    {
        $budget = Budget::with('user')->findOrFail($id);
        return view('budgets.show', compact('budget'));
    }

    /**
     * Show the form for editing the specified budget.
     */
    public function edit($id)
    {
        $budget = Budget::findOrFail($id);
        $users = User::all();
        return view('budgets.edit', compact('budget', 'users'));
    }

    /**
     * Update the specified budget in storage.
     */
    public function update(Request $request, $id)
    {
        $budget = Budget::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $budget->update([
                'user_id' => $request->user_id,
                'amount' => $request->amount,
            ]);
            
            DB::commit();
            
            return redirect()->route('budgets.index')
                ->with('success', 'Budget mis à jour avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified budget from storage.
     */
    public function destroy($id)
    {
        try {
            $budget = Budget::findOrFail($id);
            $budget->delete();
            
            return redirect()->route('budgets.index')
                ->with('success', 'Budget supprimé avec succès');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
    
    /**
     * Bulk delete budgets
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'budget_ids' => 'required|array',
            'budget_ids.*' => 'exists:budgets,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Données invalides'], 422);
        }
        
        try {
            Budget::whereIn('id', $request->budget_ids)->delete();
            
            return response()->json([
                'success' => true,
                'message' => count($request->budget_ids) . ' budget(s) supprimé(s) avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get total budget amount
     */
    public function getTotalBudget()
    {
        $total = Budget::sum('amount');
        return response()->json(['total' => $total]);
    }
}