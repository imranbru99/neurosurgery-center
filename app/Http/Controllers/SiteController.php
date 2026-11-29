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

        return back()->with('success', 'Thanks! Cranora will follow up within one business day.');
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
            'cranial-tumor-pathway' => [
                'title' => 'Cranial Tumor Pathway',
                'summary' => 'Tumor board to OR with imaging clocks.',
                'body' => 'Cranora attaches MRI dates and pathology notes on the cranial job.',
                'image' => 'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=1600&q=80',
            ],
            'spine-decompression-fusion' => [
                'title' => 'Spine Decompression/Fusion',
                'summary' => 'Cervical and lumbar OR pathways.',
                'body' => 'Spine jobs document levels and implant lots.',
                'image' => 'https://images.unsplash.com/photo-1493770348161-369560ae357d?auto=format&fit=crop&w=1600&q=80',
            ],
            'stereotactic-navigation-or' => [
                'title' => 'Stereotactic Navigation OR',
                'summary' => 'Navigation-guided cranial/spine blocks.',
                'body' => 'Navigation cases verify kit inventory before incision.',
                'image' => 'https://images.unsplash.com/photo-1581009146145-b5ef57577c0c?auto=format&fit=crop&w=1600&q=80',
            ],
            'shunt-hydrocephalus-care' => [
                'title' => 'Shunt / Hydrocephalus Care',
                'summary' => 'Shunt placement and revision pathways.',
                'body' => 'Shunt jobs publish valve settings beside invoices.',
                'image' => 'https://images.unsplash.com/photo-1540496919309-821875c9a919?auto=format&fit=crop&w=1600&q=80',
            ],
            'trigeminal-pain-neurosurgery' => [
                'title' => 'Trigeminal / Pain Neurosurgery',
                'summary' => 'Facial pain and rhizotomy pathways.',
                'body' => 'Pain cases schedule follow-ups next to the claim.',
                'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1600&q=80',
            ],
            'icu-step-down-coord' => [
                'title' => 'ICU Step-Down Coord',
                'summary' => 'Post-op ICU to floor handoffs.',
                'body' => 'Step-down slots publish bed ETAs on the perioperative file.',
                'image' => 'https://images.unsplash.com/photo-1544027993-37dbfe43562a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
