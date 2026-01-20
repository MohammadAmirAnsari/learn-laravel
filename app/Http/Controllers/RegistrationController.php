<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function registration(Request $request)
    {
        $request->validate([
            'name' => "required",
            'email' => "required|email",
            'password' => "required",
            'confirm_password' => "required|same:password"
        ]);
        echo "<pre>";
        print_r($request->all());

        $customer = new Customer();

        $customer->name =  $request['name'];
        $customer->email =  $request['email'];
        $customer->password =  md5($request['password']);
        $customer->country =  $request['country'];
        $customer->state =  $request['state'];
        $customer->address =  $request['address'];
        $customer->gender =  $request['gender'];
        $customer->dob =  $request['dob'];
        $customer->save();

        return redirect('/customer/view');
    }

    public function view() {
        $customer = Customer::all();
        $data = compact('customer');
        return view('customer-view')->with($data);
    }
}


