<?php
// File: api_contract.php (Dokumentasi HTML - Tema Biru Elegan)

$contracts = [
  [
    'Endpoint' => '/api/v1/health',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "status":"ok", "time":"2025-11-10T09:00:00+08:00" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'GET',
    'ParamsBody' => '?page=1&per_page=10',
    'Response' => '{ "data":[{...}], "meta":{...} }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "id":1, "username":"Admin", "email":"admin@gmail.com" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'POST',
    'ParamsBody' => '{ "username":"marlin", "email":"Marlin@gmail.com", "password":"123456" }',
    'Response' => '{ "success":true, "message":"User berhasil ditambahkan" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'PUT',
    'ParamsBody' => '{ "username":"Marlin Saleh Update", "email":"Marlin saleh@gmail.com" }',
    'Response' => '{ "success":true, "message":"User berhasil diupdate" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'DELETE',
    'ParamsBody' => '-',
    'Response' => '{ "deleted":true }'
  ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contract API v1 - PHP Native</title>
  <style>
    body { 
      font-family: 'Segoe UI', Arial, sans-serif; 
      padding: 20px;
      margin: 0; 
      background-color: #E6F0FA; /* biru muda lembut */
    }
    h2 {
        text-align: center;
        color: #1E3A8A; /* biru tua */
        margin-bottom: 25px;
        letter-spacing: 1px;
    }
    table { 
      width: 100%; 
      border-collapse: collapse; 
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      background-color: white;
      border-radius: 8px;
      overflow: hidden;
    }
    thead th {
      background-color: #1E90FF; /* biru utama */
      color: white;
      text-align: left;
      padding: 12px 15px;
      border: 1px solid #ddd;
    }
    tbody td { 
      text-align: left; 
      padding: 12px 15px; 
      border: 1px solid #ddd; 
      vertical-align: top; 
      font-size: 14px;
    }
    tbody tr:nth-child(even) {
      background-color: #F0F8FF; /* biru muda keputihan */
    }
    tbody tr:hover {
      background-color: #D0E7FF; /* biru lembut saat hover */
    }
    pre { 
      margin: 0; 
      white-space: pre-wrap; 
      word-wrap: break-word; 
      background-color: #F2F8FF; 
      padding: 6px 8px;
      border-left: 3px solid #1E90FF;
      border-radius: 4px;
      font-family: Consolas, monospace;
    }
    p.footer {
        text-align: center;
        margin-top: 35px;
        color: #555;
        font-size: 13px;
    }
    /* Kolom Method dibuat menonjol */
    td:nth-child(2) {
        font-weight: bold;
        text-transform: uppercase;
        color: #0056B3; /* biru gelap */
    }
  </style>
</head>
<body>
  <h2>Contract API v1 – PHP Native</h2>
  <table>
    <thead>
      <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Params/Body</th>
        <th>Respon</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($contracts as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['Endpoint']) ?></td>
        <td><?= htmlspecialchars($c['Method']) ?></td>
        <td><pre><?= htmlspecialchars($c['ParamsBody']) ?></pre></td>
        <td><pre><?= htmlspecialchars($c['Response']) ?></pre></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="footer">Versi API: v1.0.0 | Dibuat oleh <strong>Marlin saleh</strong>Pemrograman Jaringan kelas D5 © <?= date('Y') ?></p>
</body>
</html>
