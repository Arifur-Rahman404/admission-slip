<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdmissionController extends Controller
{
    public function view()
    {
        $data = $this->getData();
        return view('admission.slip', compact('data'));
    }

    public function download()
    {
        $data = $this->getData();
        try {
            $pdf = Pdf::loadView('admission.slip', compact('data'))
                      ->setPaper('a4');

            return $pdf->download('acknowledgement-slip.pdf');
        } catch (\Exception $e) {
            // If PDF generation fails (missing GD or other issue), return a friendly 503
            report($e);
            return response()->view('errors.pdf_unavailable', ['message' => $e->getMessage()], 503);
        }
    }

    private function getData()
    {
        // image convert to base64 - prefer jpg but accept png if present, otherwise use transparent 1x1 png
        $jpg = public_path('images/candidate.jpg');
        $png = public_path('images/candidate.png');

        if (file_exists($jpg) && is_readable($jpg)) {
            $imagePath = $jpg;
        } elseif (file_exists($png) && is_readable($png)) {
            $imagePath = $png;
        } else {
            $imagePath = null;
        }

        if ($imagePath && ($imageData = @file_get_contents($imagePath))) {
            $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
            $base64Image = 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
        } else {
            // transparent 1x1 png
            $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAAWgmWQ0AAAAASUVORK5CYII=';
        }

        return [
            'unit' => 'A',
            'gst_roll' => '100002',
            'candidate' => 'SUMAIYA RAHMAN OISHY',
            'father' => 'MD. MAHFUZUR RAHMAN',
            'mother' => 'PARVIN RAHMAN',
            'quota' => 'FFQ-GC',
            'last_modified' => '2022-09-06 01:55:49',

            'photo' => $base64Image,   // ✅ added

            'payments' => [
                ['status' => 'Pending', 'bill' => '1000023', 'amount' => 500],
                ['status' => 'Paid', 'bill' => '1000022', 'amount' => 1000],
            ],

            'subjects' => [
                ['name' => 'Mathematics', 'choice' => 1],
                ['name' => 'Management', 'choice' => 4],
                ['name' => 'Social Work', 'choice' => 6],
                ['name' => 'Fisheries', 'choice' => 5],
                ['name' => 'Computer Science and Engineering', 'choice' => 2],
                ['name' => 'Electrical and Electronics Engineering', 'choice' => 3],
            ]
        ];
    }
}
