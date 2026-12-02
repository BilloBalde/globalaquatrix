<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Facture;
use App\Models\Logistic;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StoreProduct;
use App\Models\Achat;
use App\Models\LigneCommande;
use App\Models\Store;
use App\Models\Sale;
use App\Models\Category;
use App\Models\Budget;
use App\Models\Reception;
use App\Models\Virement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class IndexController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.check');
    }
    
    public function index(Request $request)
    {
        // GLOBAL CALCULATIONS FOR MANAGER (role_id != 3)
        $globalBudget = Budget::sum('amount');
        
        // Global Reception: sum from virement montantFG + frais where status is 'refusé' (réceptionné)
        $globalReception = Virement::where('status', 'accepted')
            ->sum('montantFG') ?? 0;
        
        // Total Achats (global)
        $totalAchatsGlobal = Achat::selectRaw('SUM(grand_total) as total')->value('total') ?? 0;
        
        // Balance Manager = globalBudget + globalReception - totalAchatsGlobal
        $balanceManager = $globalBudget + $globalReception - $totalAchatsGlobal;
        
        if (auth()->user()->role_id == 3) {
            // GERANT (role_id = 3)
            $userStoreId = auth()->user()->id;
            try {
                $store_id = Store::where('user_id', $userStoreId)->first()->id;
            } catch (\Throwable $th) {
                return redirect('login')->with('error','Dites au manager de vous attribuer à une boutique afin de pouvoir continuer');
            }
            
            // Global Virement for this store (montantFG + frais) for virements created by this store's user
            $globalVirementGerant = Virement::where('user_id', $userStoreId)
                ->select(DB::raw('SUM(montantFG + frais) as total'))
                ->value('total') ?? 0;
            
            // Total Ventes for this store
            $totalVentesGerant = Sale::where('store_id', $store_id)->sum('prixTotal') ?? 0;
            
            // Total Dépenses for this store's user
            $totalDepensesGerant = Expense::where('user_id', $userStoreId)->sum('amount') ?? 0;
            
            // Balance Gerant = totalVentes - globalVirement - totalDepenses
            $balanceGerant = $totalVentesGerant - $globalVirementGerant - $totalDepensesGerant;
            
            // Store metrics
            $total_credits = Customer::where('balance', '>', 0)->sum('balance');
            $total_purchases = Achat::where('store_id', $store_id)
                                ->selectRaw('SUM(grand_total) as total')
                                ->value('total');
            $total_sales = Sale::where('store_id', $store_id)
                ->whereDate('created_at', Carbon::today())
                ->sum('prixTotal');
            $total_sales_paid = Facture::where('store_id', $store_id)
                                ->withSum('paiements as total_versement', 'versement')
                                ->get()
                                ->sum('total_versement');
            $total_expenses = Expense::all()->sum('amount');
            $total_customers = Customer::all()->count();
            $total_quantities = StoreProduct::where('store_id', $store_id)->sum('quantity');
            $total_purchase_invoices = Achat::where('store_id', $store_id)->count();
            $total_sales_invoices = Facture::where('store_id', $store_id)->count();
            $latestPurchases = Achat::where('store_id', $store_id)->select('achats.*')
            ->join(DB::raw('(SELECT MAX(id) as id FROM achats) as latest_purchases'), 'achats.id', '=', 'latest_purchases.id')
            ->orderBy('achats.created_at', 'desc')
            ->take(5)
            ->get();
            $latestSales = Sale::where('store_id', $store_id)->with('product')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            $salesData = DB::table('factures')
                ->where('store_id', $store_id)
                ->select(DB::raw('SUM(montant_total) as total'), DB::raw('MONTH(created_at) as month'))
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $purchasesData = DB::table('achats')
                ->where('store_id', $store_id)
                ->select(DB::raw('SUM(grand_total) as total'), DB::raw('MONTH(created_at) as month'))
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
            $gains = Sale::where('store_id', $store_id)->sum('interet');
            $total_gains_all = $gains;
            $gain_gerant = $gains * 0.3;
            $gain_manager = $gains * 0.7;
            $gain_boutique = $gains * 0.1;
            
            // Get data for each month
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            $sales = [];
            $purchases = [];

            foreach (range(1, 12) as $month) {
                $sales[] = $salesData[$month] ?? 0;
                $purchases[] = -($purchasesData[$month] ?? 0);
            }
        } else {
            // MANAGER (role_id = 1 or 2)
            $store_id = null;
            $total_credits = Customer::where('balance', '>', 0)->sum('balance');
            $total_purchases = Achat::selectRaw('SUM(grand_total) as total')->value('total');
            $total_sales = Sale::whereDate('created_at', Carbon::today())->sum('prixTotal');
            $total_sales_paid = Payment::all()->sum('versement');
            $total_expenses = Expense::all()->sum('amount');
            $total_customers = Customer::all()->count();
            $total_quantities = StoreProduct::all()->sum('quantity');
            $total_purchase_invoices = Achat::all()->count();
            $total_sales_invoices = Facture::all()->count();
            $latestPurchases = Achat::select('achats.*')
            ->join(DB::raw('(SELECT MAX(id) as id FROM achats) as latest_purchases'), 'achats.id', '=', 'latest_purchases.id')
            ->orderBy('achats.created_at', 'desc')
            ->take(5)
            ->get();
            $latestSales = Sale::with('product')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            $salesData = DB::table('factures')
                ->select(DB::raw('SUM(montant_total) as total'), DB::raw('MONTH(created_at) as month'))
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $purchasesData = DB::table('achats')
                ->select(DB::raw('SUM(grand_total) as total'), DB::raw('MONTH(created_at) as month'))
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();
            $gains = Sale::all()->sum('interet');
            $total_gains_all = $gains;
            $gain_gerant = $gains * 0.3;
            $gain_manager = $gains * 0.7;
            $gain_boutique = $gains * 0.1;
            
            // Get data for each month
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            $sales = [];
            $purchases = [];

            foreach (range(1, 12) as $month) {
                $sales[] = $salesData[$month] ?? 0;
                $purchases[] = -($purchasesData[$month] ?? 0);
            }
            
            $globalVirementGerant = null;
            $totalVentesGerant = null;
            $totalDepensesGerant = null;
            $balanceGerant = null;
        }
        
        $customers = Customer::all();
        $query = Facture::query();

        if ($request->filled('customer_id')) {
            $query->where('customer_id', 'like', '%' . $request->customer_id . '%');
        }
        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        if (auth()->user()->role_id == 3) {
            $store = Store::where('user_id', auth()->id())->first();
            if ($store) {
                $query->where('store_id', $store->id);
            }
        }
        
        $factures = $query->with('paiements')->get();

        // Group by customer + date (as Y-m-d)
        $grouped = $factures->groupBy(function ($facture) {
            return $facture->customer_id . '|' . $facture->created_at->format('Y-m-d');
        });
        
        return view('index', compact(
            'latestPurchases', 
            'latestSales', 
            'total_purchases', 
            'total_sales', 
            'total_sales_paid', 
            'total_expenses', 
            'total_customers', 
            'total_quantities', 
            'total_purchase_invoices', 
            'total_sales_invoices', 
            'total_credits', 
            'gains', 
            'total_gains_all', 
            'sales', 
            'purchases', 
            'months', 
            'grouped', 
            'customers',
            // New variables for budget
            'globalBudget',
            'globalReception',
            'totalAchatsGlobal',
            'balanceManager',
            'globalVirementGerant',
            'totalVentesGerant',
            'totalDepensesGerant',
            'balanceGerant',
            'gain_gerant',
            'gain_manager',
            'gain_boutique'
        ));
    }
}