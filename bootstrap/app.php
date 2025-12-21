<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (ValidationException $e, $request) {
        if ($request->is('api/*')) 
        {   
            return response()->json([
                'message' => 'Os dados fornecidos são inválidos.',
                'errors' => $e->errors(), 
            ], 422);
        }
        });
        
        //Model não encontrado
        $exceptions->render(function (NotFoundHttpException $e, $request){
            if ($request->is('api/*'))
            {   
                $previous = $e->getPrevious();
                if ($previous instanceof ModelNotFoundException) {
                    $modelClass = $previous->getModel();
                    // Lógica para definir a mensagem baseada no Model
                    $message = match($modelClass) {
                        \App\Models\User::class => 'Usuário não encontrado.',
                        \App\Models\Addresse::class => 'Endereço não encontrado.',
                        default => 'Recurso não encontrado.'
                    };

                    return response()->json([
                        'message' => $message
                    ], 404);
                }

                return response()->json([
                    'message' => 'Endpoint não encontrado.'
                ], 404);
            }
        }); 

        //Erro interno (500)
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Erro interno no servidor.'
                ], 500);
            }
        });
    
        
    })->create();
