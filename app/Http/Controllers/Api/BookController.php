<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Book;


class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():JsonResponse
    {
        $books=Book::withCount('category')->get();
        return response()->json([
            'status'=>'success',
            'data'=>$books,
        ]

        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'required|string|unique:books,isbn',
            'published_year' => 'required|integer|min:1000|max:' . date('Y'),
            'category_id'    => 'required|exists:categories,id',
        ]);

        $book=Book::create($validated);

        $book->load('category');

        return response()->json([
            'status'=>'success',
            'message' => 'Livre créé avec succès',
            'data'=> $book,
        ],201);


    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load('category');
        return response()->json([
            'status'=>'success',
            'data'=>$book,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
       public function update(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'title'          => 'sometimes|required|string|max:255',
            'author'         => 'sometimes|required|string|max:255',
            'isbn'           => 'sometimes|required|string|unique:books,isbn,' . $book->id,
            'published_year' => 'sometimes|required|integer|min:1000|max:' . date('Y'),
            'category_id'    => 'sometimes|required|exists:categories,id',
        ]);


        $book->update($validated);
        $book->load('category');


        return response()->json([
            'status'  => 'success',
            'message' => 'Livre mis à jour',
            'data'    => $book
        ]);
    }



    /**
     * Remove the specified resource from storage.
     */
        public function destroy(Book $book): JsonResponse
    {
        $book->delete();
        return response()->json([
            'status'  => 'success',
            'message' => 'Livre supprimé'
        ]);
    }
}



