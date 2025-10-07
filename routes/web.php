<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServidorPublicoController;
use App\Http\Controllers\DefSeguitController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\DerechosCitasController;
use App\Http\Controllers\DerechosChatController;
use App\Http\Controllers\DivulgacionC;
use App\Http\Controllers\BotManController;
use App\Http\Controllers\DivDefensoriaController;
use App\Http\Controllers\PublicacionesMostrar;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\DivViewController;
use App\Http\Controllers\DivMedicinaController;
use App\Http\Controllers\DivCulturaController;
use App\Http\Controllers\CasosController;
use App\Http\Controllers\gestorImgController;
use App\Http\Controllers\CitasController;
use App\Http\Controllers\FullCalenderController;
use App\Http\Controllers\ImgCulturaProyectoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\AutoCitasController;

/** Chat*/
use App\Events\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/* 
Route::get('/', function () {
    return view('welcome');
});
**/

/* 
Route::get('/', function () {
    return view('modulos.index');
});
**/

Route::controller(FullCalenderController::class)->group(function(){
    Route::get('fullcalender/Derechos de la mujer', 'index');
    Route::get('fullcalender/Defensoria juridica', 'show');
    Route::post('fullcalenderAjax', 'ajax');
});

Route::resource('citas', CitasController::class);

Route::get('/modulos', function () {
    return view('modulos.acerca_de');
});

Route::get('/modulos/radio', function () {
    return view('modulos.radiodifusora');
});

Route::get('/modulos/eventos', function () {
    return view('modulos.eventos');
});

Route::get('/modulos/dir', function () {
    return view('modulos.directorio');
});

Route::get('/perfil', function () {
    return view('modulos.perfil');
});

Route::resource('perfil', PerfilController::class);


/******************** DIVULGACION RUTAS ***********************************************************/
Route::resource('ControlDivulgacion', DivulgacionC::class);
Route::resource('Slider', SliderController::class);

Route::resource('ContenidoMedicina',DivMedicinaController::class);


Route::resource('ContenidoCultura',DivCulturaController::class);
Route::resource('Cultura-GestorImg', ImgCulturaProyectoController::class);

Route::get("/cultura_proyecto/{id}", [DivViewController::class, "edit_cultura"]);
Route::get("/medicina", [DivViewController::class, "index_medicina"]);
Route::get("/cultura", [DivViewController::class, "index_cultura"]);
/******************** DIVULGACION RUTAS  **********************************************************/

Route::get('/modulos/fomento', function () {
    return view('modulos/servicios.fomento');
});

Route::get('/modulos/medicina', function () {
    return view('modulos/servicios.medicina');
});

Route::get('/modulos/probipi', function () {
    return view('modulos/servicios.probipi');
});

Auth::routes();
Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/home', [HomeController::class, 'index'])->middleware('can:dashboard')->name('home');
  
Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    route::get('/search', [UserController::class,'search']);
    Route::resource('products', ProductController::class);
});

Route::resource('servidor', ServidorPublicoController::class);

Route::get('/modulos/defensoria', function () {
    return view('modulos/servicios/defensoria.defensoria');
});

/*************************** RUTAS MODULO DEFENSORIA *****************************************************/
Route::resource('defensoria_seguimiento', DefSeguitController::class);

Route::resource('defensoria_divulgacion', DivDefensoriaController::class);

Route::resource('auto_citas', AutoCitasController::class)->only([
    'index'
]);

Route::resource('defensoria_div_public', PublicacionesMostrar::class)->only([
    'index'
]);

Route::resource('defensoria_casos', CasosController::class)->only([
    'index',
    'show',
]);

Route::resource('defensoria_gestorImg', gestorImgController::class)->only([
    'index',
    'edit',
    'update',
    'destroy',
]);

Route::get('/modulos/defensoria', function () {
    return view('modulos/servicios/defensoria.defensoria');
});

Route::get('/modulos/defensoria/sabermas', function () {
    return view('/modulos/servicios/Defensoria.sabermas');
});

Route::get('/modulos/defensoria/dashboard', function () {
    return view('/modulos/servicios/Defensoria.dashboard');
});

Route::get('/modulos/defensoria/publicaciones', function () {
    return view('/modulos/servicios/Defensoria.publicaciones');
});

Route::get('/modulos/defensoria/casos', function () {
    return view('/modulos/servicios/Defensoria.casos');
});

Route::get('/modulos/defensoria/gestorImg', function () {
    return view('/modulos/servicios/Defensoria.gestorImg');
});

Route::get('/modulos/defensoria/edit/gestorImg', function () {
    return view('/modulos/servicios/Defensoria.editgestorImg');
});

/*************************** RUTAS MODULO DEFENSORIA *****************************************************/

/*************************    RUTAS Y CONTROLADORES DERECHOS DE LA MUJER *************************/
Route::get('/modulos/derechos', function () {
    return view('modulos/servicios/Derechos.derechos');
});

Route::resource('derechosCitas', DerechosCitasController::class);

Route::resource('derechosChat', DerechosChatController::class);

Route::get('/derechos', function () {
    return view('dashboard/servicios/derechos.index');
});

    //chatbot
    Route::match(['get', 'post'], 'botman', [BotManController::class, 'handle']);

    //chat en tiempo real
    /*
    Route::post('/send-message', function(Request $request){
        event(
            new Message(
                $request->input('username'), 
                $request->input('message')
            )
        );
        return ["success"=> true];
    });
    */
/*************************    RUTAS Y CONTROLADORES DERECHOS DE LA MUJER *************************/

