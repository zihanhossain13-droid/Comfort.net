<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 public function register(Request $request) {
  $identifier=trim((string)$request->input('email'));
  $isEmail=filter_var($identifier,FILTER_VALIDATE_EMAIL)!==false;
  $rules=['name'=>'required|string|max:100','password'=>['required','confirmed',Password::min(6)]];
  if($isEmail){
   $rules['email']='required|email|max:190|unique:users,email';
  }else{
   $phone=preg_replace('/[\s().-]+/','',$identifier);
   if(!preg_match('/^\+?[0-9]{7,20}$/D',$phone)){
    return response()->json(['message'=>'Enter a valid email address or mobile number.','errors'=>['email'=>['Enter a valid email address or mobile number.']]],422);
   }
   $identifier=$phone;
   $request->merge(['phone'=>$identifier]);
   $rules['phone']='required|string|max:30|unique:users,phone';
  }
  $data=$request->validate($rules);
  $user=User::create([
   'name'=>$data['name'],
   'email'=>$isEmail?$identifier:null,
   'phone'=>$isEmail?null:$identifier,
   'password'=>$data['password'],
  ]); Auth::guard('admin')->logout(); Auth::login($user); $request->session()->regenerate();
  return response()->json(['message'=>'Registration successful','user'=>$user]);
 }
 public function login(Request $request) {
  $data=$request->validate(['email'=>'required|string|max:190','password'=>'required|string']);
  $identifier=trim($data['email']);
  if(filter_var($identifier,FILTER_VALIDATE_EMAIL)===false){
   $identifier=preg_replace('/[\s().-]+/','',$identifier);
  }
  $user=User::where('email',$identifier)->orWhere('phone',$identifier)->first();
  if(!$user||!Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Invalid email/mobile number or password'],422);
  if($user->is_admin) return response()->json(['message'=>'Administrators must sign in at /admin/login.','admin_login_url'=>url('/admin/login')],403);
  Auth::guard('admin')->logout();
  Auth::login($user,$request->boolean('remember'));
  $request->session()->regenerate(); return response()->json(['message'=>'Login successful','user'=>Auth::user()]);
 }
 public function logout(Request $request) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return response()->json(['message'=>'Logged out']); }
 public function me(Request $request)
 {
  $user = $request->user();
  // Guests get 200 + null (not 401) so the browser console stays free of errors.
  if (!$user) {
   return response('null', 200, ['Content-Type' => 'application/json']);
  }
  return response()->json($user);
 }
 public function updateProfile(Request $request) { $user=$request->user(); $data=$request->validate(["name"=>"sometimes|required|string|max:100","email"=>"sometimes|required|email|max:190|unique:users,email,".$user->id,"phone"=>"nullable|string|max:30","address"=>"nullable|string|max:500"]); $user->update($data); return response()->json(["user"=>$user]); }
public function orders(Request $request)
{
    $orders = \App\Models\Order::where(
        'user_id',
        $request->user()->id
    )
    ->with('items.product')
    ->latest()
    ->get();

    return response()->json($orders);
}
 }
