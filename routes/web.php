
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageController;
use GuzzleHttp\Middleware;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',[pageController::class, 'inicio']);

Route::get('/',[pageController::class, 'inicio'])->name('inicio');

Route::get('/impresoras',[pageController::class, 'impresoras'])->name('impresoras');
Route::get('/impresoras/{id}',[pageController::class, 'showImpresora'])->name('impresoras.show');

Route::get('/consumibles',[pageController::class,'consumibles'])->name('consumibles');
Route::get('/consumibles/{id}',[pageController::class,'showConsumible'])->name('consumibles.show');

Route::get('/oficina',[pageController::class,'oficina'])->name('oficina');
Route::get('/oficina/{id}',[pageController::class,'showOficina'])->name('oficina.show');


Route::get('/nuestra-historia', function () {
    return view('pages.about.nuestra-historia');
})->name('nuestra-historia');

Route::get('/mision-vision', function () {
    return view('pages.about.mision-vision');
})->name('mision-vision');

Route::get('/servicios-especializados', function () {
    return view('pages.about.servicios-especializados');
})->name('servicios-especializados');

Route::get('/cobertura-atencion', function () {
    return view('pages.about.cobertura-atencion');
})->name('cobertura-atencion');

Route::get('/preguntas-frecuentes', function () {
    return view('pages.help.preguntas-frecuentes');
})->name('preguntas-frecuentes');

Route::get('/guia-compra', function () {
    return view('pages.help.guia-compra');
})->name('guia-compra');

Route::get('/politica-garantia', function () {
    return view('pages.help.politica-garantia');
})->name('politica-garantia');

Route::get('/carrito', [CartController::class, 'index'])->name('carrito.index');
Route::post('/carrito', [CartController::class, 'store'])->name('carrito.store');
Route::patch('/carrito/{item}', [CartController::class, 'update'])->name('carrito.update');
Route::delete('/carrito/{item}', [CartController::class, 'destroy'])->name('carrito.destroy');






