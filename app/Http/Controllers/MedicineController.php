<?php
namespace App\Http\Controllers;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class MedicineController extends Controller
{
    public function index(): View { return view('medicines.index', ['medicines' => Medicine::orderBy('name')->paginate(10)]); }
    public function create(): View { return view('medicines.create', ['medicine' => new Medicine()]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:150', 'brand' => 'nullable|string|max:120', 'category' => 'nullable|string|max:100', 'description' => 'nullable|string|max:1000']);
        Medicine::create($data);
        return redirect()->route('medicines.index')->with('success', 'Medicine added successfully.');
    }
    public function edit(Medicine $medicine): View { return view('medicines.edit', compact('medicine')); }
    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:150', 'brand' => 'nullable|string|max:120', 'category' => 'nullable|string|max:100', 'description' => 'nullable|string|max:1000']);
        $medicine->update($data);
        return redirect()->route('medicines.index')->with('success', 'Medicine updated successfully.');
    }
    public function destroy(Medicine $medicine): RedirectResponse
    {
        if ($medicine->sales()->exists()) return back()->with('error', 'This medicine is linked to sales and cannot be deleted.');
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Medicine deleted successfully.');
    }
}
