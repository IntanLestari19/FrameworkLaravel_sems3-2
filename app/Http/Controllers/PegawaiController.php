<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {
        // Data pegawai
        $data['employee_name']    = 'Intan Lestari Widiyanti';
        $data['birth_date']       = Carbon::create(2005,8, 1); // contoh tanggal lahir
        $data['position']         = 'Data Analyst';
        $data['skills']           = ['Excel', 'SQL', 'Python', 'Power BI', 'Statistics'];
        $data['join_date']        = Carbon::create(2022, 3, 1);
        $data['salary']           = 7500000;
        $data['career_goal']      = 'Menjadi Head of Data di perusahaan besar';

        // Hitung usia
        $data['age'] = $data['birth_date']->age;

        // Hitung lama bekerja (hari)
        $data['working_duration'] = $data['join_date']->diffInDays(Carbon::now());

        // Tentukan status
        if ($data['working_duration'] < 730) {
            $data['status'] = "Masih pegawai baru, tingkatkan pengalaman kerja!";
        } else {
            $data['status'] = "Sudah senior, jadilah teladan bagi rekan kerja!";
        }

        // Kirim ke view
        return view('pegawai', $data);
    }
}
