<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vaccination;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VaccinationController extends Controller
{
    /**
     * Display all vaccinations
     */
    public function index()
    {
        $vaccinations = Vaccination::with('product')->latest()->get();
        return view('admin.vaccinations.index', compact('vaccinations'));
    }

    /**
     * Show form to create a new vaccination
     */
    public function create()
    {
        $products = Product::whereIn('type', ['chick', 'big_chicken'])->get();
        return view('admin.vaccinations.create', compact('products'));
    }

    /**
     * Store a new vaccination
     */
    public function store(Request $request)
    {
        // Validate inputs including price
        $data = $request->validate([
            'product_id'   => 'required|exists:products,id',
            'vaccine_name' => 'required|string',
            'price'        => 'required|numeric|min:0',
            'date_given'   => 'required|date',
            'next_due'     => 'nullable|date',
            'notes'        => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            // Stores inside storage/app/public/vaccinations/
            $request->image->storeAs('public/vaccinations', $imageName);
            $data['image'] = $imageName;
        }

        // Create vaccination
        Vaccination::create($data);

        return redirect()->route('admin.vaccinations.index')
                         ->with('success', 'Vaccination recorded successfully');
    }

    /**
     * Delete a vaccination
     */
    public function destroy(Vaccination $vaccination)
    {
        // Delete image from storage if exists
        if ($vaccination->image) {
            Storage::delete('public/vaccinations/' . $vaccination->image);
        }

        $vaccination->delete();

        return back()->with('success', 'Vaccination deleted successfully');
    }
}