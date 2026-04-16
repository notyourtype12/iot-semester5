<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $table = 'history'; // atau 'history' kalau tabel kamu singular
    protected $primaryKey = 'id_history';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_history', 'tanggal', 'grade', 'bobot', 'akurasi', 'foto'
    ];

    public static function totalSortir()
    {
        return self::count();
    }

    // Total grade A
    public static function totalGradeA()
    {
        return self::where('grade', 'Grade A')->count();
    }

    // Total grade B
    public static function totalGradeB()
    {
        return self::where('grade', 'Grade B')->count();
    }

    // Total grade C
    public static function totalGradeC()
    {
        return self::where('grade', 'Grade C')->count();
    }

    // Bisa juga versi dinamis (grade apa saja)
    public static function hitungGrade($grade)
    {
        return self::where('grade', $grade)->count();
        // test
    }

}
