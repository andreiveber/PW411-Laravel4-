<?php

namespace App\Http\Controllers;

use App\Interfaces\MovieRepositoryInterface;
use App\Rules\RussianTitle;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected $movieRepository;

    public function __construct(MovieRepositoryInterface $movieRepository)
    {
        $this->movieRepository = $movieRepository;
    }

    public function index()
    {
        $movies = $this->movieRepository->getAll();
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.create');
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
        ]);

        $movie = $this->movieRepository->create($validated);
        return redirect()->route('admin.movies.show', $movie)->with('success', 'Фильм создан.');
    }

    public function show($id)
    {
        $movie = $this->movieRepository->getById($id);
        return view('admin.movies.show', compact('movie'));
    }

    public function edit($id)
    {
        $movie = $this->movieRepository->getById($id);
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', new RussianTitle],
            'description' => 'nullable|string',
            'start_age' => 'nullable|integer|min:0|max:18',
            'time' => 'nullable|integer|min:1',
            'issue' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|string',
            'genre_id' => 'nullable|exists:genres,id',
        ]);

        $movie = $this->movieRepository->update($id, $validated);
        return redirect()->route('admin.movies.show', $movie)->with('success', 'Фильм обновлён.');
    }

    public function destroy($id)
    {
        $this->movieRepository->delete($id);
        return redirect()->route('admin.movies.index')->with('success', 'Фильм удалён.');
    }
}