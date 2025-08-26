
<?php
require_once 'config/database.php';

try {
    // Get all schedules that don't have students assigned
    $stmt = $pdo->query("
        SELECT j.id, j.hari, j.jam_mulai, j.jam_selesai 
        FROM jadwal j 
        LEFT JOIN siswa s ON j.id = s.jadwal_id 
        WHERE s.jadwal_id IS NULL 
        ORDER BY 
            CASE j.hari 
                WHEN 'Senin' THEN 1
                WHEN 'Selasa' THEN 2  
                WHEN 'Rabu' THEN 3
                WHEN 'Kamis' THEN 4
                WHEN 'Jumat' THEN 5
                WHEN 'Sabtu' THEN 6
                WHEN 'Minggu' THEN 7
            END, 
            j.jam_mulai
    ");
    
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode($schedules);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to load schedules']);
}
?>
