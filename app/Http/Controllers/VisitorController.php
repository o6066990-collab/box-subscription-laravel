<?php

namespace App\Http\Controllers;

use App\Models\Box;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index()
    {
        // On récupère toutes les box enregistrées en base de données par l'admin
        $boxes = Box::all();

        // On envoie ces données à la vue welcome
        return view('welcome', compact('boxes'));
    }
}