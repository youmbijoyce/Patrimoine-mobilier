<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Service;
use Illuminate\Http\Request;

class DetenteurController extends Controller
{
    public function index(Request $request)
    {
        $query = Affectation::with(['materiel', 'employe', 'service'])
            ->where('is_active', true);

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }
        if ($request->filled('date')) {
            $query->whereDate('date_affectation', '<=', $request->date);
        }

        $affectations = $query->latest()->paginate(15)->withQueryString();
        $services     = Service::all();

        return view('detenteur.index', compact('affectations', 'services'));
    }
}
