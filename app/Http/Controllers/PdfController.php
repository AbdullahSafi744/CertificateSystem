<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Template;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use App\Models\Certificate;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendCertificate;

class PdfController extends Controller{

public function generate(Request $request){

    $templateId = $request->template_id;
    $studentIds = $request->student_ids ?? [];

    $template = Template::find($templateId);
    $students = Student::whereIn('id', $studentIds)->get();

    foreach ($students as $student) {
    
    //   This line attaches the barcode to the student
        
       $certificate =   Certificate::create([
            'student_id' => $student->id,
            'template_id' => $template->id,
            'cert_barcode' => 'TEMP-' . time()
        ]);
          $serialNumber = 'CERT-' . str_pad($certificate->id, 6, '0', STR_PAD_LEFT);
          $certificate->update(['cert_barcode' => $serialNumber]);
          $student->barcode = $serialNumber;

           $singlePdf = Pdf::loadView('CertificatePDF.pdf', [
            'template' => $template,
            'students' => [$student] 
        ]);

        $email = new SendCertificate($student);

        $email->attachData($singlePdf->output(), 'certificate.pdf', [
            'mime' => 'application/pdf',
        ]);

        Mail::to($student->email)->send($email);

    }

   
     $pdf = Pdf::loadView('CertificatePDF.pdf', compact('template', 'students'));

    return $pdf->download('certificates.pdf');
}

}
