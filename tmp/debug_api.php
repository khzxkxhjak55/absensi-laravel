<?php
$endpoints = [
    'guru' => 'https://zieapi.zielabs.id/api/getguru?tahun=2025',
    'rombel' => 'https://zieapi.zielabs.id/api/getrombel?tahun=2025&semester_id=20251',
    'kelas' => 'https://zieapi.zielabs.id/api/getkelas?tahun=2025',
    'siswa' => 'https://zieapi.zielabs.id/api/getsiswa?tahun=2025'
];

foreach ($endpoints as $name => $url) {
    echo "--- $name ---\n";
    $json = file_get_contents($url);
    $data = json_decode($json, true);
    
    $items = isset($data['data']) ? $data['data'] : $data;
    if (!is_array($items)) {
        echo "No array found\n";
        continue;
    }

    $allKeys = [];
    foreach ($items as $item) {
        $allKeys = array_unique(array_merge($allKeys, array_keys($item)));
        // Check for common keywords
        foreach ($item as $key => $value) {
            if (preg_match('/guru|wali|pembimbing|id/i', $key) && !empty($value)) {
                // Just log keys that might be interesting
                if (!in_array($key, ['id', 'sekolah_id', 'created_at', 'updated_at', 'deleted_at', 'nik', 'nuptk', 'nip', 'guru_id'])) {
                    echo "Interesting field in $name: $key => $value\n";
                }
            }
        }
    }
    echo "All keys in $name: " . implode(', ', $allKeys) . "\n";
}
