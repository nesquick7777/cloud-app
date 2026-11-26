<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;

class AdminController extends Controller
{
    public function documents()
    {
        $documents = Document::with('user')->latest()->paginate(5);

        return view('admin.documents', ['documents' => $documents]);
    }

    public function users()
    {
        $users = User::whereHas('roles', fn ($query) => $query->where('name', 'user'))
            ->withCount('documents')
            ->withSum('documents', 'size')
            ->orderBy('username')
            ->get();

        return view('admin.users', ['users' => $users]);
    }
}