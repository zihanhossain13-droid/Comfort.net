<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model { protected $fillable=['user_id','customer_name','email','phone','address','total','status','payment_method','city','area','postal_code','access_token'];
 protected $hidden=['access_token']; protected $casts=['total'=>'decimal:2']; public function user(){return $this->belongsTo(User::class);}
 public function items(){return $this->hasMany(OrderItem::class);} }
