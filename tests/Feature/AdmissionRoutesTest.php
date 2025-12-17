<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdmissionRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_slip_view_loads()
    {
        $response = $this->get('/slip');
        $response->assertStatus(200);
        $response->assertSee('Acknowledgement Slip');
        $response->assertSee('SUMAIYA RAHMAN OISHY');
    }

    public function test_slip_download_returns_pdf()
    {
        $response = $this->get('/slip/download');

        // Either the PDF is generated (200 + attachment) or it's unavailable (503)
        if ($response->getStatusCode() === 200) {
            $disposition = $response->headers->get('content-disposition');
            $this->assertStringContainsString('attachment', strtolower($disposition ?? ''));
            $this->assertStringContainsString('acknowledgement-slip.pdf', strtolower($disposition ?? ''), 'PDF filename should be acknowledgement-slip.pdf');
        } else {
            $this->assertEquals(503, $response->getStatusCode());
            $response->assertSee('PDF generation is currently unavailable');
        }
    }
}
