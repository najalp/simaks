<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCaborNomorSpesialisAtlet;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $events = Event::with(['jenis', 'eventCabors.cabor', 'eventCabors.nomors', 'eventCabors.spesialis'])
            ->when($search, function ($query, $search) {
                return $query->where('nama_event', 'like', '%' . $search . '%');
            })
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(12);
        $totalEvents = Event::count();
        $totalCabor = Event::with('eventCabors')->get()->sum(function ($event) {
            return $event->eventCabors->count();
        });
        $totalAtlet = EventCaborNomorSpesialisAtlet::count();
        $totalMedali = EventCaborNomorSpesialisAtlet::whereNotNull('medali')
            ->whereIn('medali', ['emas', 'perak', 'perunggu'])
            ->count();
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();

        return view('web.events.index', compact(
            'events',
            'totalEvents',
            'totalCabor',
            'totalAtlet',
            'totalMedali',
            'hero'
        ));
    }
    public function show()
    {
        $events = Event::with([
            'jenis',
            'eventCabors.cabor',
            'eventCabors.nomors.nomor',
            'eventCabors.nomors.spesialis.spesialis',
            'eventCabors.nomors.spesialis.atlets.atlet'
        ])->get();
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();

        return view('web.events.show', compact('events', 'hero'));
    }

    public function report($id)
    {
        $event = Event::with([
            'jenis',
            'eventCabors.cabor',
            'eventCabors.nomors.nomor',
            'eventCabors.nomors.spesialis.spesialis',
            'eventCabors.nomors.spesialis.atlets.atlet'
        ])->findOrFail($id);
        $hero = HomepageSection::where('section_name', 'hero')
                               ->where('is_active', true)
                               ->first();

        return view('web.events.report', compact('event', 'hero'));
    }
}