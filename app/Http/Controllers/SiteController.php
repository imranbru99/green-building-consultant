<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! CanopyForge Consultants will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'green-strategy' => [
                'title' => 'Green Building Strategy',
                'summary' => 'Early charrettes that align owners, architects, and contractors on performance goals.',
                'body' => 'CanopyForge facilitates workshops that set energy, water, materials, and health targets with budget and schedule constraints in view.',
                'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=80',
            ],
            'materials-selection' => [
                'title' => 'Materials Selection Advisory',
                'summary' => 'Low-toxicity, low-carbon product pathways that remain constructible in the PNW.',
                'body' => 'We review finish and envelope options for embodied carbon, Red List concerns, and local availability so specs survive procurement.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'net-zero' => [
                'title' => 'Net-Zero Pathway Consulting',
                'summary' => 'Load reduction, electrification, and renewables sequenced for Oregon projects.',
                'body' => 'We model reduction-first pathways, then right-size renewables and storage so net-zero claims are credible at occupancy.',
                'image' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1600&q=80',
            ],
            'indoor-air-quality' => [
                'title' => 'Indoor Air Quality Advisory',
                'summary' => 'Ventilation, filtration, and materials choices for healthier interiors.',
                'body' => 'Especially for schools and multifamily, we advise on ventilation rates, filtration upgrades, and finish chemistry that supports occupant health.',
                'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'water-efficiency' => [
                'title' => 'Water Efficiency Planning',
                'summary' => 'Fixtures, reuse concepts, and landscaping strategies for wet winters and dry summers.',
                'body' => 'We align plumbing and landscape strategies with local codes and rainfall patterns so water goals stay practical.',
                'image' => 'https://images.unsplash.com/photo-1460472178825-e5240623afd5?auto=format&fit=crop&w=1600&q=80',
            ],
            'living-building-prep' => [
                'title' => 'Living Building Prep',
                'summary' => 'Gap analysis and documentation coaching for ambitious regenerative goals.',
                'body' => 'Teams exploring Living Building Challenge get honest gap analyses, petal roadmaps, and documentation habits that reduce late surprises.',
                'image' => 'https://images.unsplash.com/photo-1518002171953-a080ee817e1f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
