<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use App\Exports\BooksExport;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function homeAllBooks(Request $request)
    {
        //ambil value input search name="search_movie"
        $title = $request->search_book;
        //cek jika input search ada isinya, maka cari data
        if ($title != "") {
            //LIKE mencari data yang mengandung kata tertentu
            // % depan : mencari kata di depan dan belakang
            $books = Book::where('title','LIKE','%'.$title.'%')->orderBy('created_at', 'DESC')->get();
        } else {
            $books = Book::orderBy('created_at','DESC')->get();
        }
        return view('home_books', compact('books'));
    }


    public function index()
    {
        //
        $books = Book::all();
        if (auth()->user()->role === 'admin')
        {
            return view('admin.book.index', compact('books'));
        }

        if (auth()->user()->role === 'author')
        {
            return view('author.book.index', compact('books'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('author.book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi
        $request->validate([
            'title' => 'required',
            'author_name' =>'required',
            'isbn' => 'required|numeric',
            'description' => 'required|min: 10',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp,svg, avif',
        ], [
            'title.required' => 'judul buku harus diisi',
            'author_name.required' => 'Nama penulis harus diisi',
            'isbn.required' => 'No ISBN harus diisi',
            'isbn.numeric' => 'No ISBN harus diisi dengan angka',
            'description.required' => 'Sinopsis buku harus diisi',
            'description.min' => 'Sinopsis buku harus diisi minimal 10 karakter',
            'cover_image.required' => 'Cover buku harus diisi',
            'cover_image.mimes' => 'Cover harus diisi dengan JPG/JPEG/PNG/WEBP/SVG',
        ]);
        $gambar = $request->file('cover_image');
        $namaGambar = Str::random(5) . "cover_image." . $gambar->getClientOriginalExtension();
        $path = $gambar->storeAs('cover_image', $namaGambar, 'public');

        $createData = Book::create([
            'title' => $request->title,
            'author_name' => $request->author_name,
            'isbn' => $request->isbn,
            'price' => $request->price,
            'description' => $request->description,
            'cover_image' => $path,
        ]);
        if($createData) {
            return redirect()->route('author.books_author.index')->with('success', 'Berhasil membuat data buku!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $book = Book::find($id);
        {
            return view('author.book.edit', compact('book'));
        }


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //dd digunakan ketika mau cek data beneran data ada atau tidak sama kaya console.log
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'author_name' => 'required',
            'isbn' => 'required|numeric',
            //mimes -> bentuk file yang diizinkan untuk upload
            'cover_image' => 'mimes:jpg,jpeg,png,webp,svg, avif',
            'description' => 'required|min:10',
        ],[
            'title.required' => 'Judul Buku harus diisi',
            'author_name.required' => 'Nama Penulis harus diisi',
            'isbn.required' => 'No ISBN harus diisi',
            'isbn.numeric' => 'No ISBN harus diisi dengan angka',
            'cover_image.mimes' => 'Cover buku harus diisi dengan JPG/JPEG/PNG/WEBP/SVG',
            'description.required' => 'Sinopsis buku harus diisi',
            'description.min' => 'Sinopsis buku harus diisi minimal 10 karakter',
        ]);
        //data sebelumnya
        $book = Book::find($id);
        if($request->hasFile('cover_image')) {
            //storage_path() :cek apakah file sebelumnya ada di folder storage/app/public
            $fileSebelumnya = storage_path('app/public/' . $book->cover_image);
            if (file_exists($fileSebelumnya)){
                //hapus file sebelumnya
                unlink($fileSebelumnya);
            }

                //ambil file yang di upload = $request->file('name_input)
                $gambar = $request->file('cover_image');
                //buat nama baru di filenya, agar menghindari nama file yang sama
                //nama file yang diinginkan = <random>-poster.png
                //getClientOriginalExtension() = mengambil ekstensi file (png/jpd/dll)
                $namaGambar = 'cover_image-' . Str::random(5) . '.' . $gambar->getClientOriginalExtension();
                //simpan ke storage, nama file gunakan nama file baru
                //storeAs('namafolder', $namafile ,'public') : format menyimpan file
                $path = $gambar->storeAs('cover_image', $namaGambar, 'public');
            }

        $updateData = $book->update([
            'title' => $request->title,
            'author_name' => $request->author_name,
            'isbn' => $request->isbn,
            'price' => $request->price,
            //?? sebelum ?? (if) setelah ?? (else)
            //kalau ada $path (poster baru), ambil data baru, kalau tidak ada ambil dari data $movie sebelumnya
            'cover_image' => $request->hasFile('cover_image') ? $path : $book->cover_image,
            'description' => $request->description,
        ]);
        if ($updateData) {
            return redirect()->route('author.books_author.index')->with('success', 'Berhasil mengubah data film!');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $deleteData = Book::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('author.books_author.index')->with('success', 'Berhasil menghapus data buku');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi!');
        }
    }

        public function trash()
        {
            // ORM yang digunakan terkait softdeletes
            // onlyTrashed()-> filter data yang sudah dihapus, delete_at BUKAN NULL
            // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal pada deleted_at)
            // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya
            $bookTrash = Book::onlyTrashed()->get();
            return view('author.book.trash', compact('bookTrash'));
        }

        public function restore($id)
        {
            $book = Book::onlyTrashed()->find($id);
            $book->restore();
            return redirect()->route('author.books_author.index')->with('success', 'Berhasil mengembalikan data!');
        }

        public function deletePermanent($id)
        {
            $book = Book::onlyTrashed()->find($id);
            if(!$book) {
                return redirect()->back()->with('failed','Data tidak ditemukan!');
            }
            //hapus file poster dari storage
            if($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $book->forceDelete();
            return redirect()->back()->with('success','Berhasil menghapus data secara permanen!');
        }


    public function home( )
    {
        $books = Book::orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('books'));
    }

        public function detail($id)
        {
            $book = Book::with('reviews')->findOrFail($id);

            // hitung rata-rata rating
            $rating = $book->reviews->avg('rating') ?? 0;

            return view('categories.detail-categorie', compact('book', 'rating'));
        }

    public function exportAuthorBooks()
    {
        return Excel::download(new BooksExport, 'books_author.xlsx');
    }

    public function exportBooks()
    {
        return Excel::download(new BooksExport, 'books.xlsx');
    }

    public function datatables()
    {
        $books = Book::query();
        return DataTables::of($books)
        ->addIndexColumn()
        ->addColumn('cover_img', function($book) {
            $url = asset('storage/'. $book->cover_image);
            return '<img src=" ' . $url . '" width="70">';
        })
        ->addColumn('action', function($book) {
            $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal(' .json_encode($book) . ')\'>Detail</button>';
            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail .'</div>';
        })
        ->rawColumns(['cover_img', 'action'])
        ->make(true);
    }

}
