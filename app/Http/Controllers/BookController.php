<?php

namespace App\Http\Controllers;

use App\Imports\BookImport;
use App\Exports\BookExport;
use App\Models\Book;
use App\Models\Bookshelf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['books'] = Book::all();
        return view('books.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|min:1960|max:'.date('Y'),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'nullable|image',
            'bookshelf_id' => 'required',
            'status' => 'required'
        ]);

        if($request->hasFile('cover'))
        {
            $path = $request->file('cover')
            ->storeAs(
                'cover_buku/',
                'cover_book_'.time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::create($validated);

        if($request->save == true)
        {
            return redirect()->route('books.index');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['books'] = Book::findOrFail($id);
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.update', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $book = Book::findOrFail($id);

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|max:255',
        'year' => 'required|integer|min:1960|max:'.date('Y'),
        'publisher' => 'required|max:255',
        'city' => 'required|max:255',
        'cover' => 'nullable|image',
        'bookshelf_id' => 'required',
        'status' => 'required',
    ]);

    if($request->hasFile('cover'))
    {
        $path = $request->file('cover')
            ->storeAs(
                'cover_buku/',
                'cover_book_'.time().'.'.$request->file('cover')->extension(),
                'public'
            );

        $validated['cover'] = basename($path);
    }

    $book->update($validated);

    return redirect()->route('books.index');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function print()
    {
        $books = Book::all();

        $pdf = Pdf::loadView('books.print', compact('books'));
        return $pdf->download('daftar-buku.pdf');
    }

    public function export()
    {
        return Excel::download(new BookExport, 'daftar-buku.xlsx');
    }
    public function import(Request $excel)
    {
        $excel->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new BookImport, $excel->file('file'));

        return redirect()
            ->route('books.index')
            ->with('success', 'Data buku berhasil diimport');
    }

}
