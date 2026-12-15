<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json(['message' => 'Catatan Belajarku API. See /api for endpoints.']));
