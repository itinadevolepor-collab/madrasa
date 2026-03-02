<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_result_page_requires_login()
    {
        $response = $this->get('/result');
        $response->assertRedirect('/');
        $response->assertSessionHas('error');
    }

    public function test_can_upload_csv_results_after_login()
    {
        // simulate session authentication flag
        $this->withSession(['authenticated' => true]);

        $csv = "Name,Class,Maximum Marks,Marks Scored,Percentage\nJohn Doe,10,100,85,85%\n";
        // create a real temporary file with a .csv extension so mime/type checks pass
        $tmpPath = tempnam(sys_get_temp_dir(), 'test_result_') . '.csv';
        file_put_contents($tmpPath, $csv);

        $uploaded = new \Illuminate\Http\UploadedFile(
            $tmpPath,
            'results.csv',
            'text/csv',
            null,
            true
        );

        $response = $this->post('/result/upload', [
            'result_file' => $uploaded
        ]);

        $response->assertRedirect('/result');
        $response->assertSessionHas('success');

        // after redirect, session should contain parsed data
        $this->assertNotEmpty(session('uploaded_results'));
    }

    public function test_template_download_requires_auth()
    {
        $response = $this->get('/result/template');
        $response->assertStatus(403);

        $this->withSession(['authenticated' => true]);
        $response = $this->get('/result/template');
        $response->assertStatus(200);
        // some frameworks add a charset; assert header contains csv
        $ctype = $response->headers->get('content-type');
        $this->assertStringContainsString('text/csv', $ctype);
        $this->assertTrue($response->headers->has('content-disposition'));
    }

    public function test_multiple_uploads_preserve_previous_data()
    {
        $this->withSession(['authenticated' => true]);

        // first upload
        $csv1 = "Name,Class,Maximum Marks,Marks Scored\nAlice,5,100,90\n";
        $tmp1 = tempnam(sys_get_temp_dir(), 'r') . '.csv';
        file_put_contents($tmp1, $csv1);
        $up1 = new \Illuminate\Http\UploadedFile($tmp1, 'r1.csv', 'text/csv', null, true);
        $this->post('/result/upload', ['result_file' => $up1]);

        // second upload
        $csv2 = "Name,Class,Maximum Marks,Marks Scored\nBob,6,100,80\n";
        $tmp2 = tempnam(sys_get_temp_dir(), 'r') . '.csv';
        file_put_contents($tmp2, $csv2);
        $up2 = new \Illuminate\Http\UploadedFile($tmp2, 'r2.csv', 'text/csv', null, true);
        $this->post('/result/upload', ['result_file' => $up2]);

        $results = session('uploaded_results');
        $this->assertCount(2, $results);
        $this->assertEquals('Alice', $results[0]['Name']);
        $this->assertEquals('Bob', $results[1]['Name']);
    }
}
