<?php

use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Note;

Route::get('/', function(){
    // $note = Note::where('status', 'pending')->get();
    $note = Note::query()->when(request('status'), function($query, $status){
        $query->where('status', $status);
    })->get();
    
    // dd($note);
    // return $note;
    // $note = Note::find(2);
    // $note = DB::table('notes')->where('status', 'pending')->get();
    // dd($note);
    // return $note[1]->description;
    return view('notes', [
        'notes' => $note,
    ]);
});

Route::post('/notes', function(){
    $note = request('note');
    Note::create([
        'description' => $note,
        'status' => 'pending'
    ]);
    return redirect('/');
});

Route::get('/delete-all', function(){
    session()->forget('notes');
    return redirect('/');
});

// Route::get('/', function(){
//     $note = session()->get('notes', []);
//     return view('notes', [
//         'notes' => $note,
//     ]);
// });

// Route::post('/notes', function(){
//     // dd(request()->all());
//     $note = request('note');
//     // $note = Request::input('note');
//     // $note = $request->input('note');
//     session()->push('notes', $note);
//     return redirect('/');
// });

// Route::get('/delete-all', function(){
//     session()->forget('notes');
//     return redirect('/');
// });

// Route::view('/', 'home');

// Route::view('/contact', 'contact', [
//     'greeting' => 'Hello',
//     'person' => request('person', 'World'),
// ]);

// Route::get('/', function () {
//     return view('home');
// });

// Route::get('/about', function(){
//     return view('about');
// });

// Route::get('/contact', function(){
//     return view('contact', [
//         'tasks' => []
//     ]);
// });

// Route::get('/contact', function(){
//     return view('contact', [
//     'greeting' => 'Hello',
//     'person' => request('person', 'World'),
// ]);
// });

// Route::get('/contact', function(){
//     return view('contact');
// });