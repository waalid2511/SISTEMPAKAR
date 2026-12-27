<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConsultationHistoryController extends Controller
{
    public function index(): View
    {
        $consultations = Consultation::withCount('facts')
            ->latest()
            ->paginate(15);

        return view('admin.consultations.index', compact('consultations'));
    }

    public function show(Consultation $consultation): View
    {
        $consultation->load([
            'facts' => fn ($q) => $q->orderBy('sort_order')->orderBy('code'),
            'results.hypothesis',
            'results.rule',
        ]);

        return view('admin.consultations.show', compact('consultation'));
    }

    public function destroy(Consultation $consultation): RedirectResponse
    {
        $consultation->delete();

        return redirect()->route('admin.consultations.index')
            ->with('sukses', 'Riwayat konsultasi berhasil dihapus.');
    }
}
