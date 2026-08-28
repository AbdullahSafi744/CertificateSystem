<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
namespace App\Http\Controllers;




use App\Models\Certificate;

class CertificateController extends Controller
{
    public function verify($barcode) {
   
        $certificate = Certificate::where('cert_barcode', $barcode)->first();

        if (!$certificate) {
            return response()->json([
                'status' => 'error',
                'message' => 'Fake Certificate! This ID does not exist in our system.'
            ], 404); 
        }

        $student = $certificate->student; 
        $template = $certificate->template;  

        return response()->json([
            'status' => 'success of certificate',
            'data' => [
                'student_name' => $student->name,
                'gender' => $student->gender,
                'course_name' => $student->course_name,
                'certificate_title' => $template->certificate_title,
                'organization_name' => $template->organization_name,
                'date' => $certificate->created_at->format('Y-m-d')
            ]
        ]);
    }
}
