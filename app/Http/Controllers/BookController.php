<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['author','category']);

        // 🔎 Category Filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 🔎 Author Filter
        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }

        $books = $query->latest()
                       ->paginate(6)
                       ->withQueryString(); // filter ধরে রাখবে pagination এ

        $authors = Author::all();
        $categories = Category::all();

        return view('books.index', compact('books','authors','categories'));
    }


    public function create()
    {
        $authors = Author::all();
        $categories = Category::all();

        return view('books.create', compact('authors', 'categories'));
    }


  public function store(Request $request)
{
    $validatedData = $request->validate([
    'title' => 'required|string|max:255',
    'isbn' => 'required|string|max:50|unique:books',
    'author_id' => 'required|exists:authors,id',
    'category_id' => 'required|exists:categories,id',
    'cover_image' => 'nullable|mimes:jpg,jpeg,png,webp,jfif|max:10240',
    'description' => 'nullable|string',
    'published_at' => 'nullable|date',
]);
 //dd($request->file('cover_image')->getError());
    // Image Upload
    if ($request->hasFile('cover_image')) {
        $validatedData['cover_image'] =
            $request->file('cover_image')->store('books', 'public');
    }

    Book::create($validatedData);

    return redirect()->route('admin.index')
                     ->with('success', 'Book created successfully.');
}

    public function show(string $id)
    {
        $book = Book::with(['author','category'])->findOrFail($id);
        return view('books.show', compact('book'));
    }


    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        $authors = Author::all();
        $categories = Category::all();

        return view('books.edit', compact('book','authors','categories'));
    }





public function update(Request $request, string $id)
{
    $book = Book::findOrFail($id);

    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'isbn' => 'required|string|max:50|unique:books,isbn,'.$book->id,
        'author_id' => 'required|exists:authors,id',
        'category_id' => 'required|exists:categories,id',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:8048',
        'description' => 'nullable|string',
        'published_at' => 'nullable|date',
    ]);

    // ✅ যদি নতুন image upload করা হয়
    if ($request->hasFile('cover_image')) {

        // পুরানো image delete
        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        // নতুন image store
        $validatedData['cover_image'] =
            $request->file('cover_image')->store('books', 'public');
    }

    $book->update($validatedData);

    return redirect()->route('admin')
                     ->with('success', 'Book updated successfully.');
}







    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('admin')
                         ->with('success', 'Book deleted successfully.');
    }
}