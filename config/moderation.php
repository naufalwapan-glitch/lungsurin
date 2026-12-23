<?php
return [
    'key' => env('OPENAI_API_KEY'),
    'model' => 'omni-moderation-latest',
    // Kategori yang ditolak. Tambah/kurangi sesuai kebutuhan.
    'blocked' => ['sexual', 'sexual/minors', 'violence/graphic'],
];
