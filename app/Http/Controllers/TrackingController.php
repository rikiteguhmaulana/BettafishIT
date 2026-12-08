<?php

namespace App\Http\Controllers;

use App\Services\BinderbyteService;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function track(Request $request)
    {
        $request->validate([
            'courier' => 'required|string',
            'resi' => 'required|string',
        ]);

        $service = new BinderbyteService();
        $result = $service->trackPackage($request->courier, $request->resi);

        return view('tracking.index', [
            'result' => $result,
            'courier' => $request->courier,
            'resi' => $request->resi,
        ]);
    }
}
