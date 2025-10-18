<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Http\Request;



class PaymentInvoices extends Model

{

    use HasFactory;

    protected $table = 'payment_invoices';

    protected $guarded = [];


}

