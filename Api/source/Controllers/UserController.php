<?php

namespace Source\Controllers;

use Source\Helpers\Entry;
use Source\Helpers\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Source\FormRequest\Auth\LoginFormRequest;
use Source\Services\Auth\LoginService;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;
use Source\FormRequest\Auth\CreateUserFormRequest;
use Source\Services\Auth\CreateUserService;

class UserController {

    public function __construct(
        protected LoginService $loginService,
        protected CreateUserService $createUserService
    ){}

    public function login(
        ServerRequestInterface $request, 
        ResponseInterface $response, 
        LoginFormRequest $formRequest
    ):  ResponseInterface 
    {
      
        $data = Entry::data($request);
        
        if (!$formRequest->validate($data)) {
            return Response::json(
                $response,
                ['error' => 'Invalid data', 'details' => $formRequest->errors()], 
                HttpResponse::STATUS_UNPROCESSABLE_ENTITY
            );
        }

        $token = $this->loginService->execute(
            $data['email'], 
            $data['password']
        );
        
        return Response::json(
            $response, 
            $token,
            HttpResponse::STATUS_OK
        );

    }

    public function create(
        ServerRequestInterface $request,
        ResponseInterface $response,
        CreateUserFormRequest $formRequest
    ): ResponseInterface
    {
        $data = Entry::data($request);

        if (!$formRequest->validate($data)) {
            return Response::json(
                $response,
                ['error' => 'Invalid data', 'details' => $formRequest->errors()],
                HttpResponse::STATUS_UNPROCESSABLE_ENTITY
            );
        }

        $user = $this->createUserService->execute($data);

        return Response::json(
            $response,
            $user,
            HttpResponse::STATUS_CREATED
        );
    }
}