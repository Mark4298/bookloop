<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    /**
     * Create a new book listing
     */
    public function createBook(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'subject' => 'required|string|max:255',
                'class' => 'required|string|max:255',
                'college' => 'required|string|max:255',
                'price' => 'nullable|numeric|min:0',
                'description' => 'required|string',
                'condition' => 'required|string|in:Like New,Good,Fair,Poor',
                'photo' => 'required|string',
                'photos' => 'nullable|array',
                'photos.*' => 'string',
            ]);

            $photos = $validated['photos'] ?? [];
            if (!empty($photos)) {
                $photoData = json_encode($photos);
            } else {
                $photoData = json_encode([$validated['photo']]);
            }

            $book = Book::create([
                'user_id' => $request->user()->id,
                'title' => $validated['title'],
                'author' => $validated['author'],
                'subject' => $validated['subject'],
                'class' => $validated['class'],
                'college' => $validated['college'],
                'price' => $validated['price'] ?? 0,
                'description' => $validated['description'],
                'condition' => $validated['condition'],
                'photo' => $validated['photo'],
                'photos' => $photoData,
                'status' => 'Available',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Book listed successfully',
                'book' => $book,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book listing failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all books (with search and filter)
     */
    public function getBooks(Request $request)
    {
        $query = Book::where('status', 'Available');

        // Search by title, author, or subject
        if ($request->has('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        // Filter by subject
        if ($request->has('subject')) {
            $query->where('subject', $request->query('subject'));
        }

        // Filter by class
        if ($request->has('class')) {
            $query->where('class', $request->query('class'));
        }

        // Filter by condition
        if ($request->has('condition')) {
            $query->where('condition', $request->query('condition'));
        }

        // Filter by price range
        if ($request->has('min_price') && $request->has('max_price')) {
            $minPrice = $request->query('min_price');
            $maxPrice = $request->query('max_price');
            $query->whereBetween('price', [$minPrice, $maxPrice]);
        }

        // Sort options
        $sortBy = $request->query('sort_by', 'created_at');
        $sortOrder = $request->query('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $books = $query->with('user')->paginate(12);

        return response()->json([
            'status' => 'success',
            'books' => $books->items(),
            'pagination' => [
                'current_page' => $books->currentPage(),
                'total_pages' => $books->lastPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
            ],
        ], 200);
    }

    /**
     * Get a single book with seller info
     */
    public function getBook($id)
    {
        $book = Book::with('user')->find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'book' => $book,
        ], 200);
    }

    /**
     * Update a book listing (only by the owner)
     */
    public function updateBook(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found',
            ], 404);
        }

        if ($book->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            $validated = $request->validate([
                'title' => 'string|max:255',
                'author' => 'string|max:255',
                'subject' => 'string|max:255',
                'class' => 'string|max:255',
                'college' => 'string|max:255',
                'price' => 'nullable|numeric|min:0',
                'description' => 'string',
                'condition' => 'string|in:Like New,Good,Fair,Poor',
                'photo' => 'string',
                'status' => 'string|in:Available,Sold,Removed',
            ]);

            $book->update($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Book updated successfully',
                'book' => $book,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Delete a book listing (only by the owner)
     */
    public function deleteBook(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found',
            ], 404);
        }

        if ($book->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 403);
        }

        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Book deleted successfully',
        ], 200);
    }

    /**
     * Get books listed by the current user
     */
    public function getUserListedBooks(Request $request)
    {
        $books = Book::with('user')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'books' => $books,
        ], 200);
    }

    /**
     * Search books (duplicate for backward compatibility)
     */
    public function searchBooks(Request $request, $id)
    {
        return $this->getBooks($request);
    }
}
