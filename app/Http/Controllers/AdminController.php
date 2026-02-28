<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;

class AdminController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        $categories = Category::all();
        $authors = Author::all();

        return view('admin', compact('books','categories','authors'));
    }
}




