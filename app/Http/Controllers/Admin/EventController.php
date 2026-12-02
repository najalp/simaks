<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\User;
use App\Models\Pelatih;
use App\Models\RekamJejakJenis;
use App\Models\EventCaborNomorSpesialisAtlet;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $q = trim($request->q ?? '');

        $query = Event::with(['jenis', 'verification.verifier']);
        $adminIds = User::role('admin')->pluck('id')->toArray();

        if (!$user->hasRole('admin')) {
            $query->where(function($q) use ($user, $adminIds) {
                $q->where('user_id', $user->id)
                  ->orWhereIn('user_id', $adminIds);
                
                if ($user->hasRole('pemprov') && $user->kode_pemprov) {
                    $pemprovId = intval(substr($user->kode_pemprov, -3));
                    $q->orWhereHas('eventCabors.cabor', function($qCabor) use ($pemprovId) {
                        $qCabor->where('pengurus_pbs_id', $pemprovId);
                    });
                } 
                elseif ($user->hasRole('cabor') && $user->kode_cabor) {
                    $caborId = intval(substr($user->kode_cabor, -3));
                    $pemprovId = \App\Models\Cabor::where('id', $caborId)->value('pengurus_pbs_id');
                    $pemprovUserId = User::where('kode_pemprov', 'LIKE', '%'.str_pad($pemprovId, 3, '0', STR_PAD_LEFT))->value('id');
                    
                    if ($pemprovUserId) $q->orWhere('user_id', $pemprovUserId);
                    
                    $q->orWhereHas('eventCabors', function($qCabor) use ($caborId) {
                        $qCabor->where('cabor_id', $caborId);
                    });
                } 
                elseif ($user->hasRole('pelatih')) {
                    $pelatih = Pelatih::with('cabors')->where('user_id', $user->id)->first();
                    $caborIds = $pelatih ? $pelatih->cabors->pluck('id')->toArray() : [];
                    $q->orWhereHas('eventCabors', function($qCabor) use ($caborIds) {
                        $qCabor->whereIn('cabor_id', $caborIds);
                    });
                } 
                elseif ($user->hasRole('atlet')) {
                    $atlet = \App\Models\Atlet::where('user_id', $user->id)->first();
                    $caborIds = $atlet ? $atlet->cabors->pluck('id')->toArray() : [];
                    $q->orWhereHas('eventCabors', function($qCabor) use ($caborIds) {
                        $qCabor->whereIn('cabor_id', $caborIds);
                    });
                }
            });
        }

        if ($q) {
            $query->where('nama_event', 'like', "%{$q}%");
        }

        if ($request->filled('status')) {
            if ($request->status == 'pending') {
                $query->where(function($q) {
                    $q->whereDoesntHave('verification')
                      ->orWhereHas('verification', function($subQ) {
                          $subQ->where('status', 'pending');
                      });
                });
            } else {
                $query->whereHas('verification', function($q) use ($request) {
                    $q->where('status', $request->status);
                });
            }
        }

        $events = $query->orderBy('created_at', 'DESC')->paginate(10)->withQueryString();

        $totalEvent       = (clone $query)->count();
        $totalSelesai     = (clone $query)->where('tanggal_selesai', '<', now())->count();
        $totalBerlangsung = (clone $query)->where('tanggal_mulai', '<=', now())->where('tanggal_selesai', '>=', now())->count();
        $totalAkanDatang  = (clone $query)->where('tanggal_mulai', '>', now())->count();

        $medaliQuery = EventCaborNomorSpesialisAtlet::query();
        
        if ($user->hasRole('pemprov') && $user->kode_pemprov) {
            $pemId = intval(substr($user->kode_pemprov, -3));
            $medaliQuery->whereHas('atlet.cabors', function($q) use ($pemId) { $q->where('pengurus_pbs_id', $pemId); });
        } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
            $cabId = intval(substr($user->kode_cabor, -3));
            $medaliQuery->whereHas('eventCabor', function($q) use ($cabId) { $q->where('cabor_id', $cabId); });
        } elseif ($user->hasRole('pelatih')) {
            $pelatihId = Pelatih::where('user_id', $user->id)->value('id') ?? 0;
            $medaliQuery->whereHas('atlet.pelatihs', function($q) use ($pelatihId) { $q->where('pelatih.id', $pelatihId); });
        } elseif ($user->hasRole('atlet')) {
            $medaliQuery->whereHas('atlet', function($q) use ($user) { $q->where('user_id', $user->id); });
        }

        $totalMedali   = (clone $medaliQuery)->whereIn('medali', ['emas', 'perak', 'perunggu'])->count();
        $totalEmas     = (clone $medaliQuery)->where('medali', 'emas')->count();
        $totalPerak    = (clone $medaliQuery)->where('medali', 'perak')->count();
        $totalPerunggu = (clone $medaliQuery)->where('medali', 'perunggu')->count();

        $grafikEvents = (clone $query)->orderBy('tanggal_mulai', 'asc')->take(10)->get();
        $chartLabels = []; $chartEmas = []; $chartPerak = []; $chartPerunggu = [];

        foreach($grafikEvents as $evt) {
            $chartLabels[] = substr($evt->nama_event, 0, 15) . '... (' . date('Y', strtotime($evt->tanggal_mulai)) . ')';
            
            $baseChartQuery = EventCaborNomorSpesialisAtlet::where('event_id', $evt->id);

            if ($user->hasRole('pemprov') && $user->kode_pemprov) {
                $pemId = intval(substr($user->kode_pemprov, -3));
                $baseChartQuery->whereHas('atlet.cabors', function($q) use ($pemId) { $q->where('pengurus_pbs_id', $pemId); });
            } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
                $cabId = intval(substr($user->kode_cabor, -3));
                $baseChartQuery->whereHas('eventCabor', function($q) use ($cabId) { $q->where('cabor_id', $cabId); });
            } elseif ($user->hasRole('pelatih')) {
                $pelatihId = Pelatih::where('user_id', $user->id)->value('id') ?? 0;
                $baseChartQuery->whereHas('atlet.pelatihs', function($q) use ($pelatihId) { $q->where('pelatih.id', $pelatihId); });
            } elseif ($user->hasRole('atlet')) {
                $baseChartQuery->whereHas('atlet', function($q) use ($user) { $q->where('user_id', $user->id); });
            }

            $chartEmas[]     = (clone $baseChartQuery)->where('medali', 'emas')->count();
            $chartPerak[]    = (clone $baseChartQuery)->where('medali', 'perak')->count();
            $chartPerunggu[] = (clone $baseChartQuery)->where('medali', 'perunggu')->count();
        }

        return view('admin.event.index', compact(
            'events', 'q', 
            'totalEvent', 'totalSelesai', 'totalBerlangsung', 'totalAkanDatang',
            'totalMedali', 'totalEmas', 'totalPerak', 'totalPerunggu',
            'chartLabels', 'chartEmas', 'chartPerak', 'chartPerunggu'
        ));
    }

    public function create()
    {
        if (Auth::user()->hasRole('atlet')) abort(403, 'Akses Ditolak.');
        $jenis = RekamJejakJenis::orderBy('nama_jenis')->get();
        return view('admin.event.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->hasRole('atlet')) abort(403);

        $request->validate([
            'nama_event'           => 'required|string|max:255',
            'tanggal_mulai'        => 'required|date',
            'tanggal_selesai'      => 'required|date|after_or_equal:tanggal_mulai',
            'rekam_jejak_jenis_id' => 'required|integer',
            'gambar_event'         => 'nullable|image|max:2048',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar_event')) {
            $gambar = $request->file('gambar_event')->store('event_images', 'public');
        }

        Event::create([
            'user_id'              => Auth::id(), 
            'nama_event'           => $request->nama_event,
            'gambar_event'         => $gambar,
            'tanggal_mulai'        => $request->tanggal_mulai,
            'tanggal_selesai'      => $request->tanggal_selesai,
            'rekam_jejak_jenis_id' => $request->rekam_jejak_jenis_id,
        ]);

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function show(Request $request, $id)
    {
        $event = Event::with([
            'jenis', 
            'eventCabors.cabor', 
            'eventCabors.nomors.nomor', 
            'eventCabors.spesialis',
            'verification.verifier'
        ])->findOrFail($id);

        $user = Auth::user();
        
        $selectedCabor     = $request->query('cabor');
        $selectedNomor     = $request->query('nomor');
        $selectedSpesialis = $request->query('spesialis');

        if ($request->ajax()) {
            if ($request->input('action') == 'get_dropdown') {
                $reqCabor = $request->input('cabor');
                $reqNomor = $request->input('nomor');
                $listNomor = []; $listSpesialis = [];

                if ($reqCabor) {
                    $ec = $event->eventCabors->where('cabor_id', (int)$reqCabor)->first();
                    if ($ec && $ec->nomors) {
                        foreach ($ec->nomors as $nm) {
                            $gender = $nm->nomor->gender ? ' ('.ucfirst($nm->nomor->gender).')' : '';
                            $listNomor[] = ['id' => $nm->id, 'text' => $nm->nomor->no_cabor . $gender];
                        }
                    }
                }

                if ($reqNomor) {
                    $spesialisData = \App\Models\EventCaborNomorSpesialis::with('spesialis')
                                    ->where('event_cabor_nomor_id', $reqNomor)->get();
                    foreach ($spesialisData as $sp) {
                        $listSpesialis[] = ['id' => $sp->id, 'text' => $sp->spesialis->spesialis];
                    }
                }
                return response()->json(['nomors' => $listNomor, 'spesialis' => $listSpesialis]);
            }

            $data = collect();
            $masterAtlets = collect();
            $parent = null;

            if ($selectedSpesialis) {
                $parent = \App\Models\EventCaborNomorSpesialis::with(['eventCaborNomor.eventCabor.cabor', 'eventCaborNomor.nomor', 'spesialis'])->find($selectedSpesialis);
                
                if ($parent) {
                    $dataQuery = \App\Models\EventCaborNomorSpesialisAtlet::with(['atlet.kabupaten', 'eventCabor.cabor'])
                                ->where('event_cabor_nomor_sp_id', $selectedSpesialis);
                    
                    if ($user->hasRole('pemprov') && $user->kode_pemprov) {
                        $pProvId = intval(substr($user->kode_pemprov, -3));
                        $dataQuery->whereHas('atlet.cabors', function($q) use ($pProvId) { $q->where('pengurus_pbs_id', $pProvId); });
                    } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
                        $cId = intval(substr($user->kode_cabor, -3));
                        $dataQuery->whereHas('atlet.cabors', function($q) use ($cId) { $q->where('cabors.id', $cId); });
                    } elseif ($user->hasRole('pelatih')) {
                        $pId = Pelatih::where('user_id', $user->id)->value('id') ?? 0;
                        $dataQuery->whereHas('atlet.pelatihs', function($q) use ($pId) { $q->where('pelatih.id', $pId); });
                    } elseif ($user->hasRole('atlet')) {
                        $dataQuery->where('atlet_id', $user->atlet->id ?? 0);
                    }
                    
                    $data = $dataQuery->get();
                    
                    $registeredAtletIds = $dataQuery->pluck('atlet_id')->toArray();
                    $queryAtlet = \App\Models\Atlet::with('kabupaten')->whereNotIn('id', $registeredAtletIds);
                    
                    $queryAtlet->where(function($q) use ($parent) {
                        $q->whereHas('spesialisasis', function($qSpes) use ($parent) {
                            $qSpes->where('cabor_spesialis_id', $parent->cabor_spesialis_id);
                        })
                        ->orWhereHas('cabors', function($qCabor) use ($parent) {
                            $qCabor->where('cabors.id', $parent->eventCaborNomor->eventCabor->cabor_id);
                        });
                    });

                    if ($parent->eventCaborNomor->nomor->gender) {
                        $queryAtlet->where('gender', $parent->eventCaborNomor->nomor->gender);
                    }

                    if ($user->hasRole('pemprov') && $user->kode_pemprov) {
                        $pProvId = intval(substr($user->kode_pemprov, -3));
                        $queryAtlet->whereHas('cabors', function($q) use ($pProvId) { $q->where('pengurus_pbs_id', $pProvId); });
                    } 
                    elseif ($user->hasRole('cabor') && $user->kode_cabor) {
                        $cId = intval(substr($user->kode_cabor, -3));
                        $queryAtlet->whereHas('cabors', function($q) use ($cId) { $q->where('cabors.id', $cId); });
                    } 
                    elseif ($user->hasRole('pelatih')) {
                        $pId = Pelatih::where('user_id', $user->id)->value('id') ?? 0;
                        $queryAtlet->whereHas('pelatihs', function($q) use ($pId) { $q->where('pelatih.id', $pId); });
                    }

                    $masterAtlets = $queryAtlet->orderBy('nama_lengkap')->get();
                }
            } else {
                $allSpesialisIds = \App\Models\EventCaborNomorSpesialis::whereHas('eventCaborNomor.eventCabor', function($q) use ($id) {
                    $q->where('event_id', $id);
                })->pluck('id');

                $dataQueryAll = \App\Models\EventCaborNomorSpesialisAtlet::with([
                            'atlet.kabupaten', 
                            'eventCabor.cabor', 
                            'eventCaborNomor.nomor',
                            'eventCaborNomorSpesialis.spesialis'
                        ])
                        ->whereIn('event_cabor_nomor_sp_id', $allSpesialisIds)
                        ->latest();

                if ($user->hasRole('pemprov') && $user->kode_pemprov) {
                    $pProvId = intval(substr($user->kode_pemprov, -3));
                    $dataQueryAll->whereHas('atlet.cabors', function($q) use ($pProvId) { $q->where('pengurus_pbs_id', $pProvId); });
                } elseif ($user->hasRole('cabor') && $user->kode_cabor) {
                    $cId = intval(substr($user->kode_cabor, -3));
                    $dataQueryAll->whereHas('atlet.cabors', function($q) use ($cId) { $q->where('cabors.id', $cId); });
                } elseif ($user->hasRole('pelatih')) {
                    $pId = Pelatih::where('user_id', $user->id)->value('id') ?? 0;
                    $dataQueryAll->whereHas('atlet.pelatihs', function($q) use ($pId) { $q->where('pelatih.id', $pId); });
                } elseif ($user->hasRole('atlet')) {
                    $dataQueryAll->where('atlet_id', $user->atlet->id ?? 0);
                }

                $data = $dataQueryAll->get();
            }

            return view('admin.event._show_tab_peserta_content', compact(
                'event', 'data', 'masterAtlets', 'parent', 'selectedSpesialis'
            ))->render();
        }

        $eventCabors = $event->eventCabors;
        
        if ($user->hasRole('cabor') && $user->kode_cabor) {
            $cId = intval(substr($user->kode_cabor, -3));
            $eventCabors = $eventCabors->where('cabor_id', $cId);
        } elseif ($user->hasRole('pelatih')) {
            $pelatih = Pelatih::with('cabors')->where('user_id', $user->id)->first();
            $pelatihCaborIds = $pelatih ? $pelatih->cabors->pluck('id')->toArray() : [];
            $eventCabors = $eventCabors->whereIn('cabor_id', $pelatihCaborIds);
        }

        $tabs = collect();
        if ($selectedNomor) {
            $tabs = \App\Models\EventCaborNomorSpesialis::with('spesialis')
                    ->where('event_cabor_nomor_id', $selectedNomor)->get();
        }

        $data = collect(); $masterAtlets = collect(); $parent = null;

        return view('admin.event.show', compact(
            'event', 'eventCabors', 'selectedCabor', 'selectedNomor', 'selectedSpesialis',
            'tabs', 'data', 'masterAtlets', 'parent'
        ));
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        
        if (Auth::user()->hasRole('atlet')) abort(403);

        $jenis = RekamJejakJenis::orderBy('nama_jenis')->get();
        return view('admin.event.edit', compact('event', 'jenis'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        if (Auth::user()->hasRole('atlet')) abort(403);

        $request->validate([
            'nama_event'           => 'required|string|max:255',
            'tanggal_mulai'        => 'required|date',
            'tanggal_selesai'      => 'required|date|after_or_equal:tanggal_mulai',
            'rekam_jejak_jenis_id' => 'required|integer',
            'gambar_event'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar_event')) {
            if ($event->gambar_event && Storage::disk('public')->exists($event->gambar_event)) {
                Storage::disk('public')->delete($event->gambar_event);
            }
            $event->gambar_event = $request->file('gambar_event')->store('event_images', 'public');
        }

        $event->update([
            'nama_event'           => $request->nama_event,
            'tanggal_mulai'        => $request->tanggal_mulai,
            'tanggal_selesai'      => $request->tanggal_selesai,
            'rekam_jejak_jenis_id' => $request->rekam_jejak_jenis_id,
            'gambar_event'         => $event->gambar_event ?? $event->getOriginal('gambar_event'),
        ]);

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        if (!$user->hasRole('admin') && $event->user_id != $user->id) {
            abort(403, 'Akses Ditolak. Anda hanya bisa menghapus event yang Anda buat sendiri.');
        }

        if ($event->gambar_event && Storage::disk('public')->exists($event->gambar_event)) {
            Storage::disk('public')->delete($event->gambar_event);
        }

        foreach($event->eventCabors as $ec) {
             foreach($ec->nomors as $nm) {
                 $nm->spesialis()->delete();
                 $nm->delete();
             }
             $ec->delete();
        }

        $event->delete();
        return redirect()->route('admin.event.index')->with('success', 'Event berhasil dihapus.');
    }
}