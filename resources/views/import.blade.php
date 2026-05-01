<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSV Import - Laravel 12</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Upload Card -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h1 class="text-2xl font-bold mb-4">📦 Import Products from CSV</h1>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <!-- Error Message -->
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                <!-- Statistics -->
                @if(session('stats'))
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <h3 class="font-semibold text-blue-800 mb-2">📊 Import Statistics</h3>
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <div class="text-2xl font-bold text-blue-600">{{ session('stats')['total'] ?? 0 }}</div>
                                <div class="text-sm text-gray-600">Total Rows</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-green-600">{{ session('stats')['success'] ?? 0 }}</div>
                                <div class="text-sm text-gray-600">✅ Success</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-red-600">{{ session('stats')['failed'] ?? 0 }}</div>
                                <div class="text-sm text-gray-600">❌ Failed</div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 🔥 🔥 🔥 FAILED ROWS SECTION - YAHAN PE DALNA HAI 🔥 🔥 🔥 -->
                @if(session('failedRows') && count(session('failedRows')) > 0)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <h3 class="font-bold text-red-800 mb-3">❌ Failed Rows Details ({{ count(session('failedRows')) }} rows)</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-red-100">
                                    <tr>
                                        <th class="px-3 py-2 text-left">Row #</th>
                                        <th class="px-3 py-2 text-left">Column</th>
                                        <th class="px-3 py-2 text-left">Error</th>
                                        <th class="px-3 py-2 text-left">Values</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('failedRows') as $failed)
                                    <tr class="border-b border-red-100">
                                        <td class="px-3 py-2 font-mono">{{ $failed['row'] }}</td>
                                        <td class="px-3 py-2">{{ $failed['attribute'] }}</td>
                                        <td class="px-3 py-2 text-red-600">
                                            @if(is_array($failed['errors']))
                                                {{ implode(', ', $failed['errors']) }}
                                            @else
                                                {{ $failed['errors'] }}
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 font-mono text-xs">
                                            @if(isset($failed['values']))
                                                @foreach($failed['values'] as $key => $value)
                                                    <strong>{{ $key }}:</strong> {{ $value ?: 'EMPTY' }}<br>
                                                @endforeach
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Upload Form -->
                <form action="{{ route('import.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Choose CSV/Excel File</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        @error('file')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-gray-50 p-4 rounded-md mb-4">
                        <p class="text-sm text-gray-600">
                            📝 <strong>Sample CSV Format:</strong><br>
                            name,sku,price,stock<br>
                            "iPhone 15","IPHONE15",999.99,50<br>
                            "Samsung Galaxy","SAMSUNG",899.99,30
                        </p>
                    </div>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        🚀 Start Import
                    </button>
                </form>
            </div>

            <!-- Products List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">📋 Imported Products</h2>

                @if(isset($products) && $products->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-left">SKU</th>
                                    <th class="px-4 py-2 text-left">Price</th>
                                    <th class="px-4 py-2 text-left">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $product->id }}</td>
                                    <td class="px-4 py-2">{{ $product->name }}</td>
                                    <td class="px-4 py-2">{{ $product->sku }}</td>
                                    <td class="px-4 py-2">${{ $product->price }}</td>
                                    <td class="px-4 py-2">{{ $product->stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $products->links() }}
                @else
                    <p class="text-gray-500 text-center py-4">No products yet. Upload a CSV file!</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
