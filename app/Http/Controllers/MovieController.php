<?php

namespace App\Http\Controllers;

use App\Interfaces\CategoryRepositoryInterface;
use App\Services\MovieService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class MovieController extends Controller
{
    protected $movieService;
    protected $categoryRepository;

    public function __construct(MovieService $movieService, CategoryRepositoryInterface $categoryRepository)
    {
        $this->movieService = $movieService;
        $this->categoryRepository = $categoryRepository;
    }

    public function index(Request $request)
    {
        $movies = $this->movieService->searchPaginated($request->get('search'));
        return view('movies.index', compact('movies'));
    }

    public function show($id)
    {
        $movie = $this->movieService->findById($id);
        return view('movies.show', compact('movie'));
    }

    public function create()
    {
        $categories = $this->categoryRepository->getAll();
        return view('movies.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), array_merge(
            ['id' => ['required', 'string', 'max:255', Rule::unique('movies', 'id')]],
            $this->movieValidationRules(true)
        ));

        if ($validator->fails()) {
            return redirect('/movies/create')
                ->withErrors($validator)
                ->withInput();
        }

        $this->movieService->create($request->all(), $request->file('foto_sampul'));

        return redirect('/')->with('success', 'Data berhasil disimpan');
    }

    public function adminIndex()
    {
        $movies = $this->movieService->getAllPaginated(10);
        return view('movies.data', compact('movies'));
    }

    public function edit($id)
    {
        $movie = $this->movieService->findById($id);
        $categories = $this->categoryRepository->getAll();
        return view('movies.edit', compact('movie', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), $this->movieValidationRules(false));

        if ($validator->fails()) {
            return redirect("/movies/edit/{$id}")
                ->withErrors($validator)
                ->withInput();
        }

        $this->movieService->update($id, $request->all(), $request->file('foto_sampul'));

        return redirect('/movies/data')->with('success', 'Data berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->movieService->delete($id);
        return redirect('/movies/data')->with('success', 'Data berhasil dihapus');
    }

    private function movieValidationRules(bool $isCreate): array
    {
        return [
            'judul' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'sinopsis' => 'required|string',
            'tahun' => 'required|integer',
            'pemain' => 'required|string',
            'foto_sampul' => $isCreate ? 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120' : 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ];
    }
}
