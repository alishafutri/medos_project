<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function showProfile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|confirmed|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        // Redirect ke halaman home setelah update
        return redirect()->route('home')->with('success', 'Profile berhasil diperbarui!');
    }


    public function signUp(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min: 3',
            'last_name' => 'required|min: 3',
            'email' => 'required|email: dns',
            'password' => 'required|min: 8',
        ], [
            'first_name.required' => 'nama depan wajib diisi',
            'first_name.min' => 'nama depan wajib diisi dengan 3 karakter',
            'last_name.required' => 'nama belakang wajib diisi',
            'last_name.min' => 'nama belakang wajib diisi minimal 3 karakter',
            'email.required' => 'email wajib diisi',
            'email.email' => 'email wajib diisi dengan email valid',
            'password.required' => 'password wajib diisi',
            'password.min' => 'password wajib diisi minimal 8 karakter',

        ]);

        $createData = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun, silahkan login');
        } else {
            return redirect()->route('signup')->with('failed', 'Gagal memproses data! silahkan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required'
        ], [
            'email.required' =>'email wajib diisi',
            'password' => 'password wajib diisi'
        ]);

        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
            } elseif (Auth::user()->role == 'author'){
                return redirect()->route('author.dashboard')->with('success', 'Berhasil login!');
            }

            else{
                return redirect()->route('home')->with('success', 'Berhasil login!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal! pastikan email dan password sesuai');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda sudah logout! Silahkan login kembali untuk akses lengkap');
    }

    public function index()
    {
        // return view('admin.user.index');
        $user = User::whereIn('role', ['admin', 'author'])->get();
        return view('admin.user.index', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required'
         ],
         [
        'name.required' => 'Nama wajib diisi',
        'name.min' => 'Nama diisi minimal 3 karakter',
        'email.required' => 'Email wajib diisi',
        'email.email' => 'Email diisi dengan data valid',
        'password.required' => 'Password wajib diisi'
         ]);
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'author'
        ]);

        if($createData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil tambah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::find($id);
        return view('admin.user.edit', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'name' => 'required',
        'email' => 'required|email:dns'
    ], [
        'name.required' => 'Nama lengkap wajib diisi',
        'email.required' => 'Email wajib diisi',
        'email.email' => 'Email diisi dengan data valid'
    ]);

    $data = [
        'name'  => $request->name,
        'email' => $request->email,
    ];

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    $updateData = User::where('id', $id)->update($data);

    if ($updateData) {
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data!');
    } else {
        return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus data buku');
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
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success','Berhasil menghapus data secara permanen!');
    }

    public function export()
    {
        // nama file yang akan diunduh
        $fileNama = 'data-pengguna.xlsx';
        //proses unduh
        return Excel::download(new UserExport, $fileNama);
    }

    public function datatables()
    {
        $users = User::query();
        return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('action', function($user) {
            $btnEdit = ' <a href="' . route('admin.users.edit', $user->id) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action = "' . route('admin.users.delete', $user->id) . '" method = "POST" style="display:inline-block">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete .'</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }
}
