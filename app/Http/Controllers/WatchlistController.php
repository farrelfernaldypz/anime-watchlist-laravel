<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index()
    {
        $watchlist = Watchlist::orderBy('status', 'DESC')
            ->orderBy('updated_at', 'DESC')
            ->get();

        return view('watchlist.index', compact('watchlist'));
    }
    public function create()
    {
        return view('watchlist.tambah');
    }

    public function store(Request $request)
    {

        $ep_total = (int)$request->episode_total;
        $ep_nonton = (int)$request->episode_nonton;

        if ($ep_nonton > $ep_total) {
            $ep_nonton = $ep_total;
        }

        Watchlist::create([
            'judul' => $request->judul,
            'episode_total' => $ep_total,
            'episode_nonton' => $ep_nonton,
            'status' => $request->status,
            'rating' => $request->rating
        ]);

        return redirect('/watchlist');
    }

    public function edit($id)
    {
        $data = Watchlist::find($id);

        return view('watchlist.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {

        $anime = Watchlist::find($id);

        $ep_total = (int)$request->episode_total;
        $ep_nonton = (int)$request->episode_nonton;

        if ($ep_nonton > $ep_total) {
            $ep_nonton = $ep_total;
        }

        $anime->update([
            'judul' => $request->judul,
            'episode_total' => $ep_total,
            'episode_nonton' => $ep_nonton,
            'status' => $request->status,
            'rating' => $request->rating
        ]);

        return redirect('/watchlist');
    }

    public function destroy($id)
    {
        Watchlist::destroy($id);

        return redirect('/watchlist');
    }
}
