<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container{
            margin: auto;
            width: fit-content;
            display: flex;
            align-items: center;
            flex-direction: column;
            background-color: aquamarine;
        }
        table {
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            margin: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
    <h1>Data Mahasiswa</h1>
        <table>
        <thead>
            <tr>
            <th>No</th>
            <th>Nim</th>
            <th>Nama</th>
            <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td>1</td>
            <td>Nim 1</td>
            <td>Nama1</td>
            <td>Kelas 1</td>
            </tr>
            <tr>
            <td>2</td>
            <td>Nim 2</td>
            <td>Nama2</td>
            <td>Kelas2</td>
            </tr>
        </tbody>
        </table>
        </div>
</body>
</html>
