<?php
/**
 * GENERATOR DOKUMENTASI OTOMATIS (RAbsensi Documentation Generator)
 * Dibuat khusus untuk modul Tugas Praktik 2 Junior Programmer.
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$controllers = [
    \App\Http\Controllers\SiswaController::class,
    \App\Http\Controllers\AssessmentController::class,
    \App\Http\Controllers\AbsensiController::class,
];

$docsPath = __DIR__ . '/public/docs';
if (!is_dir($docsPath)) {
    mkdir($docsPath, 0777, true);
}

$html = '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Teknis RAbsensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Plus Jakarta Sans", sans-serif; background: #f8fafc; }
        .doc-block { background: white; border-radius: 1.5rem; padding: 2rem; margin-bottom: 2rem; border: 1px solid #e2e8f0; }
        pre { background: #1e293b; color: #f8fafc; padding: 1rem; border-radius: 0.75rem; font-size: 0.875rem; overflow-x: auto; }
        .brand-text { background: linear-gradient(to right, #6366f1, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="p-8 md:p-16">
    <div class="max-w-5xl mx-auto">
        <header class="mb-12">
            <h1 class="text-4xl font-black mb-2"><span class="brand-text">Technical Documentation</span></h1>
            <p class="text-gray-500 font-semibold uppercase tracking-widest text-sm">RAbsensi Project - Junior Programmer Certification</p>
        </header>

        <div class="space-y-8">';

foreach ($controllers as $className) {
    if (!class_exists($className)) continue;
    
    $reflection = new ReflectionClass($className);
    $docComment = $reflection->getDocComment();
    
    $html .= '<div class="doc-block shadow-sm">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 font-bold">C</div>
                    <h2 class="text-2xl font-black text-gray-800">' . $reflection->getShortName() . '</h2>
                </div>
                <div class="prose max-w-none text-gray-600 mb-6 bg-slate-50 p-4 rounded-xl border-l-4 border-indigo-500 italic">
                    ' . nl2br(trim(str_replace(['/**', '*/', '*', ' @brief'], '', $docComment))) . '
                </div>';

    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
    $html .= '<div class="space-y-4">
                <h3 class="font-bold text-gray-400 uppercase tracking-wider text-xs">Public Methods</h3>';
    
    foreach ($methods as $method) {
        if ($method->class !== $className) continue; // Skip inherited methods
        
        $mComment = $method->getDocComment();
        if (!$mComment) continue;

        $cleanComment = trim(str_replace(['/**', '*/', '*'], '', $mComment));
        
        $html .= '<div class="group border-t border-gray-100 pt-4 hover:bg-slate-50/50 p-4 transition-all rounded-xl">
                    <div class="flex items-center justify-between mb-2">
                        <code class="text-indigo-600 font-bold text-sm">public function ' . $method->name . '()</code>
                        <span class="px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-lg uppercase">Authenticated</span>
                    </div>
                    <p class="text-sm text-gray-500 leading-relaxed whitespace-pre-line">' . $cleanComment . '</p>
                 </div>';
    }
    
    $html .= '</div></div>';
}

$html .= '
        </div>
        <footer class="mt-16 pt-8 border-t border-slate-200 text-center text-gray-400 text-sm">
            <p>&copy; 2026 RAbsensi - Generated for Junior Programmer Practical Task 2</p>
        </footer>
    </div>
</body>
</html>';

file_put_contents($docsPath . '/index.html', $html);
echo "Documentation generated successfully at public/docs/index.html\n";
