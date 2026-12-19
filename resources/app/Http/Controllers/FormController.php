<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Frontform;

class FormController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function submitForm(Request $request)
    {
        $input = $request->all();
        //echo '<pre>';print_r($input);die;
        $data['formType'] = $input['formType'];
        unset($input['formType']);
        unset($input['_token']);
        $data['formData'] = serialize($input);
        Frontform::create($data);
        return redirect()->route('enquiry-form')->with(['formSuccessMessage' => 'Enquiry submitted successfully!']);
    }
}
