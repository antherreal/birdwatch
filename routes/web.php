<?php

use App\Models\Sighting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('map');
});

Route::get('/api/sightings', function (Request $request) {
    $q = $request->query('q');
    $query = Sighting::query();
    if ($q) {
        $query->where('species', 'like', "%{$q}%");
    }
    return response()->json($query->latest()->get());
});