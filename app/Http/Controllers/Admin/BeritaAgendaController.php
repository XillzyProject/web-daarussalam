<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BeritaAgendaRequest;
use App\Models\BeritaAgenda;
use App\Services\CmsImageService;
use App\Services\SlugService;
use Illuminate\Support\Facades\Gate;

class BeritaAgendaController extends Controller
{
    public function __construct(private CmsImageService $images, private SlugService $slugs) {}

    public function index()
    {
        Gate::authorize('manage-news-events-admin');

        return view('admin.berita-agenda.index', ['items' => BeritaAgenda::with('user')->latest()->get()]);
    }

    public function create()
    {
        Gate::authorize('manage-news-events-admin');

        return view('admin.berita-agenda.create', ['item' => new BeritaAgenda]);
    }

    public function store(BeritaAgendaRequest $request)
    {
        Gate::authorize('manage-news-events-admin');

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->slugs->generateUniqueSlug($data['judul']);
        $this->images->save(new BeritaAgenda, $data);

        return redirect()->route('admin.berita-agenda.index');
    }

    public function edit(BeritaAgenda $berita_agenda)
    {
        Gate::authorize('manage-news-events-admin');

        return view('admin.berita-agenda.edit', ['item' => $berita_agenda]);
    }

    public function update(BeritaAgendaRequest $request, BeritaAgenda $berita_agenda)
    {
        Gate::authorize('manage-news-events-admin');

        $data = $request->validated();
        if ($data['judul'] !== $berita_agenda->judul) {
            $data['slug'] = $this->slugs->generateUniqueSlug($data['judul'], $berita_agenda);
        }
        $this->images->save($berita_agenda, $data);

        return redirect()->route('admin.berita-agenda.index');
    }

    public function destroy(BeritaAgenda $berita_agenda)
    {
        Gate::authorize('manage-news-events-admin');
        $this->images->delete($berita_agenda);

        return redirect()->route('admin.berita-agenda.index');
    }
}
