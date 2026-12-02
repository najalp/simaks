<?php
use App\Models\AboutContent;

public function index()
{
    $hero = HomepageSection::where('section_name', 'hero')->first();
    
    $stats = [
        'total_medals' => 50,
        'total_athletes' => Atlet::count(),
        'total_sport_branches' => Cabor::count(),
        'total_events' => 100,
    ];
    $vision = AboutContent::where('section', 'vision')->first()->content ?? '';
    $missions = AboutContent::where('section', 'mission')->orderBy('order')->get();
    $values = AboutContent::where('section', 'values')->orderBy('order')->get();

    return view('web.about.index', compact('hero', 'stats', 'vision', 'missions', 'values'));
}