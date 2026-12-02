<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Event;
use App\Models\Cabor;
use App\Models\CaborNomor;
use App\Models\CaborSpesialis;
use App\Models\EventCabor;
use App\Models\EventCaborNomor;
use App\Models\EventCaborNomorSpesialis;
use App\Models\EventCaborNomorSpesialisAtlet;
use App\Models\Atlet;
use Illuminate\Support\Facades\Auth;

class EventCaborController extends Controller
{
    private function checkAccess() {
        if(Auth::user()->hasRole(['pelatih', 'atlet'])) {
            abort(403, 'Anda tidak memiliki hak untuk mengubah struktur Cabor/Nomor Tanding di Event ini.');
        }
    }

    public function index(Request $request)
    {
        $eventId = $request->input('event_id') ?? $request->event_id;
        if (!$eventId) return redirect()->back()->with('error', 'Event ID tidak ditemukan');
        $event = Event::findOrFail($eventId);

        $eventCabors = EventCabor::with(['cabor', 'nomors.nomor', 'nomors.spesialis.spesialis'])
                                 ->where('event_id', $event->id)->get();

        // Opsi Cabor (Hanya bisa menambah cabor sesuai role)
        $user = Auth::user();
        $caborsQuery = Cabor::orderBy('nama_cabor');
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $caborsQuery->where('pengurus_pbs_id', intval(substr($user->kode_pemprov, -3)));
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $caborsQuery->where('id', intval(substr($user->kode_cabor, -3)));
        }
        $cabors = $caborsQuery->get();

        $nomors = collect(); 
        $spesialis = collect();

        $selectedCabor = null; $selectedNomor = null; $selectedSpesialis = null;
        $parent = null; $tabs = collect(); $data = collect(); 
        $masterAtlets = collect(); $rekapData = collect();

        return view('admin.event.cabor.index', compact(
            'event', 'eventCabors', 'cabors', 'nomors', 'spesialis',
            'selectedCabor', 'selectedNomor', 'selectedSpesialis', 
            'parent', 'tabs', 'data', 'masterAtlets', 'rekapData'
        ));
    }

    public function store(Request $request)
    {
        $this->checkAccess();

        $request->validate([
            'event_id'            => 'required',
            'cabor_id'            => 'required',
            'cabor_nomor_id'      => 'required',
            'cabor_spesialis_id'  => 'required|array'
        ], [
            'cabor_id.required' => 'Pilih cabang olahraga.',
            'cabor_nomor_id.required' => 'Pilih nomor tanding.',
            'cabor_spesialis_id.required' => 'Pilih minimal satu spesialisasi.'
        ]);

        $eventCabor = EventCabor::firstOrCreate([
            'event_id' => $request->event_id,
            'cabor_id' => $request->cabor_id,
        ]);

        $eventCaborNomor = EventCaborNomor::create([
            'event_cabor_id' => $eventCabor->id,
            'cabor_nomor_id' => $request->cabor_nomor_id,
        ]);

        foreach ($request->cabor_spesialis_id as $sp) {
            EventCaborNomorSpesialis::create([
                'event_cabor_nomor_id' => $eventCaborNomor->id,
                'cabor_spesialis_id'   => $sp
            ]);
        }

        return back()->with('success', 'Data Cabor & Nomor Tanding berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->checkAccess();

        $request->validate([
            'cabor_nomor_id'     => 'required', 
            'cabor_spesialis_id' => 'required|array',
        ]);

        $eventCaborNomor = EventCaborNomor::where('event_cabor_id', $id)
                            ->where('cabor_nomor_id', $request->cabor_nomor_id)->first();

        if (!$eventCaborNomor) {
            return back()->with('error', 'Data Nomor Tanding tidak ditemukan untuk diperbarui.');
        }

        EventCaborNomorSpesialis::where('event_cabor_nomor_id', $eventCaborNomor->id)->delete();

        foreach ($request->cabor_spesialis_id as $spId) {
            EventCaborNomorSpesialis::create([
                'event_cabor_nomor_id' => $eventCaborNomor->id,
                'cabor_spesialis_id'   => $spId
            ]);
        }

        return back()->with('success', 'Data Spesialisasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->checkAccess();

        $ec = EventCabor::findOrFail($id);
        foreach($ec->nomors as $nomor) {
            $nomor->spesialis()->delete(); 
            $nomor->delete(); 
        }
        $ec->delete(); 
        return back()->with('success', 'Data Cabor beserta seluruh nomornya berhasil dihapus dari Event.');
    }

    public function destroyNomor($id)
    {
        $this->checkAccess();

        $nomor = EventCaborNomor::findOrFail($id);
        $eventCaborId = $nomor->event_cabor_id; 
        
        $nomor->spesialis()->delete();
        $nomor->delete();

        $sisaNomor = EventCaborNomor::where('event_cabor_id', $eventCaborId)->count();
        if ($sisaNomor == 0) {
            EventCabor::where('id', $eventCaborId)->delete();
            return back()->with('success', 'Nomor tanding dihapus. Cabor juga dihapus karena tidak ada nomor tersisa.');
        }

        return back()->with('success', 'Nomor tanding berhasil dihapus.');
    }
}