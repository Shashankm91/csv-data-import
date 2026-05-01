<?php

namespace App\Http\Controllers;

use App\Imports\ProductsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ProductImportController extends Controller
{
    // Show upload form with products list
    public function index()
    {
        $products = \App\Models\Product::latest()->paginate(20);
        return view('import', compact('products'));
    }

    // 🔥 🔥 🔥 YEH HAI IMPORT METHOD - FULLY UPDATED 🔥 🔥 🔥
    public function import(Request $request)
    {
        // Step 1: Validate the file
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:10240' // Max 10MB
        ]);

        // Step 2: Create import instance
        $import = new ProductsImport();

        try {
            // Step 3: Run the import
            Excel::import($import, $request->file('file'));

            // Step 4: If successful, return with success stats
            return back()->with([
                'success' => '✅ Import successful!',
                'stats' => [
                    'success' => $import->getSuccessCount(),
                    'failed' => $import->getFailCount(),
                    'total' => $import->getSuccessCount() + $import->getFailCount()
                ],
                'failedRows' => $import->getFailedRows()
            ]);

        } catch (ValidationException $e) {
            // Step 5: If validation fails, capture failed rows
            $failures = $e->failures();
            $failedRows = [];

            foreach ($failures as $failure) {
                $failedRows[] = [
                    'row' => $failure->row(),           // Kaun si row fail hui
                    'attribute' => $failure->attribute(), // Kaunsa column
                    'errors' => $failure->errors(),      // Kya error hai
                    'values' => $failure->values()       // Kya values thi
                ];
            }

            // Step 6: Return with error details
            return back()->with([
                'error' => '❌ Import failed! ' . count($failedRows) . ' row(s) have errors.',
                'failedRows' => $failedRows,
                'stats' => [
                    'success' => $import->getSuccessCount(),
                    'failed' => count($failedRows),
                    'total' => $import->getSuccessCount() + count($failedRows)
                ]
            ]);
        }
    }
}
