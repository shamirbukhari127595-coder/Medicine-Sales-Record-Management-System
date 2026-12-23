<?php
namespace App\Http\Controllers;
use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sale::with('medicine')->latest('sale_date')->latest();
        if ($request->filled('from_date')) $query->whereDate('sale_date', '>=', $request->input('from_date'));
        if ($request->filled('to_date')) $query->whereDate('sale_date', '<=', $request->input('to_date'));
        if ($request->filled('medicine_id')) $query->where('medicine_id', $request->integer('medicine_id'));
        if ($request->filled('search')) $query->where('invoice_number', 'like', '%'.$request->string('search').'%');
        return view('sales.index', ['sales' => $query->paginate(10)->withQueryString(), 'medicines' => Medicine::orderBy('name')->get()]);
    }
    public function create(): View { return view('sales.create', ['sale' => new Sale(), 'medicines' => Medicine::orderBy('name')->get()]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['total_amount'] = round($data['quantity'] * $data['unit_price'], 2);
        Sale::create($data);
        return redirect()->route('sales.index')->with('success', 'Sales record created successfully.');
    }
    public function show(Sale $sale): View { $sale->load('medicine'); return view('sales.show', compact('sale')); }
    public function edit(Sale $sale): View { return view('sales.edit', ['sale' => $sale, 'medicines' => Medicine::orderBy('name')->get()]); }
    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $data = $this->validated($request, $sale);
        $data['total_amount'] = round($data['quantity'] * $data['unit_price'], 2);
        $sale->update($data);
        return redirect()->route('sales.index')->with('success', 'Sales record updated successfully.');
    }
    public function destroy(Sale $sale): RedirectResponse
    {
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Sales record deleted successfully.');
    }
    private function validated(Request $request, ?Sale $sale = null): array
    {
        $unique = 'unique:sales,invoice_number'.($sale ? ','.$sale->id : '');
        return $request->validate([
            'invoice_number' => ['required','string','max:50',$unique],
            'medicine_id' => 'required|exists:medicines,id',
            'quantity' => 'required|integer|min:1|max:100000',
            'unit_price' => 'required|numeric|min:0.01|max:99999999.99',
            'sale_date' => 'required|date',
            'customer_reference' => 'nullable|string|max:150',
        ]);
    }
}
