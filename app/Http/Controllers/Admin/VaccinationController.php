<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Vaccination;
use App\Services\PublicImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VaccinationController extends Controller
{
    /**
     * Display all vaccinations.
     */
    public function index()
    {
        $vaccinations = Vaccination::with('product')
            ->latest()
            ->get();

        return view('admin.vaccinations.index', compact('vaccinations'));
    }

    /**
     * Show the form for creating a new vaccination.
     */
    public function create()
    {
        $products = Product::whereIn('type', ['chick', 'big_chicken'])->get();

        return view('admin.vaccinations.create', compact('products'));
    }

    /**
     * Store a newly created vaccination.
     */
    public function store(Request $request, PublicImageOptimizer $imageOptimizer)
    {
        $data = $request->validate([
            'product_id'   => 'required|exists:products,id',
            'vaccine_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'date_given'   => 'required|date',
            'next_due'     => 'nullable|date',
            'notes'        => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|dimensions:max_width=6000,max_height=6000|max:5120',
        ]);

        // Stores image relative to storage/app/public/ -> e.g. "vaccinations/filename.jpg"
        if ($request->hasFile('image')) {
            $data['image'] = $imageOptimizer->store($request->file('image'), 'vaccinations');
        }

        Vaccination::create($data);

        return redirect()
            ->route('admin.vaccinations.index')
            ->with('success', 'Vaccination recorded successfully.');
    }

    /**
     * Delete a vaccination.
     */
    public function destroy(Vaccination $vaccination)
    {
        if (!empty($vaccination->image) && Storage::disk('public')->exists($vaccination->image)) {
            Storage::disk('public')->delete($vaccination->image);
        }

        $vaccination->delete();

        return redirect()
            ->route('admin.vaccinations.index')
            ->with('success', 'Vaccination deleted successfully.');
    }
}
