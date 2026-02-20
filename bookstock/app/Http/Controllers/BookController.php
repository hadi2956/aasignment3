<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // এটি অবশ্যই লাগবে ডাটাবেস ব্যবহারের জন্য

class BookController extends Controller
{
    // ১. সব বইয়ের তালিকা দেখানো (Index)
    public function index()
    {
        // Join ব্যবহার করে ক্যাটাগরি এবং লেখকের নামসহ ডাটা আনা (রুল ৩.২)
        $books = DB::table('books')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->select('books.*', 'categories.name as category_name', 'authors.name as author_name')
            ->get();

        return view('books.index', compact('books'));
    }

    // ২. বই তৈরির ফর্ম দেখানো (Create)
    public function create()
    {
        $categories = DB::table('categories')->get();
        $authors = DB::table('authors')->get();
        return view('books.create', compact('categories', 'authors'));
    }

    // ৩. ডাটাবেসে বই সেভ করা (Store)
    public function store(Request $request)
    {
        // ভ্যালিডেশন
        $request->validate([
            'title' => 'required',
            'isbn' => 'required|unique:books,isbn',
            'category_id' => 'required',
            'author_id' => 'required',
            'description' => 'required',
            'published_at' => 'required|date',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // ইমেজ আপলোড (রুল ৬)
        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('covers', 'public');
        }

        // ডাটা ইনসার্ট
        DB::table('books')->insert([
            'title' => $request->title,
            'isbn' => $request->isbn,
            'category_id' => $request->category_id,
            'author_id' => $request->author_id,
            'description' => $request->description,
            'published_at' => $request->published_at,
            'cover_image' => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    // ৪. নির্দিষ্ট বইয়ের বিস্তারিত দেখানো (Show)
    public function show($id)
    {
        $book = DB::table('books')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->select('books.*', 'categories.name as category_name', 'authors.name as author_name', 'authors.bio as author_bio')
            ->where('books.id', $id)
            ->first();

        if (!$book) {
            return redirect()->route('books.index')->with('error', 'Book not found!');
        }

        return view('books.show', compact('book'));
    }

    // ৫. বই এডিটের ফর্ম দেখানো (Edit)
    public function edit($id)
    {
        $book = DB::table('books')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        $authors = DB::table('authors')->get();

        if (!$book) {
            return redirect()->route('books.index')->with('error', 'Book not found!');
        }

        return view('books.edit', compact('book', 'categories', 'authors'));
    }

    // ৬. বই আপডেট করা (Update)
    public function update(Request $request, $id)
    {
        // ভ্যালিডেশন - ISBN আপডেটের সময় unique চেক করা হবে না ঐ একই রেকর্ডের জন্য
        $request->validate([
            'title' => 'required',
            'isbn' => 'required|unique:books,isbn,' . $id,
            'category_id' => 'required',
            'author_id' => 'required',
            'description' => 'required',
            'published_at' => 'required|date',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // ইমেজ আপলোড (যদি নতুন ইমেজ দেওয়া হয়)
        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('covers', 'public');
        }

        // ডাটা আপডেট
        $updateData = [
            'title' => $request->title,
            'isbn' => $request->isbn,
            'category_id' => $request->category_id,
            'author_id' => $request->author_id,
            'description' => $request->description,
            'published_at' => $request->published_at,
            'updated_at' => now(),
        ];

        // যদি নতুন ইমেজ আপলোড করা হয় তবেই ইমেজ পাথ আপডেট করা হবে
        if ($imagePath) {
            $updateData['cover_image'] = $imagePath;
        }

        DB::table('books')->where('id', $id)->update($updateData);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    // ৭. বই ডিলিট করা (Destroy)
    public function destroy($id)
    {
        DB::table('books')->where('id', $id)->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}