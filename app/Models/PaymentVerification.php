<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PaymentVerification extends Model {
 protected $fillable=['order_id','waiter_id','amount','payment_method','notes','status','verified_by','verified_at'];
 protected $casts=['amount'=>'decimal:2','verified_at'=>'datetime'];
}
