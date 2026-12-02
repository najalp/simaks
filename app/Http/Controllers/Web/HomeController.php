<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\FeaturedService;
use App\Models\AboutSection;
use App\Models\CallToAction;
use App\Models\Feature;
use App\Models\PricingPlan;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Article;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Pelatih;
use App\Models\CaborNomor;

class HomeController extends Controller
{
    public function index()
    {
        $hero = HomepageSection::where('section_name', 'hero')->first();
        $featuredServices = FeaturedService::active()->get();
        $about = AboutSection::with('features')->first();
        $cta = CallToAction::first();
        $features = Feature::orderBy('sort_order')->get();
        $pricingPlans = PricingPlan::orderBy('sort_order')->get();
        $testimonials = Testimonial::active()->get();
        $faqs = Faq::active()->get();
        $articles = Article::getLatestForHomepage(6);
        $stats = [
            'total_athletes' => Atlet::count(),
            'total_sport_branches' => Cabor::count(),
            'total_certified_coaches' => Pelatih::count(),
        ];

        return view('web.home', compact(
            'hero',
            'featuredServices',
            'about',
            'cta',
            'features',
            'pricingPlans',
            'testimonials',
            'faqs',
            'articles',
            'stats'
        ));
    }
}