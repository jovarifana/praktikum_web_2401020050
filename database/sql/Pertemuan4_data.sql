USE praktikum_web_2401020050;
 
INSERT INTO program_studi (nama_prodi) VALUES
    ('Teknik Elektro'),
    ('Teknik Perkapalan');
 
INSERT INTO mahasiswa
    (nim, nama, email, usia, program_studi_id) VALUES
    ('2301010001', 'Goyounjung',  'jung@example.com',   20, 1),
    ('2301010002', 'Habibi ya habibi',   'bibi@example.com',    19, 1),
    ('2301020001', 'Irfan Kurniawan',  'fan@example.com',   21, 2),
    ('2301020099', 'Data Sementara', 'sementara@example.com', 18, 2);
 
UPDATE mahasiswa
SET email = 'Goyounjung.jung@example.com'
WHERE nim = '2301010001';
 
DELETE FROM mahasiswa
WHERE nim = '2301020099';
 
SELECT m.nim, m.nama, m.email, m.usia,
       p.nama_prodi
FROM mahasiswa AS m
JOIN program_studi AS p
    ON p.id = m.program_studi_id
ORDER BY m.nim;