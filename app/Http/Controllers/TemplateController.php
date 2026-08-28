<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
// use SebastianBergmann\Template\Template;
use App\Models\Template;
use Illuminate\Support\Str;
class TemplateController extends Controller
{
    //

                public function index(){

                    $templates = Template::all();

                    return response()->json([
                        'status' => 'success',
                        'data' => $templates
                    ]);
                }

    public function verify($barcode){

    $template = Template::where('barcode', $barcode)->first();

    if (!$template) {
        return response()->json([
            'status' => 'error',
            'message' => 'Certificate not found or invalid barcode.'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $template
    ]);
}


    public function createTemplate(){
        return view('Certificate.template');
    }
 
    public function store(Request $request){

    $request->validate([
    
        'certificate_title'  => 'required|string|max:255',
        'organization_name'  => 'required|string|max:255',
        'description'        => 'nullable|string',
        'certificate_date'   => 'required|date',
        'gender'             => 'required|in:male,female,both',
        'logo_path'          => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $logoPath = null;
    if ($request->hasFile('logo_path')) {
        $logoPath = $request->file('logo_path')->store('logos', 'public');
    }

   
   $template =   Template::create([
        'template_name'      => $request->name,
        'certificate_title'  => $request->certificate_title,
        'organization_name'  => $request->organization_name,
        'description'        => $request->description,
        'certificate_date'   => $request->certificate_date,
        'gender'             => $request->gender,
        'logo_path'          => $logoPath,
        'is_active'          => true, 
    ]);

     return response()->json([
        'status' => 'success ',
        'message' => 'Template created successfully!',
        'data' => $template
    ], 201);
}
}
