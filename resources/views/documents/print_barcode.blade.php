<!DOCTYPE html>
<html>
<head>
    <title>Print Barcode</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .print-container {
                display: block;
            }
        }
        .print-container {
            display: none;
        }
    </style>
</head>
<body>
    <div class="print-container">
        <img src="data:image/png;base64,{{ $barcodeImage }}" alt="Barcode">
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>