<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;    
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function pdf()
    {
        // 1. borrar tabla temporal si existe
        DB::statement("DROP TEMPORARY TABLE IF EXISTS tmp_sales_summary");

        // 2. crear tabla temporal
        DB::statement("
            CREATE TEMPORARY TABLE tmp_sales_summary AS
            SELECT
                p.id as product_id,
                p.name as product_name,
                SUM(s.quantity) as total_units,
                SUM(s.total_price) as total_income
            FROM products p
            INNER JOIN sales s ON p.id = s.product_id
            WHERE MONTH(s.sale_date) = MONTH(CURRENT_DATE())
            GROUP BY p.id, p.name
        ");

        // 3. consultar tabla temporal
        $data = DB::select("SELECT * FROM tmp_sales_summary");

        // 4. totales generales
        $totals = DB::select("
            SELECT
                SUM(total_units) as units,
                SUM(total_income) as income
            FROM tmp_sales_summary
        ")[0];

        // 5. generar PDF
        $pdf = Pdf::loadView('reports.monthly', [
            'data' => $data,
            'totals' => $totals,
            'date' => now()
        ]);

        $pdf->setPaper('a5', 'portrait');


            return $pdf->download('monthly-report-serv.pdf');
        

    }
}
