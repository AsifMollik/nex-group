<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeeAllController extends Controller
{
    public function index()
    {
        $logos = [
            ['name' => 'NEX REAL ESTATE', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=NEX+REAL+ESTATE'],
            ['name' => 'Mechanix', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=Mechanix'],
            ['name' => 'fervent', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=fervent'],
            ['name' => 'NexKraft', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=NexKraft'],
            ['name' => 'ICT OLYMPIAD', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=ICT+OLYMPIAD'],
            ['name' => 'Nexfly', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=Nexfly'],
            ['name' => 'MindShaper', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=MindShaper'],
            ['name' => 'Toudmela', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=Toudmela'],
            ['name' => 'Bangla Barta', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=Bangla+Barta'],
            ['name' => 'NEXSTORY', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=NEXSTORY'],
            ['name' => 'TNN', 'url' => 'https://placehold.co/200x60/f9f9f9/3D3?text=TNN'],
            ['name' => 'nexAcademy', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=nexAcademy'],
            ['name' => 'BRAND', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=BRAND'],
            ['name' => 'NexSports', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=NexSports'],
            ['name' => 'CSG', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=CSG'],
            ['name' => 'Finance Tribune', 'url' => 'https://placehold.co/200x60/f9f9f9/333?text=Finance+Tribune'],
        ];

        return view('see-all', ['logos' => $logos]);
    }
}
