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

class EventCaborNomorSpesialisAtletController extends Controller
{
    
    public function index(Request $request)
    {
        $eventId     = $request->event_id;
        $caborId     = $request->cabor;
        $nomorId     = $request->nomor;
        $spesialisId = $request->spesialis;

        if (!$spesialisId) {
            return back()->with('error', 'Spesialis tidak ditemukan.');
        }

        $parent = EventCaborNomorSpesialis::with([
            'spesialis',
            'eventCaborNomor.eventCabor.event'
        ])->findOrFail($spesialisId);

        $event = $parent->eventCaborNomor->eventCabor->event;

        $tabs = EventCaborNomorSpesialis::with('spesialis')
                    ->where('event_cabor_nomor_id', $parent->event_cabor_nomor_id)
                    ->get();

        $eventAtlet = EventCaborNomorSpesialisAtlet::with(['atlet'])
                        ->where('event_cabor_nomor_sp_id', $spesialisId)
                        ->get();

        $masterAtlet = Atlet::where('cabor_spesialis_id', $parent->cabor_spesialis_id)
                            ->get();

        $data = collect();

        foreach ($eventAtlet as $e) {
            $data->push((object)[
                'id'       => $e->id,
                'atlet'    => $e->atlet,
                'medali'   => $e->medali,
                'nilai'    => $e->nilai,
                'is_event' => true
            ]);
        }

        foreach ($masterAtlet as $m) {
            $already = $eventAtlet->where('atlet_id', $m->id)->first();

            if (!$already) {
                $data->push((object)[
                    'id'       => null,
                    'atlet'    => $m,
                    'medali'   => null,
                    'nilai'    => null,
                    'is_event' => false
                ]);
            }
        }

        $data = $data->sortBy(fn($a) => $a->atlet->nama_lengkap)->values();

        $eventCabors = EventCabor::with(['cabor', 'nomors.spesialis'])
                        ->where('event_id', $event->id)
                        ->get();

        return view('admin.event.atlet.index', compact(
            'event',
            'parent',
            'tabs',
            'data',
            'eventCabors'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'event_id'                => 'required',
            'atlet_id'                => 'required',
            'event_cabor_id'          => 'required',
            'event_cabor_nomor_id'    => 'required',
            'event_cabor_nomor_sp_id' => 'required',
        ]);

        EventCaborNomorSpesialisAtlet::create([
            'event_id'                => $request->event_id,
            'atlet_id'                => $request->atlet_id,
            'event_cabor_id'          => $request->event_cabor_id,
            'event_cabor_nomor_id'    => $request->event_cabor_nomor_id,
            'event_cabor_nomor_sp_id' => $request->event_cabor_nomor_sp_id,
            'medali'                  => 'none',
            'nilai'                   => null,
        ]);

        return back()->with('success', 'Atlet berhasil ditambahkan ke event.');
    }


    public function update(Request $request, $id)
    {
        $item = EventCaborNomorSpesialisAtlet::findOrFail($id);

        $item->update([
            'medali' => $request->medali,
            'nilai'  => $request->nilai,
        ]);

        return back()->with('success', 'Data atlet diperbarui.');
    }


    public function destroy($id)
    {
        EventCaborNomorSpesialisAtlet::destroy($id);

        return back()->with('success', 'Atlet berhasil dihapus dari event.');
    }
}
