<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventCabor;
use App\Models\CaborNomor;
use App\Models\EventCaborNomor;

class EventCaborNomorController extends Controller
{
    public function index($event_cabor_id)
    {
        $parent = EventCabor::with(['event','cabor'])->findOrFail($event_cabor_id);
        $data = EventCaborNomor::with('nomor')
                ->where('event_cabor_id', $event_cabor_id)
                ->get();

        return view('admin.event.nomor.index', compact('parent','data'));
    }

    public function create($event_cabor_id)
    {
        $parent = EventCabor::findOrFail($event_cabor_id);
        $nomors = CaborNomor::all();

        return view('admin.event.nomor.create', compact('parent','nomors'));
    }

    public function store(Request $request, $event_cabor_id)
    {
        $request->validate([
            'cabor_nomor_id' => 'required',
        ]);

        EventCaborNomor::create([
            'event_cabor_id' => $event_cabor_id,
            'cabor_nomor_id' => $request->cabor_nomor_id
        ]);

        return back()->with('success','Nomor berhasil ditambahkan');
    }

    public function destroy($id)
    {
        EventCaborNomor::destroy($id);

        return back()->with('success','Data berhasil dihapus');
    }
}
