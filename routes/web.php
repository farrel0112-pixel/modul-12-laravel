<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->middleware('throttle:5,1')
    ->name('login.authenticate');

// Halaman setelah login
Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        return redirect()->route('employees.index');
    })->name('home');

    // Data Karyawan - DataTables Server Side
    Route::get('/getEmployees', [EmployeeController::class, 'getData'])
        ->name('employees.getData');

    // CRUD Karyawan
    Route::resource('employees', EmployeeController::class);

    // My Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Logout
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    // Local Disk
    Route::get('/local-disk', function () {
        Storage::disk('local')->put('local-example.txt', 'This is local example content');
        return Storage::disk('local')->path('local-example.txt');
    });

    // Public Disk
    Route::get('/public-disk', function () {
        Storage::disk('public')->put('public-example.txt', 'This is public example content');
        return Storage::disk('public')->url('public-example.txt');
    });

    // Retrieve File
    Route::get('/retrieve-local-file', function () {
        return Storage::disk('local')->get('local-example.txt');
    });

    Route::get('/retrieve-public-file', function () {
        return Storage::disk('public')->get('public-example.txt');
    });

    // Download File
    Route::get('/download-local-file', function () {
        return Storage::disk('local')->download('local-example.txt');
    });

    Route::get('/download-public-file', function () {
        return Storage::disk('public')->download('public-example.txt');
    });

    // File URL
    Route::get('/file-url', function () {
        return Storage::disk('public')->url('public-example.txt');
    });

    // File Size
    Route::get('/file-size', function () {
        return Storage::disk('local')->size('local-example.txt');
    });

    // File Path
    Route::get('/file-path', function () {
        return Storage::disk('local')->path('local-example.txt');
    });

    // Form Upload Example
    Route::get('/upload-example', function () {
        return '
            <h2>Upload Image Example</h2>
            <form action="/upload-example" method="POST" enctype="multipart/form-data">
                ' . csrf_field() . '
                <input type="file" name="image" accept="image/*" required>
                <button type="submit">Upload</button>
            </form>
        ';
    });

    // Proses Upload Example
    Route::post('/upload-example', function (Request $request) {
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        $path = $request->file('image')->store('avatars', 'public');

        return 'Image uploaded successfully: ' . $path;
    });

    // Delete Local File
    Route::get('/delete-local-file', function () {
        Storage::disk('local')->delete('local-example.txt');
        return 'Local file deleted successfully';
    });

    // Delete Public File
    Route::get('/delete-public-file', function () {
        Storage::disk('public')->delete('public-example.txt');
        return 'Public file deleted successfully';
    });

});
