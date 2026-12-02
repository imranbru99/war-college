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

        return back()->with('success', 'Thanks! Warcollegeforge will follow up within one business day.');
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
            'war-college-skills-diagnostic' => [
                'title' => 'War College Skills Diagnostic',
                'summary' => 'Baseline skills map before the first tutoring pack.',
                'body' => 'Warcollegeforge starts with a skills map so tutoring hours hit the gaps that actually move grades.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
            'campaign-planning-math-coaching' => [
                'title' => 'Campaign Planning Math Coaching',
                'summary' => 'Concept rebuilds and practice sets by grade band.',
                'body' => 'Math jobs store topic notes so the next session builds on the last — not a cold restart.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
            'military-history-literacy-block' => [
                'title' => 'Military History Literacy Block',
                'summary' => 'Decoding, fluency, and comprehension coaching.',
                'body' => 'Reading blocks pace phonics and comprehension without shame spirals.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80',
            ],
            'forbes-avenue-study-lab' => [
                'title' => 'Forbes Avenue Study Lab',
                'summary' => 'Supervised after-school work with start rituals.',
                'body' => 'Labs capture attendance and subject focus so parents see what got finished.',
                'image' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80',
            ],
            'senior-officer-cohort' => [
                'title' => 'Senior Officer Cohort',
                'summary' => 'Peer cohorts with shared goals and check-ins.',
                'body' => 'Cohorts keep attendance and homework checkpoints on the ERP enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80',
            ],
            'dean-progress-review' => [
                'title' => 'Dean Progress Review',
                'summary' => 'Monthly reviews with next-step goals.',
                'body' => 'Reviews attach score trends and classroom notes families can share with teachers.',
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
