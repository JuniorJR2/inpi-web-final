<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PerfilController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        
        return view('modulos/perfil');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {
        //CONtraseñas
        /*
        $credentials = $request->validate([
            'email' => [ 'string'],
            'password' => ['string'],
            
            
        ]);

        if(! Auth::attempt($credentials)){
            //Login fail
            throw ValidationException::withMessages([
                'password' => 'contraseña incorrecta.'
                
            ]);

        }
            //Login success
            $request->session()->regenerate();
            */
            $updateDataUser2 = $request->validate([
                'nuevaPassword' => [ 'string', 'min:8','max:255','same:confirm-password'],
                    
            ]);
/*
            $input = $request->all();
            if(!empty($input['nuevaPassword'])){ 
                $input['password'] = Hash::make($input['password']);
            }else{
                $input = Arr::except($input,array('password'));    
            }
 */       
            User::whereId($id)->update($updateDataUser2);
        //FIN CONtraseñas

            return redirect()->route('perfil.index')->with('bien', 'Contraseña actualizada correctamente!');
         
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $updateDataUser = $request->validate([
            
            'name' => 'max:255',
            'apellido_p' => 'max:255',
            'apellido_m' => 'max:255',
            'email' => 'email|unique:users,email,'.$id,
            'numero_t' => 'max:255',
            'curp' => 'max:255',
            'direccion' => 'max:255',
            'rfc' => 'max:255',
            'cargo' => 'max:255',
            
        ]);

         //Actualizado y borrado de imagen anterior
         $VarPerfil =User::findOrFail ($id);
         if($imagen = $request->file('avatar')){
             $rutaGuardarImg ='storage/users-avatar/';
             $imagenPublic = date('YmdHis') . '.' . $imagen->getClientOriginalExtension();
             $imagen -> move($rutaGuardarImg, $imagenPublic);
             //Condicion para borrar el archivo anterior
                 if(($VarPerfil->avatar != '')&&($VarPerfil->avatar != 'avatar.png')){
                 unlink(public_path('storage/users-avatar/'.$VarPerfil->avatar));
                 }
                 $updateDataUser['avatar'] = $imagenPublic;      
         }
            
                User::whereId($id)->update($updateDataUser);
                               
        //CONtraseñas
        $credentials = $request->all();
        if(!empty($credentials['password'])){ 
            $credentials = $request->validate([
                'email' => [ 'string'],
                'password' => ['string'],   
            ]);
    
            if(! Auth::attempt($credentials)){
                //Login fail
                throw ValidationException::withMessages([
                    'password' => 'contraseña incorrecta.'
                    
                ]);
            }
                //Login success
                $request->session()->regenerate();
                
                $updateDataUser2 = $request->validate([
                    'NuevaContraseña' => [ 'string', 'min:8','max:255','same:ConfirmarContraseña'],
                        
                ]);
                
                    $credentials ['password']=$updateDataUser2 ['NuevaContraseña'];  
                    $credentials['password'] = Hash::make($credentials['password']);  
                    User::whereId($id)->update($credentials);
        }
                  
        //FIN CONtraseñas 
        return redirect()->route('perfil.index')->with('bien','Infomación actualizada con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        User::find($id)->delete();
        return redirect()->route('inicio');
    }
}