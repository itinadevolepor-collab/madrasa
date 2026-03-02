<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function contact()
    {
        return view('contact');
    }

    public function result(Request $request)
    {
        // allow either the custom session flag or any authenticated user
        if (! $request->session()->get('authenticated', false) && ! auth()->check()) {
            return redirect()->route('home')->with('error', 'Please login to view results');
        }

        // retrieve any uploaded results stored in session
        $results = $request->session()->get('uploaded_results', []);

        return view('result', compact('results'));
    }

    /**
     * Accepts a results file (CSV/XLSX) and stores parsed data in session.
     *
     * Note: XLSX parsing requires phpoffice/phpspreadsheet. A simple CSV
     * parser is provided otherwise.
     */
    public function uploadResult(Request $request)
    {
        // make sure user is allowed to upload
        if (! $request->session()->get('authenticated', false) && ! auth()->check()) {
            return redirect()->route('home')->with('error', 'Please login to upload results');
        }

        $request->validate([
            'result_file' => 'required|file|extensions:xlsx,xls,csv|max:10240'
        ]);

        $file = $request->file('result_file');
        $ext = $file->getClientOriginalExtension();

        $data = [];
        if (in_array($ext, ['csv'])) {
            // basic CSV parsing
            $path = $file->getRealPath();
            if (($handle = fopen($path, 'r')) !== false) {
                $headers = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    $data[] = array_combine($headers, $row);
                }
                fclose($handle);
            }
        } else {
            // try to use PhpSpreadsheet if available
            if (class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();
                if (count($rows) > 1) {
                    $headers = $rows[0];
                    for ($i = 1; $i < count($rows); $i++) {
                        $data[] = array_combine($headers, $rows[$i]);
                    }
                }
            } else {
                // not installed; cannot parse xlsx
                return redirect()->back()->with('error', 'Install phpoffice/phpspreadsheet to parse Excel files or upload CSV instead.');
            }
        }

        // compute percentage for each parsed row if possible
        foreach ($data as $idx => $row) {
            $max = null;
            $marks = null;

            // possible header variants
            $maxKeys = ['Maximum Marks', 'MaxMarks', 'MaximumMarks', 'Max Marks'];
            $marksKeys = ['Marks Scored', 'Marks', 'MarksScored', 'Marks_Scored'];

            foreach ($maxKeys as $k) {
                if (array_key_exists($k, $row) && $row[$k] !== '') {
                    if (is_numeric($row[$k])) { $max = floatval($row[$k]); break; }
                    // try to remove non-numeric characters
                    $val = preg_replace('/[^0-9.\-]/', '', $row[$k]);
                    if ($val !== '' && is_numeric($val)) { $max = floatval($val); break; }
                }
            }

            foreach ($marksKeys as $k) {
                if (array_key_exists($k, $row) && $row[$k] !== '') {
                    if (is_numeric($row[$k])) { $marks = floatval($row[$k]); break; }
                    $val = preg_replace('/[^0-9.\-]/', '', $row[$k]);
                    if ($val !== '' && is_numeric($val)) { $marks = floatval($val); break; }
                }
            }

            if ($max !== null && $max > 0 && $marks !== null) {
                $data[$idx]['Percentage'] = round(($marks / $max) * 100, 2);
            } else {
                $data[$idx]['Percentage'] = '';
            }
        }

        // merge new rows with any previously uploaded results
        $existing = $request->session()->get('uploaded_results', []);
        $combined = array_merge($existing, $data);
        $request->session()->put('uploaded_results', $combined);
        return redirect()->route('result')->with('success', 'File uploaded successfully');
    }

    /**
     * Return a minimal template file (CSV) for admins to fill in.
     */
    public function downloadTemplate()
    {
        // authentication guard
        if (! session('authenticated', false) && ! auth()->check()) {
            abort(403);
        }

        // Template does not include Percentage - it will be computed on upload
        $headers = ['Name', 'Class', 'Maximum Marks', 'Marks Scored'];
        $csv = implode(',', $headers) . "\n";
        // include an example row as comment? not necessary

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="result_template.csv"',
        ]);
    }

    public function login(Request $request)
    {
        $userid = $request->input('userid');
        $password = $request->input('password');

        if ($userid === 'shadhiya' && $password === 'shadhu123') {
            $request->session()->put('authenticated', true);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
    }
}
