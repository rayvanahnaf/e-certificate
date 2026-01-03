<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str; // Import this to use random string helpers

class CertificateController extends Controller
{
    public function download(Request $request)
{
    // Generate a unique 10-character code
    $randomCode = Str::upper(Str::random(10));

    $data = [
        'name'        => $request->input('name'),
        'course'      => $request->input('course'),
        'description' => $request->input('description'),
        'date'        => $request->input('date'),
        'cert_no'     => 'PLN-' . $randomCode, // This is the variable for the Blade file
    ];

    $pdf = Pdf::loadView('certificate_pdf', $data)
              ->setPaper('a4', 'landscape')
              ->setOptions([
                  'chroot'  => public_path(),
                  'isRemoteEnabled' => true,
              ]);

    return $pdf->download('Certificate-' . $data['name'] . '.pdf');
}

    // Top of the file, make sure to import Str


public function generate(Request $request)
{
    // Generate the unique random number
    $certNo = 'CERT-' . Str::upper(Str::random(10));

    $data = [
        'name'        => $request->input('name'),
        'course'      => $request->input('course'),
        'description' => $request->input('description'),
        'date'        => $request->input('date'),
        'cert_no'     => $certNo, // Pass the number to the view
    ];

    $pdf = Pdf::loadView('certificate_pdf', $data)
              ->setPaper('a4', 'landscape')
              ->setOptions([
                  'chroot'  => public_path(),
                  'isRemoteEnabled' => true,
              ]);

    // Download with the certificate number in the filename
    return $pdf->download($certNo . '.pdf');
}
}