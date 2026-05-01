<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;      // ✅ First row skip
use Maatwebsite\Excel\Concerns\WithValidation;      // ✅ Validation add
use Maatwebsite\Excel\Concerns\WithChunkReading;    // ✅ Chunk reading
use Maatwebsite\Excel\Concerns\WithBatchInserts;    // ✅ Batch insert
use Maatwebsite\Excel\Concerns\SkipsOnFailure;      // ✅ Skip failures
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Facades\Log;

class ProductsImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    WithChunkReading,
    WithBatchInserts,
    SkipsOnFailure
{
    use SkipsFailures;

    protected $successCount = 0;
    protected $failCount = 0;
    protected $failedRows = [];

    public function model(array $row)
    {
        $this->successCount++;

        return new Product([
            'name'  => $row['name'],
            'sku'   => $row['sku'],
            'price' => $row['price'],
            'stock' => $row['stock'] ?? 0,
        ]);
    }

    // ✅ Validation rules
    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'sku'   => 'required|unique:products,sku',  // Unique check
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ];
    }

    // ✅ Custom validation messages (Hindi mein dikhana video mein)
    public function customValidationMessages()
    {
        return [
            'name.required' => 'Product name is required',
            'sku.unique'    => 'SKU already exists in database',
            'price.min'     => 'Price cannot be negative',
        ];
    }

    // ✅ Chunk reading - kitni rows ek saath read hogi
    public function chunkSize(): int
    {
        return 100;  // 100 rows ek saath
    }

    // ✅ Batch inserts - kitni rows ek saath database mein insert hongi
    public function batchSize(): int
    {
        return 100;
    }

    // ✅ Jab koi row fail ho toh ye function call hoga
    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->failCount++;
            $this->failedRows[] = [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ];

            Log::warning("Import failed at row {$failure->row()}: " . implode(', ', $failure->errors()));
        }
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getFailCount()
    {
        return $this->failCount;
    }

    public function getFailedRows()
    {
        return $this->failedRows;
    }
}
