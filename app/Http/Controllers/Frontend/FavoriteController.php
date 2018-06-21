<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use Auth;

class FavoriteController extends Controller
{

    public function index()
    {
        if(Auth::check()){
            $favorites = Favorite::where('user_id',Auth::id())->with('property','user')->get();

            return view('frontend.favorite.index', compact('favorites'));
        }
    }

    public function favoriteStore(Request $request)
    {
        if (Auth::check()) {

            $favorite              = new Favorite();
            $favorite->user_id     = access()->user()->id;
            $favorite->property_id = $request->property_id;

            if ($favorite->save) {

                return response()->json(['success' => true, 'message' => 'Property added as a favorite, Thanks'],
                        200);
            }

            return response()->json(['success' => true, 'message' => 'Property added as a favorite, Failed'],
                    500);
        }

        return response()->json(['success' => FALSE, 'message' => 'Please login'],
                500);
    }
}