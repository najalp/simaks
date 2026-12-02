<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\HomepageSection;
use App\Models\FeaturedService;
use App\Models\AboutSection;
use App\Models\CallToAction;
use App\Models\Feature;
use App\Models\PricingPlan;
use App\Models\Testimonial;
use App\Models\Faq;

class ArticleController extends Controller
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
        $articles = Article::active()
            ->published()
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('web.artikel.index', compact(
            'hero',
            'featuredServices',
            'about',
            'cta',
            'features',
            'pricingPlans',
            'testimonials',
            'faqs',
            'articles'
        ));
    }

    public function show($slug)
    {
        $hero = HomepageSection::where('section_name', 'hero')->first();
        $article = Article::where('slug', $slug)
            ->active()
            ->published()
            ->firstOrFail();
        $relatedArticles = Article::where('id', '!=', $article->id)
            ->active()
            ->published()
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        return view('web.artikel.show', compact('article', 'relatedArticles', 'hero'));
    }
}