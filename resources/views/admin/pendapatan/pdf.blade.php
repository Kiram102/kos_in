<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
.roster-table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Helvetica Neue', Arial, sans-serif;
}

.roster-table caption {
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 1.5rem;
    text-align: left;
}

.roster-table thead th {
    background-color: #333;
    color: white;
    font-weight: 600;
    text-align: left;
    padding: 12px 15px;
    font-size: 0.9rem;
    text-transform: uppercase;
}
.roster-table .th-center {
    text-align: center;
}

.roster-table tbody td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
}
.roster-table .td-center {
    text-align: center;
}

.roster-table .player-name {
    font-weight: bold;
}

/* Zebra-striping for readability */
.roster-table tbody tr:nth-of-type(even) {
    background-color: #f8f8f8;
}

.roster-table tbody tr:hover {
    background-color: #efefef;
}
</style>
</head>
<body>
        <table class="roster-table">
    <caption>Manajemen Keuangan</caption>
    <thead>
        <tr>
            <th scope="col" class="th-center">#</th>
            <th scope="col">Tipe Pendapatan</th>
            <th scope="col">Total Uang</th>
            <th scope="col">Alasan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pendapatan as $data)
                    <tr>
            <td class="td-center">{{$loop->iteration}}</td>
            <td class="player-name">{{$data->type}}</td>
            <td>Rp{{number_format($data->total_uang, 0, ',' , '.')}}</td>
            <td>{{$data->alasan}}</td>
        </tr>
        @endforeach

    </tbody>
</table>
</body>
</html>