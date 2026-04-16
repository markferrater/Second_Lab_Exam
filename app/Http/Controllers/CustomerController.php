<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\customer_model;

class CustomerController extends Controller
{
    public function index(){
        $customer_data = customer_model::all();
        return view('customer.index', ['customer_data' => $customer_data]);
    }

    public function create(){
        return view('customer.create');
    }

    public function store(Request $request){
        //validate data
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required'
        ]);

        $new_customer = customer_model::create($data);

        return redirect()->route('customer.index')->with('success', 'Customer created!');
    }

    public function edit(customer_model $customer){
        return view('customer.edit',['customer' => $customer]);
    }

    public function update(customer_model $customer, Request $request){
        // validate data
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required'
        ]);

        $customer->update($data);

        return redirect(route('customer.index'))->with('success','update successfully');
    }

    public function delete(customer_model $customer){
        $customer->delete();

        return redirect(route('customer.index'))->with('success','delete successfully');
    }
}
