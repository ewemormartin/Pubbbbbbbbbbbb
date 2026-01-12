<?php

namespace App\Services;

use App\Models\User;
use App\Traits\ResponseTrait;

class TokenService {

    use ResponseTrait;
    
    public function __construct() {
    }

    public function generateToken( $user ) {

        $token = $user->createToken( $user->name . "Token" )->plainTextToken;
             
        $adminAbility =[
            "users:create",
            "users:read",
            "users:update",
            "users:delete",

            "drinks:create",
            "drinks:read",
            "drinks:update",
        
            "packgages:create",
            "packgages:read",
            "packgages:update",
        
            "types:create",
            "types:read",
            "types:update",

            "user_profiles:create",
            "user_profiles:read",
            "user_profiles:update",
            "user_profiles:delete"
        ];

        return $token;
    }

    public function deleteToken( $user ) {

        $success = $user->currentAccessToken()->delete();

        if( !$success ) {

            return $this->sendError( "Végrehajtási hiba", [ "Hiba a kijelentkezés során.", 422 ]);
        }
        
        return $this->sendResponse([ "name" => $user->name, "Sikeres kijelentkezés" ]);
    }
}
