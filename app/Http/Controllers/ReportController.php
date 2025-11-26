<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Movement;
use App\Models\Product;

class ReportController extends Controller
{
    /**
     * Muestra la vista de reportes con gráficas.
     */
    public function index()
    {
        // ================================
        // 📌 Ventas / SALIDAS por DÍA
        // ================================
        $ventasPorDia = DB::table('movements')
            ->selectRaw('DATE(created_at) as fecha, SUM(ammount) as total')
            ->where('type', 'salida')
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        // ================================
        // 📌 Ventas por MES
        // ================================
        $ventasPorMes = DB::table('movements')
            ->selectRaw('MONTH(created_at) as mes, SUM(ammount) as total')
            ->where('type', 'salida')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        // ================================
        // 📌 Ventas por AÑO
        // ================================
        $ventasPorAnio = DB::table('movements')
            ->selectRaw('YEAR(created_at) as anio, SUM(ammount) as total')
            ->where('type', 'salida')
            ->groupBy('anio')
            ->orderBy('anio')
            ->get();

        // ================================
        // 📌 Entradas vs Salidas
        // ================================
        $entradasSalidas = DB::table('movements')
            ->selectRaw('type, SUM(ammount) as total')
            ->groupBy('type')
            ->get();

        // ================================
        // 📌 Enviar datos a la vista
        // ================================
        return view('reports.index', compact(
            'ventasPorDia',
            'ventasPorMes',
            'ventasPorAnio',
            'entradasSalidas'
        ));
    }

    /**
     * Exportar reporte general a PDF (SIN parámetros)
     */
    public function exportGeneralPDF()
{
    // Obtener la lista de Entradas (para la tabla en el PDF)
    $entradas = DB::table('movements')
        ->where('type', 'entrada')
        ->get();

    // Obtener la lista de Salidas/Ventas (para la tabla en el PDF)
    $ventas = DB::table('movements')
        ->where('type', 'salida')
        ->get();

    // --- (Los datos que ya tenías y que puedes mantener) ---
    $ventasPorDia = DB::table('movements')
        ->selectRaw('DATE(created_at) as fecha, SUM(ammount) as total')
        ->where('type', 'salida')
        ->groupBy('fecha')
        ->orderBy('fecha')
        ->get();

    $entradasSalidas = DB::table('movements')
        ->selectRaw('type, SUM(ammount) as total')
        ->groupBy('type')
        ->get();

    $totalVentas = DB::table('movements')
        ->where('type', 'salida')
        ->sum('ammount');

    $totalEntradas = DB::table('movements')
        ->where('type', 'entrada')
        ->sum('ammount');
    // --------------------------------------------------------

    // Pasar TODAS las variables necesarias a la vista
    $pdf = Pdf::loadView('reports.pdf', [
        'entradas' => $entradas, // AÑADIDO
        'ventas' => $ventas,     // AÑADIDO
        'ventasPorDia' => $ventasPorDia,
        'entradasSalidas' => $entradasSalidas,
        'totalVentas' => $totalVentas,
        'totalEntradas' => $totalEntradas,
        'fechaGeneracion' => now()->format('d/m/Y H:i')
    ]);

    return $pdf->stream('reporte_general_' . date('Y-m-d') . '.pdf');
}

    /**
     * Exportar un producto individual en PDF (CON parámetro)
     */
    public function exportProductPDF($id)
    {
        $product = Product::findOrFail($id);
        $pdf = Pdf::loadView('products.pdf', compact('product'));
        return $pdf->stream('product_' . $product->id . '.pdf');
    }
}