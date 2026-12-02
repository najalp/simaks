<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Atlet;
use App\Models\EventCabor;
use App\Models\EventCaborNomor;
use App\Models\EventCaborNomorSpesialis;
use App\Models\EventCaborNomorSpesialisAtlet;
use Illuminate\Support\Facades\Auth;

class EventCaborNomorSpesialisAtletController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->has('event_id')) {
            return redirect()->route('admin.event.index')->with('error', 'Parameter Event ID hilang.');
        }
        
        $event = Event::findOrFail($request->event_id);
        $eventCabors = EventCabor::with(['cabor', 'nomors.nomor'])->where('event_id', $event->id)->get();
        
        $selectedCabor = $request->cabor;
        $selectedNomor = $request->nomor;
        $selectedSpesialis = $request->spesialis;
        
        $tabs = collect(); 
        $parent = null; 
        $data = collect(); 
        $masterAtlets = collect();

        if ($selectedNomor) {
            $tabs = EventCaborNomorSpesialis::with('spesialis')->where('event_cabor_nomor_id', $selectedNomor)->get();
        }
        
        if ($selectedSpesialis) {
            $parent = EventCaborNomorSpesialis::with(['spesialis', 'eventCaborNomor.eventCabor.event', 'eventCaborNomor.nomor'])->find($selectedSpesialis);
            
            if ($parent) {
                $eventAtlets = EventCaborNomorSpesialisAtlet::with(['atlet.kabupaten'])
                    ->where('event_cabor_nomor_sp_id', $parent->id)
                    ->get();
                
                $data = $eventAtlets->map(function ($item) { 
                    $item->is_event = true; 
                    return $item; 
                });
                
                $registeredAtletIds = $eventAtlets->pluck('atlet_id')->toArray();
                
                $user = Auth::user();
                $queryAtlet = Atlet::with('kabupaten')
                    ->where('cabor_spesialis_id', $parent->cabor_spesialis_id)
                    ->whereNotIn('id', $registeredAtletIds);

                if ($parent->eventCaborNomor->nomor->gender) {
                    $queryAtlet->where('gender', $parent->eventCaborNomor->nomor->gender);
                }

                if ($user->hasRole('pemprov') && $user->kode_pemprov) {
                    $pemprovId = intval(substr($user->kode_pemprov, -3));
                    $queryAtlet->whereHas('cabor', function($q) use ($pemprovId) {
                        $q->where('pengurus_pbs_id', $pemprovId);
                    });
                } 
                elseif ($user->hasRole('cabor') && $user->kode_cabor) {
                    $queryAtlet->where('cabor_id', $user->kode_cabor);
                } 
                elseif ($user->hasRole('pelatih')) {
                    $pelatihId = $user->pelatih->id ?? 0;
                    $queryAtlet->whereHas('pelatih', function($q) use ($pelatihId) {
                        $q->where('pelatih_id', $pelatihId);
                    });
                } 
                elseif ($user->hasRole('atlet')) {
                    $queryAtlet->where('user_id', $user->id);
                }

                $masterAtlets = $queryAtlet->orderBy('nama_lengkap')->limit(200)->get();
            }
        }
        
        return view('admin.event.atlet.index', compact(
            'event', 'eventCabors', 'selectedCabor', 'selectedNomor', 'selectedSpesialis', 
            'tabs', 'parent', 'data', 'masterAtlets'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id'                  => 'required',
            'atlet_id'                  => 'required',
            'event_cabor_id'            => 'required',
            'event_cabor_nomor_id'      => 'required',
            'event_cabor_nomor_sp_id'   => 'required',
        ]);

        $user = Auth::user();
        $atletYangDidaftarkan = Atlet::find($request->atlet_id);
        
        if (!$atletYangDidaftarkan) {
            return $this->redirectBackToTab($request, 'error', 'Atlet tidak ditemukan.');
        }

        if ($user->hasRole('atlet') && $atletYangDidaftarkan->user_id != $user->id) {
            return $this->redirectBackToTab($request, 'error', 'Anda hanya dapat mendaftarkan diri Anda sendiri.');
        }

        $exists = EventCaborNomorSpesialisAtlet::where('event_cabor_nomor_sp_id', $request->event_cabor_nomor_sp_id)
            ->where('atlet_id', $request->atlet_id)
            ->exists();

        if ($exists) {
            return $this->redirectBackToTab($request, 'warning', 'Atlet sudah terdaftar di nomor ini.');
        }

        EventCaborNomorSpesialisAtlet::create([
            'event_id'                  => $request->event_id,
            'atlet_id'                  => $request->atlet_id,
            'event_cabor_id'            => $request->event_cabor_id,
            'event_cabor_nomor_id'      => $request->event_cabor_nomor_id,
            'event_cabor_nomor_sp_id'   => $request->event_cabor_nomor_sp_id,
            'medali'                    => 'none',
            'nilai'                     => null,
        ]);

        return $this->redirectBackToTab($request, 'success', 'Atlet berhasil didaftarkan ke event.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'medali' => 'nullable|in:none,emas,perak,perunggu',
            'nilai'  => 'nullable|string|max:50',
        ]);

        $item = EventCaborNomorSpesialisAtlet::findOrFail($id);

        $item->update([
            'medali' => $request->medali ?? 'none',
            'nilai'  => $request->nilai,
        ]);

        return back()->with('success', 'Data hasil atlet diperbarui.');
    }

    public function destroy($id)
    {
        $item = EventCaborNomorSpesialisAtlet::findOrFail($id);
        
        $user = Auth::user();
        if ($user->hasRole('atlet') && $item->atlet->user_id != $user->id) {
            return back()->with('error', 'Anda tidak berhak menghapus data pendaftaran ini.');
        }

        $item->delete();
        return back()->with('success', 'Atlet berhasil dihapus dari pendaftaran event.');
    }

    private function redirectBackToTab($request, $type, $message)
    {
        $ec = EventCabor::find($request->event_cabor_id);
        $masterCaborId = $ec ? $ec->cabor_id : null;

        return redirect()->route('admin.event.show', [
            'event'     => $request->event_id,      
            'tab'       => 'peserta',              
            'cabor'     => $masterCaborId,         
            'nomor'     => $request->event_cabor_nomor_id, 
            'spesialis' => $request->event_cabor_nomor_sp_id 
        ])->with($type, $message);
    }
}