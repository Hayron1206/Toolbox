<?php

return [
    'python_binary' => env('PYTHON_BINARY'),
    'compression_timeout' => (int) env('PDF_COMPRESSION_TIMEOUT', 120),
];
