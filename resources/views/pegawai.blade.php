<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV Pegawai</title>
</head>
<body bgcolor="#f4f6f7">

    <!-- Header -->
    <table width="80%" align="center" cellpadding="20" cellspacing="0" 
           style="background:#2c3e50; color:white; text-align:center; border-radius:10px 10px 0 0;">
        <tr>
            <td>
                <h1 style="margin:0;">{{ $employee_name }}</h1>
            </td>
        </tr>
    </table>

    <!-- Body -->
    <table width="80%" align="center" cellpadding="15" cellspacing="0" bgcolor="white"
           style="box-shadow:0 0 15px rgba(0,0,0,0.2); border-radius:0 0 10px 10px;">
        <tr valign="top">
            <!-- Kolom Kiri -->
            <td width="35%" bgcolor="#ecf0f1">
                <h3 style="color:#2c3e50;">Informasi Pribadi</h3>
                <p><b>Usia:</b> {{ $age }} tahun</p>
                <p><b>Tanggal Mulai:</b> {{ $join_date }}</p>
                <p><b>Lama Bekerja:</b> {{ intval($working_duration) }} hari</p>
                <p><b>Gaji:</b> 
                    <font color="green"><b>Rp {{ number_format($salary, 0, ',', '.') }}</b></font>
                </p>
            </td>

            <!-- Kolom Kanan -->
            <td>
                <h3 style="color:#2c3e50;">Jabatan</h3>
                <p>{{ $position }}</p>

                <h3 style="color:#2c3e50;">Keahlian</h3>
                <ul>
                    @foreach ($skills as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>

                <h3 style="color:#2c3e50;">Cita-cita Karir</h3>
                <p>{{ $career_goal }}</p>

                <h3 style="color:#2c3e50;">Status Pegawai</h3>
                @if ($working_duration < 730)
                    <div style="background:#fff3cd; border:1px solid #856404; color:#856404; padding:10px; border-radius:6px; display:inline-block;">
                        {{ $status }}
                    </div>
                @else
                    <div style="background:#d4edda; border:1px solid #155724; color:#155724; padding:10px; border-radius:6px; display:inline-block;">
                        {{ $status }}
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <br><br>
</body>
</html>
