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
            $favorites = Favorite::where('user_id',Auth::id())->with(['property'=>function($query){
                $query->with('images','architechture');
            },'user'])->get();

            return view('frontend.favorite.index', compact('favorites'));
        }
    }

    public function favoriteStore($id)
    {
        if (Auth::check() && $id) {
            $favorite              = new Favorite();
            $favorite->user_id     = Auth::id();
            $favorite->property_id = $id;

            if ($favorite->save()) {

                return redirect()->back()->with(['flash_success'=>'Property added to favorite list.']);
            }

                return redirect()->back()->with(['flash_warning'=>'Property not added to favorite list.']);
        }

        return response()->json(['success' => FALSE, 'message' => 'Please login'],
                500);
    }
    public function favoriteDelete($id)
    {
        if (Auth::check()) {
            if (Favorite::where('id',$id)->delete()) {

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