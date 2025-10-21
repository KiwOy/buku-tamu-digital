<?php

namespace App\Http\Controllers;

use App\Models\Guest; // PENTING: Jangan lupa impor model Guest
use Illuminate\Http\Request;

class GuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Ambil semua data dari model Guest (tabel guests)
        $guests = Guest::all();

        // 2. Kirim data tersebut ke view 'guests.index'
        //    Pastikan folder view Anda adalah resources/views/guests/index.blade.php
        return view('guests.index', compact('guests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Nanti ini untuk menampilkan form tambah tamu
        // return view('guests.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Nanti ini untuk menyimpan data tamu baru
    }

    /**
     * Display the specified resource.
     */
    public function show(Guest $guest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guest $guest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guest $guest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guest $guest)
    {
        //
    }
}
