<?php
namespace App\Http\Controllers;
use App\Models\{CartItem,Product};
use Illuminate\Http\Request;
class CartController extends Controller {
 public function index(Request $r){if(!$r->user()){return response()->json(["guest"=>true,"items"=>[]]);}return CartItem::with("product")->where("user_id",$r->user()->id)->get();}
 public function store(Request $r){$d=$r->validate(["product_id"=>"required|exists:products,id","quantity"=>"required|integer|min:1"]); $p=Product::where("is_active",true)->findOrFail($d["product_id"]); $item=CartItem::firstOrNew(["user_id"=>$r->user()->id,"product_id"=>$p->id]); if($item->exists){return response()->json($item->load("product"),200);} $item->quantity=$d["quantity"]; $item->save(); return response()->json($item->load("product"),201);}
 public function update(Request $r,CartItem $cartItem){abort_unless((int)$cartItem->user_id===(int)$r->user()->id,403);$d=$r->validate(["quantity"=>"required|integer|min:1"]);$cartItem->update($d);return $cartItem->load("product");}
 public function destroy(Request $r,CartItem $cartItem){abort_unless((int)$cartItem->user_id===(int)$r->user()->id,403);$cartItem->delete();return response()->json(["message"=>"Removed"]);}
}
