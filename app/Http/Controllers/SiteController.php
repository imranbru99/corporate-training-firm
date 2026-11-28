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

        return back()->with('success', 'Thanks! Skillform will follow up within one business day.');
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
            'leadership-workshop' => [
                'title' => 'Leadership Workshop',
                'summary' => 'Manager practice labs with pre/post scorecards.',
                'body' => 'Skillform logs cohort outcomes so HR sees lift — not just attendance.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
            'sales-academy' => [
                'title' => 'Sales Academy',
                'summary' => 'Multi-week pipeline skills with role-play blocks.',
                'body' => 'Academy enrollments track seats, materials, and coaching notes together.',
                'image' => 'https://images.unsplash.com/photo-1542744173-8e2bd5376914?auto=format&fit=crop&w=1600&q=80',
            ],
            'compliance-refresher' => [
                'title' => 'Compliance Refresher',
                'summary' => 'Policy and conduct refreshers with completion tracking.',
                'body' => 'Refreshers keep completion dates ready for audit partners.',
                'image' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-cohort-design' => [
                'title' => 'Custom Cohort Design',
                'summary' => 'Needs analysis and curriculum mapping for unique teams.',
                'body' => 'Design jobs document objectives before facilitator calendars lock.',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1600&q=80',
            ],
            'on-site-facilitation' => [
                'title' => 'On-site Facilitation',
                'summary' => 'Facilitator days at your Atlanta campus or HQ.',
                'body' => 'On-sites inventory kits and agendas against the engagement.',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80',
            ],
            'manager-coaching-intensive' => [
                'title' => 'Manager Coaching Intensive',
                'summary' => 'Small-group coaching for people-leader habits.',
                'body' => 'Intensives store action plans so follow-ups stick.',
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
