<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actor;
use App\Models\Movie;
use App\Repositories\Movie\MovieRepository;
use Illuminate\Http\Request;
use App\Rules\RussianTitle;

class MovieController extends Controller
{
    public function __construct(
        private MovieRepository $movieRepository,
    )
    {
    }

    public function index()
    {
        $movies = Movie::query()->paginate(20);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $actors = Actor::query()
            ->select(['id', 'first_name', 'last_name', 'surname'])
            ->get();

        return view('admin.movies.create', compact('actors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', new RussianTitle],
            'description' => 'nullable|string',
            'start_age' => 'nullable|integer|min:0|max:18',
            'time' => 'nullable|integer|min:1',
            'issue' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|string',
            'genre_id' => 'nullable|exists:genres,id',
            'actors' => 'nullable|array',
            'actors.*' => 'exists:actors,id',
        ]);

        $movie = $this->movieRepository->store($validated);
        return redirect()->route('admin.movies.show', $movie)->with('success', 'Фильм создан.');
    }

    public function show(Movie $movie)
    {
        return view('admin.movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        $actors = Actor::query()->get();
        return view('admin.movies.edit', compact('movie', 'actors'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', new RussianTitle],
            'description' => 'nullable|string',
            'start_age' => 'nullable|integer|min:0|max:18',
            'time' => 'nullable|integer|min:1',
            'issue' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|string',
            'genre_id' => 'nullable|exists:genres,id',
            'actors' => 'nullable|array',
            'actors.*' => 'exists:actors,id',
        ]);

        $this->movieRepository->update($movie, $validated);
        return redirect()->route('admin.movies.show', $movie)->with('success', 'Фильм обновлён.');
    }

    public function destroy(Movie $movie)
    {
        $this->movieRepository->delete($movie);
        return redirect()->route('admin.movies.index')->with('success', 'Фильм удалён.');
    }
}