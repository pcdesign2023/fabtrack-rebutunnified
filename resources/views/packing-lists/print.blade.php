{{-- resources/views/packing-lists/print.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packing List #{{ $packingList->id }}</title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="{{ asset('images/pcdesign-header.png') }}" as="image">
    
    <style>
        /* ========== OPTIMIZED RESET & BASE STYLES ========== */
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
        }
        
        body { 
            font-family: 'Arial', 'Helvetica', sans-serif; 
            line-height: 1.4; 
            color: #000; 
            background: #fff;
            margin: 0; 
            padding: 20px;
            font-size: 12px;
        }
        
        /* ========== DEBUG ELEMENTS HIDING (OPTIMIZED) ========== */
        .debug, .telescope, .phpdebugbar, .laravel-debugbar,
        [class*="debug"], [id*="debug"], [class*="telescope"], [id*="telescope"],
        [class*="laravel"], [id*="laravel"], [class*="tinker"],
        a[href*="127.0.0.1"], a[href*="localhost"], a[href*="app-pcd"],
        .vendor, .vendor-links, .vendor-info {
            display: none !important;
        }
        
        /* ========== PRINT OPTIMIZATIONS ========== */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            
            body { 
                margin: 0; 
                padding: 10px; 
                font-size: 11px;
            }
            
            .print-btn { display: none !important; }
            
            @page {
                margin: 0.5in;
                size: A4;
            }
            
            /* Prevent page breaks in critical sections */
            .header-section, .items-table, .summary-section {
                page-break-inside: avoid;
            }
            
            /* Optimize table printing */
            .items-table {
                page-break-inside: auto;
            }
            
            .items-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            /* Hide all links and debug content */
            a[href], a[href*="http"], a[href*="www"],
            [class*="debug"], [id*="debug"], [class*="telescope"],
            [class*="laravel"], [id*="laravel"], [class*="tinker"] {
                display: none !important;
                visibility: hidden !important;
            }
        }

        /* ========== OPTIMIZED HEADER STYLES ========== */
        .header-section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .header-logo {
            width: 100%;
            max-width: 600px;
            height: auto;
            display: block;
            margin: 0 auto 15px;
        }

        .packing-title {
            font-size: 36px;
            font-family: Arial, sans-serif;
            font-weight: bold;
            text-align: right;
            color: #808080;
            margin: 0 0 20px 0;
            text-shadow: 1px 1px 0 #ccc;
        }
        
        .subtitle {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0 20px;
            color: #333;
        }

        .header-info {
            margin-bottom: 20px;
        }
        
        .header-info table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        .header-info td {
            padding: 6px 8px;
            vertical-align: top;
        }
        
        .header-info .label {
            font-weight: bold;
            color: #333;
        }


        /* ========== OPTIMIZED TABLE STYLES ========== */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 11px;
        }
        
        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: center;
            vertical-align: middle;
        }
        
        .items-table th {
            font-weight: bold;
            background: #f5f5f5;
            font-size: 10px;
        }
        
        .items-table thead tr:first-child th {
            background: #e9ecef;
            font-weight: bold;
        }
        
        /* Semantic cell alignment - works with rowspan */
        .items-table .pal-no,
        .items-table .pal-kgs,
        .items-table .quantity,
        .items-table .boxes,
        .items-table .boxes-label,
        .items-table .multiply,
        .items-table .pieces,
        .items-table .pieces-label {
            text-align: center;
        }
        
        .items-table .designation {
            text-align: left;
            padding-left: 8px;
        }
        
        /* Group separation styling */
        .items-table tbody tr.group-end td {
            border-bottom: 2px solid #000;
        }
        
        /* PAL N° column borders for merged cells */
        .items-table .pal-no {
            border: 1px solid #000;
        }
        
        /* Spacer rows */
        .items-table tr.spacer td {
            border: none;
            height: 8px;
            padding: 0;
        }

        /* ========== OPTIMIZED SUMMARY STYLES ========== */
        .summary-section {
            margin-top: 25px;
            page-break-inside: avoid;
        }
        
        .summary {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        
        .summary td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-weight: bold;
            text-align: center;
        }
        
        .summary .label {
            background: #e9ecef;
            font-weight: bold;
        }
        
        .summary .empty-col {
            width: 60px;
        }

        /* ========== WEIGHT SETS STYLES ========== */
        .weight-sets-section {
            margin-top: 25px;
            page-break-inside: avoid;
        }
        
        .weight-sets-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-top: 10px;
        }
        
        .weight-sets-table th,
        .weight-sets-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }
        
        .weight-sets-table th {
            background: #f8f9fa;
            font-weight: bold;
            text-align: center;
        }
        
        .weight-sets-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        /* ========== OPTIMIZED NOTES SECTION ========== */
        .notes-section {
            margin-top: 20px;
            page-break-inside: avoid;
        }
        
        .notes-section h3 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        
        .notes-content {
            border: 1px solid #000;
            padding: 8px;
            background-color: #f9f9f9;
            font-size: 10px;
            line-height: 1.3;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        
        @media print {
            .notes-content {
                background-color: transparent;
            }
        }

        /* ========== OPTIMIZED PRINT BUTTON ========== */
        .print-btn {
            display: inline-block;
            margin: 20px 0;
            padding: 12px 24px;
            background-color: #05366b;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .print-btn:hover {
            background-color: #0056b3;
        }

        @media print {
            .print-btn {
                display: none !important;
            }
        }
</style>
</head>
<body>
    {{-- OPTIMIZED HEADER SECTION --}}
    <div class="header-section">
        <img src="{{ asset('images/pcdesign-header.png') }}" alt="PC Design logo" class="header-logo">
        <div class="packing-title">PACKING LIST</div>
        <div class="subtitle">PACKING LIST AVANT CHARGEMENT</div>

        <div class="header-info">
            <table>
                <tr>
                    <td class="label">Client :</td>
                    <td>{{ $packingList->client }}</td>
                    <td class="label">Date :</td>
                    <td>{{ $packingList->date->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Container :</td>
                    <td>{{ $packingList->container }}</td>
                    <td class="label">Proforma :</td>
                    <td>{{ $packingList->proforma }}</td>
                </tr>
            </table>
        </div>
    </div>
    {{-- OPTIMIZED MAIN TABLE --}}
    <table class="items-table">
        <thead>
            <tr>
                <th rowspan="2">PAL N°</th>
                <th rowspan="2">PAL KGS</th>
                <th rowspan="2">DESIGNATION</th>
                <th rowspan="2">QUANTITY</th>
                <th colspan="5">CONDITIONNEMENT</th>
            </tr>
            <tr>
                <th>BOXES</th>
                <th>UNIT</th>
                <th>X</th>
                <th>PIECES</th>
                <th>UNIT</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Optimized data processing
                $items = $packingList->items;
                $normalItems = $items->filter(fn($item) => $item->pal_no != 0 && $item->pal_no != '0');
                $vracItems = $items->filter(fn($item) => $item->pal_no == 0 || $item->pal_no == '0');
                
                $normalGroups = $normalItems->sortBy('pal_no')->groupBy('pal_no');
                $vracGroups = $vracItems->sortBy('pal_no')->groupBy('pal_no');
            @endphp

            {{-- RENDER NORMAL PALLETS --}}
            @foreach($normalGroups as $palNo => $rows)
                @php
                    $rowspan = $rows->count();
                @endphp

                @foreach($rows as $idx => $item)
                    <tr>
                        @if($idx === 0)
                            <td class="pal-no" rowspan="{{ $rowspan }}">{{ $palNo }}</td>
                        @endif
                        <td class="pal-kgs">{{ $item->pal_kgs }}</td>
                        <td class="designation">{{ $item->designation }}</td>
                        <td class="quantity">{{ $item->quantity }}</td>
                        <td class="boxes">{{ $item->boxes }}</td>
                        <td class="boxes-label">{{ $item->designation ? 'BOXES' : '' }}</td>
                        <td class="multiply">{{ $item->designation ? 'X' : '' }}</td>
                        <td class="pieces">{{ $item->pieces }}</td>
                        <td class="pieces-label">{{ $item->designation ? 'PIECES' : '' }}</td>
                    </tr>
                @endforeach
                
                {{-- Add spacer between groups --}}
                @if (!$loop->last || $vracGroups->count() > 0)
                    <tr class="spacer"><td colspan="9"></td></tr>
                @endif
            @endforeach

            {{-- RENDER VRAC ITEMS --}}
            @foreach($vracGroups as $palNo => $rows)
                @php
                    $rowspan = $rows->count();
                @endphp

                @foreach($rows as $idx => $item)
                    <tr>
                        @if($idx === 0)
                            <td class="pal-no" rowspan="{{ $rowspan }}">Vrac</td>
                        @endif
                        <td class="pal-kgs">{{ $item->pal_kgs }}</td>
                        <td class="designation">{{ $item->designation }}</td>
                        <td class="quantity">{{ $item->quantity }}</td>
                        <td class="boxes">{{ $item->boxes }}</td>
                        <td class="boxes-label">{{ $item->designation ? 'BOXES' : '' }}</td>
                        <td class="multiply">{{ $item->designation ? 'X' : '' }}</td>
                        <td class="pieces">{{ $item->pieces }}</td>
                        <td class="pieces-label">{{ $item->designation ? 'PIECES' : '' }}</td>
                    </tr>
                @endforeach
                
                {{-- Add spacer between groups --}}
                @if (!$loop->last)
                    <tr class="spacer"><td colspan="9"></td></tr>
                @endif
            @endforeach
        </tbody>
    </table>

    {{-- OPTIMIZED SUMMARY SECTION --}}
    <div class="summary-section">
        @php
            // Optimized calculations
            $items = $packingList->items;
            $totalPieces = $items->sum('quantity');
            $totalBoxes = $items->sum('boxes');
            $totalPallets = $items->filter(fn($item) => $item->pal_no != 0 && $item->pal_no != '0')->unique('pal_no')->count();
            $totalNetW = $items->sum('pal_kgs');
        @endphp

        <table class="summary">
            <tr>
                <td class="label">TOTAL NET WEIGHT</td>
                <td class="empty-col"></td>
                <td class="label">KGS</td>
                <td class="label">TOTAL NUMBER OF PIECES</td>
                <td>{{ number_format($totalPieces, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td class="label">TOTAL GROSS WEIGHT</td>
                <td class="empty-col"></td>
                <td></td>
                <td class="label">TOTAL NUMBER OF BOXES</td>
                <td>{{ number_format($totalBoxes, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td class="label">CONTAINER</td>
                <td class="empty-col"></td>
                <td></td>
                <td class="label">TOTAL NUMBER OF PALLETS</td>
                <td>{{ $totalPallets }}</td>
            </tr>
            <tr>
                <td class="label">NAVALOCK</td>
                <td class="empty-col"></td>
                <td>{{ $packingList->navalock ?? '' }}</td>
                <td class="label">VOLUME</td>
                <td>{{ $packingList->volume ?? '' }}</td>
            </tr>
        </table>
    </div>

    {{-- WEIGHT SETS SECTION --}}
    @if($packingList->weightSets && $packingList->weightSets->count() > 0)
    <div class="weight-sets-section">
        <h3 style="margin: 20px 0 10px 0; font-size: 14px; font-weight: bold; text-align: left;">WEIGHT SETS / Value</h3>
        <table class="weight-sets-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Total Weight (kg)</th>
                    <th>Total Value (€)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($packingList->weightSets as $weightSet)
                <tr>
                    <td>{{ $weightSet->Item }}</td>
                    <td style="text-align: center;">{{ $weightSet->Qty }}</td>
                    <td style="text-align: right;">{{ number_format($weightSet->Total_weight, 3) }}</td>
                    <td style="text-align: right;">{{ number_format($weightSet->Total_Value, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- OPTIMIZED NOTES SECTION --}}
    @if($packingList->notes)
    <div class="notes-section">
        <h3>Notes</h3>
        <div class="notes-content">{{ $packingList->notes }}</div>
    </div>
    @endif

    {{-- OPTIMIZED PRINT BUTTON --}}
    <button class="print-btn" onclick="window.print()" aria-label="Print this packing list">
        🖨️ Imprimer
    </button>

    {{-- OPTIMIZED JAVASCRIPT --}}
    <script>
        // Optimized group-end class assignment
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.querySelector('.items-table tbody');
            if (!table) return;
            
            const rows = Array.from(table.querySelectorAll('tr:not(.spacer)'));
            let currentPalNo = null;
            
            rows.forEach((row, index) => {
                const palNoCell = row.querySelector('td:first-child');
                if (!palNoCell) return;
                
                const palNo = palNoCell.textContent.trim();
                if (palNo) {
                    // Mark previous row as group-end when PAL N° changes
                    if (currentPalNo !== null && currentPalNo !== palNo) {
                        const previousRow = rows[index - 1];
                        if (previousRow) {
                            previousRow.classList.add('group-end');
                        }
                    }
                    currentPalNo = palNo;
                }
            });
            
            // Mark the last row as group-end
            const lastRow = rows[rows.length - 1];
            if (lastRow) {
                lastRow.classList.add('group-end');
            }
        });
    </script>

</body>
</html>