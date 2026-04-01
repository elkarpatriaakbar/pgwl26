<?php

namespace App\Http\Controllers;

use App\Models\pointsModel;
use App\Models\polylinesModel;
use App\Models\polygonsModel;
use Illuminate\Http\Request;

class pageController extends Controller
{
    public function peta()
    {
        $data = [
            'title' => 'Peta',
            'points' => pointsModel::all(),
            'polylines' => polylinesModel::all(),
            'polygons' => polygonsModel::all(),
        ];
        return view('map', $data);
    }
    public function table()
    {
        $data = [
            'title' => 'Elkar | Tabel',
        ];
        return view('table', $data);
    }
}
