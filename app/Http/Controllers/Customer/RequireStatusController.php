<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RequireStatusController extends Controller
{
    public function requireStatusIndex(){
        return view('customer.require_status.index');
    }
}
