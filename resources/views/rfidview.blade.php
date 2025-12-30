<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>RFID Monitor</title>
    <style>
        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: #e5e7eb;
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #38bdf8;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
        }

        .card {
            background: #1e293b;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid #334155;
            text-align: center;
            /* Tengah secara horizontal */
            vertical-align: middle;
            /* Tengah secara vertical */
            word-wrap: break-word;
        }

        th {
            color: #94a3b8;
            background: #0f172a;
            font-weight: 600;
            text-transform: uppercase;
        }

        tr:hover {
            background: #334155;
            transition: 0.3s;
        }

        td small {
            display: block;
            color: #cbd5e1;
            margin-top: 3px;
            font-size: 12px;
        }

        /* Status warna */
        td.status-cocok {
            color: #22c55e;
            font-weight: bold;
        }

        td.status-ditolak {
            color: #ef4444;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 600px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            tr {
                margin-bottom: 15px;
            }

            th {
                display: none;
            }

            td {
                text-align: left;
                padding-left: 50%;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: bold;
                color: #94a3b8;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>RFID Scan Monitor</h2>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>RFID Tag</th>
                        <th>Status</th>
                        <th>Waktu Scan</th>
                    </tr>
                </thead>
                <tbody id="tableData"></tbody>
            </table>
        </div>
    </div>

    <script>
        setInterval(() => {
            fetch('/api/rfid/data')
                .then(res => res.json())
                .then(data => {
                    let rows = '';
                    let no = 1;

                    data.forEach(d => {
                        // Tambahkan class status sesuai kondisi
                        let statusClass = '';
                        if (d.status?.toLowerCase() === 'cocok') statusClass = 'status-cocok';
                        else if (d.status?.toLowerCase() === 'ditolak') statusClass = 'status-ditolak';

                        rows += `
                <tr>
                    <td data-label="No">${no++}</td>
                    <td data-label="RFID Tag">
                        ${d.humans ? d.humans.name : 'Unknown'}
                        <br><small>${d.rfid_tag}</small>
                    </td>
                    <td data-label="Status" class="${statusClass}">${d.status ?? '-'}</td>
                    <td data-label="Waktu Scan">${new Date(d.created_at).toLocaleString('id-ID', {timeZone: 'Asia/Jakarta'})}</td>
                </tr>
                `;
                    });

                    document.getElementById('tableData').innerHTML = rows;
                })
                .catch(err => console.error(err));
        }, 1500);
    </script>
</body>

</html>
